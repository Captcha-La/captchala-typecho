<?php
/*
 * CaptchaLa — Typecho plugin.
 *
 * Copyright (C) 2026 CaptchaLa <supply@captcha.la>
 *
 * This program is free software; you can redistribute it and/or modify it
 * under the terms of the GNU General Public License version 2 as published
 * by the Free Software Foundation.
 *
 * This program is distributed in the hope that it will be useful, but
 * WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General
 * Public License for more details.
 *
 * You should have received a copy of the GNU General Public License along
 * with this program. If not, see <https://www.gnu.org/licenses/gpl-2.0.html>.
 *
 * SPDX-License-Identifier: GPL-2.0-or-later
 */

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

require_once dirname(__FILE__) . '/Bootstrap.php';

/*
 * When a protected form is rendered the plugin issues a server token with
 * Captchala\Client::issueServerToken() and mounts the CaptchaLa widget
 * (Captchala\Cms\Widget); the submitted pass token is checked on the server
 * with Captchala\Client::validate() before Typecho saves the comment or
 * creates the account.
 */

/**
 * CaptchaLa — privacy-first CAPTCHA for the Typecho comment and registration forms.
 *
 * @package Captchala
 * @author CaptchaLa
 * @version 1.0.0
 * @link https://captcha.la/
 */
class Captchala_Plugin implements Typecho_Plugin_Interface
{
    /** Hidden form input name carrying the pt_ token. */
    const FIELD_NAME = 'captchala_token';

    /** Per-request cache for issued server tokens, keyed by action. */
    private static $serverTokenCache = array();

    /** Result of this request's single validation: null = not run yet. */
    private static $validated = null;

    /**
     * Activation hook — register the callbacks.
     *
     *   Widget_Feedback->comment        validateComment       (filter before the comment is saved)
     *   Widget_Register->register       validateRegister      (filter before the account is created)
     *   Widget_Archive->footer          renderCommentWidget   (post / page with an open comment form)
     *   admin/footer.php->end           renderRegisterWidget  (the registration page)
     */
    public static function activate()
    {
        Typecho_Plugin::factory('Widget_Feedback')->comment = array('Captchala_Plugin', 'validateComment');
        Typecho_Plugin::factory('Widget_Register')->register = array('Captchala_Plugin', 'validateRegister');
        Typecho_Plugin::factory('Widget_Archive')->footer = array('Captchala_Plugin', 'renderCommentWidget');
        Typecho_Plugin::factory('admin/footer.php')->end = array('Captchala_Plugin', 'renderRegisterWidget');

        return _t('CaptchaLa enabled. Configure your App Key / App Secret in the plugin settings.');
    }

    /**
     * Deactivation hook — Typecho's plugin manager removes the registered
     * callbacks automatically; nothing to undo here.
     */
    public static function deactivate()
    {
        return _t('CaptchaLa disabled.');
    }

    /**
     * Plugin-wide settings form.
     *
     * @param Typecho_Widget_Helper_Form $form
     */
    public static function config(Typecho_Widget_Helper_Form $form)
    {
        $appKey = new Typecho_Widget_Helper_Form_Element_Text(
            'app_key',
            null,
            '',
            _t('App Key'),
            _t('Find your App Key in the CaptchaLa dashboard at https://dash.captcha.la/.')
        );
        $form->addInput($appKey->addRule('required', _t('App Key is required.')));

        $appSecret = new Typecho_Widget_Helper_Form_Element_Password(
            'app_secret',
            null,
            '',
            _t('App Secret'),
            _t('Find your App Secret in the CaptchaLa dashboard at https://dash.captcha.la/. Treat this value as confidential.')
        );
        $form->addInput($appSecret->addRule('required', _t('App Secret is required.')));

        $product = new Typecho_Widget_Helper_Form_Element_Select(
            'product',
            array(
                'bind'  => _t('Bind (recommended) — bind to submit button'),
                'popup' => _t('Popup — full-screen modal challenge'),
                'float' => _t('Float — floating bubble next to the submit button'),
                'embed' => _t('Embed — inline embedded widget'),
            ),
            'bind',
            _t('Widget product'),
            _t('Visual style of the widget. "Bind" is the lightest-weight option and is recommended for most sites.')
        );
        $form->addInput($product);

        $lang = new Typecho_Widget_Helper_Form_Element_Text(
            'lang',
            null,
            'auto',
            _t('Language'),
            _t('BCP-47 language tag for the widget (e.g. en, zh-CN, ja). Use "auto" to follow the visitor browser.')
        );
        $form->addInput($lang);

        $skipLoggedIn = new Typecho_Widget_Helper_Form_Element_Checkbox(
            'skip_logged_in',
            array('1' => _t('Skip the CAPTCHA for logged-in users')),
            array('1'),
            _t('Trusted users'),
            _t('Signed-in Typecho users do not see the CAPTCHA on the comment form when this is enabled.')
        );
        $form->addInput($skipLoggedIn);
    }

    /**
     * Per-user settings — none. Typecho still requires the method.
     *
     * @param Typecho_Widget_Helper_Form $form
     */
    public static function personalConfig(Typecho_Widget_Helper_Form $form)
    {
    }

    // -------------------------------------------------------------------
    // Render hooks
    // -------------------------------------------------------------------

    /**
     * Widget_Archive->footer: on a post or page whose comment form is
     * open, print the widget and move it into the comment form (before its
     * submit button). Themes keep their own comment form markup; the form
     * is found as `#comment-form` or a form posting to the comment URL.
     *
     * @param Widget_Archive $archive
     */
    public static function renderCommentWidget($archive)
    {
        try {
            if (!$archive->is('single') || !$archive->allow('comment')) {
                return;
            }
        } catch (\Throwable $e) {
            return;
        }
        if (self::shouldSkipForCurrentUser()) {
            return;
        }
        $commentUrl = '';
        try {
            $commentUrl = (string) $archive->commentUrl;
        } catch (\Throwable $e) {
        }
        echo self::renderMoved(
            \Captchala\Cms\Action::COMMENT,
            array('#comment-form', $commentUrl !== '' ? 'form[action="' . $commentUrl . '"]' : '')
        );
    }

    /**
     * admin/footer.php->end: on the registration page, print the widget and
     * move it into the registration form.
     */
    public static function renderRegisterWidget()
    {
        $script = isset($_SERVER['SCRIPT_NAME']) ? basename((string) $_SERVER['SCRIPT_NAME']) : '';
        if ($script !== 'register.php') {
            return;
        }
        echo self::renderMoved(\Captchala\Cms\Action::REGISTER, array('form[name="register"]'));
    }

    // -------------------------------------------------------------------
    // Validation hooks
    // -------------------------------------------------------------------

    /**
     * Widget_Feedback->comment filter: runs after Typecho's own checks and
     * before the comment is saved. Throwing stops the comment; Typecho shows
     * the message and keeps the typed text.
     *
     * @param array $comment
     * @param mixed $content
     * @return array
     * @throws Typecho_Widget_Exception
     */
    public static function validateComment($comment, $content = null)
    {
        if (self::shouldSkipForCurrentUser()) {
            return $comment;
        }
        $error = self::validateRequest(\Captchala\Cms\Action::COMMENT);
        if ($error !== null) {
            throw new Typecho_Widget_Exception($error);
        }
        return $comment;
    }

    /**
     * Widget_Register->register filter: runs after Typecho's own field
     * checks and before the account is created. On failure the visitor is
     * sent back to the form with the message, like Typecho's own errors.
     *
     * @param array $dataStruct
     * @return array
     */
    public static function validateRegister($dataStruct)
    {
        $error = self::validateRequest(\Captchala\Cms\Action::REGISTER);
        if ($error === null) {
            return $dataStruct;
        }
        $request = \Typecho\Request::getInstance();
        \Typecho\Cookie::set('__typecho_remember_name', (string) $request->get('name'));
        \Typecho\Cookie::set('__typecho_remember_mail', (string) $request->get('mail'));
        \Widget\Notice::alloc()->set($error, 'error');
        (new \Typecho\Widget\Response($request, \Typecho\Response::getInstance()))->goBack();
        // goBack() ends the request; never create the account if it returns.
        throw new Typecho_Widget_Exception($error);
    }

    // -------------------------------------------------------------------
    // Internals
    // -------------------------------------------------------------------

    /**
     * Check the submitted pass token once per request.
     *
     * @return string|null Message for the visitor, or null when the token is valid.
     */
    private static function validateRequest($action)
    {
        if (self::$validated !== null) {
            return self::$validated[0];
        }
        self::$validated = array(self::runValidation($action));
        return self::$validated[0];
    }

    private static function runValidation($action)
    {
        $config = self::getConfig();
        if ($config === null) {
            // Not configured yet: the forms show no widget, so do not block them.
            return null;
        }

        $token = isset($_POST[self::FIELD_NAME]) ? trim((string) $_POST[self::FIELD_NAME]) : '';
        if ($token === '') {
            return _t('Please complete the CAPTCHA verification.');
        }

        try {
            $client = new \Captchala\Client($config['app_key'], $config['app_secret']);
            // The visitor IP is not sent: behind a proxy or CDN the address
            // seen here can differ from the one the browser used.
            $result = $client->validate($token, false, null);
        } catch (\Throwable $e) {
            return _t(\Captchala\Cms\Errors::standardize('request_failed'));
        }

        if (!$result->isValid()) {
            return _t(\Captchala\Cms\Errors::standardize($result->getError()));
        }

        // The token must have been solved for this form. The public test
        // keys answer with the action "test" for their pt_test_ tokens.
        $solvedFor = (string) $result->getAction();
        $isTestToken = $solvedFor === 'test' && strncmp($token, 'pt_test_', 8) === 0;
        if ($solvedFor !== '' && $solvedFor !== $action && !$isTestToken) {
            return _t(\Captchala\Cms\Errors::standardize('token_action_mismatch'));
        }
        return null;
    }

    /**
     * Widget markup plus a small script that moves it into the first form
     * matching one of $formSelectors, before that form's submit button.
     */
    private static function renderMoved($action, array $formSelectors)
    {
        $config = self::getConfig();
        if ($config === null) {
            return '';
        }
        $serverToken = self::getServerToken($config['app_key'], $config['app_secret'], $action);
        if ($serverToken === '') {
            return '';
        }

        $opts = array('product' => $config['product']);
        if ($config['lang'] !== '' && $config['lang'] !== 'auto') {
            $opts['lang'] = $config['lang'];
        }
        $parts = \Captchala\Cms\Widget::renderParts($config['app_key'], $serverToken, $action, $opts);

        $selectors = json_encode(array_values(array_filter($formSelectors)), JSON_UNESCAPED_SLASHES);
        $wrapId = $parts['element_id'] . '-wrap';
        // The boot script binds the widget once the DOM is ready; this
        // runs first and puts the markup inside the form.
        $move = '(function(){'
            . 'var w=document.getElementById(' . json_encode($wrapId) . ');if(!w){return;}'
            . 'var sels=' . $selectors . ',f=null;'
            . 'for(var i=0;i!==sels.length;i++){try{f=document.querySelector(sels[i]);}catch(e){f=null;}if(f){break;}}'
            . 'if(!f){w.parentNode.removeChild(w);return;}'
            . 'var b=f.querySelector("button[type=submit],input[type=submit],button:not([type])");'
            . 'var at=b?(b.closest?(b.closest("p,div")||b):b):null;'
            . 'if(at){if(at.parentNode!==f){if(!f.contains(at)){at=null;}}}'
            . 'while(w.firstChild){if(at){at.parentNode.insertBefore(w.firstChild,at);}else{f.appendChild(w.firstChild);}}'
            . 'w.parentNode.removeChild(w);'
            . '})();';

        return '<div id="' . htmlspecialchars($wrapId, ENT_QUOTES, 'UTF-8') . '" style="display:none">'
            . $parts['markup'] . '</div>'
            . '<script>' . $move . '</script>'
            . '<script src="' . htmlspecialchars($parts['loader_url'], ENT_QUOTES, 'UTF-8') . '" defer></script>'
            . '<script>' . $parts['inline_script'] . '</script>';
    }

    /**
     * Issues (and per-request caches) a server token for $action.
     */
    private static function getServerToken($appKey, $appSecret, $action)
    {
        if (isset(self::$serverTokenCache[$action])) {
            return self::$serverTokenCache[$action];
        }
        try {
            $client = new \Captchala\Client($appKey, $appSecret);
            $result = $client->issueServerToken($action, null, 900);
        } catch (\Throwable $e) {
            return self::$serverTokenCache[$action] = '';
        }
        if (!$result->isOk()) {
            return self::$serverTokenCache[$action] = '';
        }
        return self::$serverTokenCache[$action] = (string) $result->getToken();
    }

    /**
     * Loads the plugin's saved options. Returns null if app_key /
     * app_secret are missing — the integration must no-op in that case.
     *
     * @return array{app_key:string,app_secret:string,product:string,lang:string,skip_logged_in:bool}|null
     */
    private static function getConfig()
    {
        try {
            $options = Helper::options()->plugin('Captchala');
        } catch (\Throwable $e) {
            return null;
        }

        $appKey    = isset($options->app_key) ? trim((string) $options->app_key) : '';
        $appSecret = isset($options->app_secret) ? trim((string) $options->app_secret) : '';

        if ($appKey === '' || $appSecret === '') {
            return null;
        }

        $product = isset($options->product) ? (string) $options->product : 'bind';
        if (!in_array($product, array('bind', 'popup', 'float', 'embed'), true)) {
            $product = 'bind';
        }

        $lang = isset($options->lang) ? trim((string) $options->lang) : 'auto';
        if ($lang === '') {
            $lang = 'auto';
        }

        $skip = false;
        if (isset($options->skip_logged_in)) {
            if (is_array($options->skip_logged_in)) {
                $skip = in_array('1', $options->skip_logged_in, true);
            } else {
                $skip = (string) $options->skip_logged_in === '1';
            }
        }

        return array(
            'app_key'        => $appKey,
            'app_secret'     => $appSecret,
            'product'        => $product,
            'lang'           => $lang,
            'skip_logged_in' => $skip,
        );
    }

    /**
     * Whether to bypass the CAPTCHA for the current visitor based on
     * the skip_logged_in setting.
     */
    private static function shouldSkipForCurrentUser()
    {
        $config = self::getConfig();
        if ($config === null || !$config['skip_logged_in']) {
            return false;
        }

        try {
            $user = Typecho_Widget::widget('Widget_User');
        } catch (\Throwable $e) {
            return false;
        }

        return $user !== null && $user->hasLogin();
    }
}
