<?php
/*
 * CaptchaLa — Typecho plugin · English fallback translations.
 *
 * Copyright (C) 2026 CaptchaLa <supply@captcha.la>
 * SPDX-License-Identifier: GPL-2.0-or-later
 *
 * The plugin's source strings are already in English, so this file is
 * an identity map. It exists so that gen-i18n.js has a canonical English
 * locale to diff against when generating other locales, and so that hosts
 * which strictly require an explicit en.php file (some Typecho forks)
 * still have one to load.
 */

return array(
    'CaptchaLa enabled. Configure your App Key / App Secret in the plugin settings.'
        => 'CaptchaLa enabled. Configure your App Key / App Secret in the plugin settings.',
    'CaptchaLa disabled.'
        => 'CaptchaLa disabled.',

    'App Key'    => 'App Key',
    'App Secret' => 'App Secret',
    'App Key is required.'    => 'App Key is required.',
    'App Secret is required.' => 'App Secret is required.',
    'Find your App Key in the CaptchaLa dashboard at https://dash.captcha.la/.'
        => 'Find your App Key in the CaptchaLa dashboard at https://dash.captcha.la/.',
    'Find your App Secret in the CaptchaLa dashboard at https://dash.captcha.la/. Treat this value as confidential.'
        => 'Find your App Secret in the CaptchaLa dashboard at https://dash.captcha.la/. Treat this value as confidential.',

    'Widget product' => 'Widget product',
    'Visual style of the widget. "Bind" is the lightest-weight option and is recommended for most sites.'
        => 'Visual style of the widget. "Bind" is the lightest-weight option and is recommended for most sites.',
    'Bind (recommended) — bind to submit button' => 'Bind (recommended) — bind to submit button',
    'Popup — full-screen modal challenge'        => 'Popup — full-screen modal challenge',
    'Float — floating bubble next to the submit button'
        => 'Float — floating bubble next to the submit button',
    'Embed — inline embedded widget'             => 'Embed — inline embedded widget',

    'Language' => 'Language',
    'BCP-47 language tag for the widget (e.g. en, zh-CN, ja). Use "auto" to follow the visitor browser.'
        => 'BCP-47 language tag for the widget (e.g. en, zh-CN, ja). Use "auto" to follow the visitor browser.',

    'Trusted users' => 'Trusted users',
    'Skip the CAPTCHA for logged-in users'
        => 'Skip the CAPTCHA for logged-in users',
    'Signed-in Typecho users do not see the CAPTCHA on the comment form when this is enabled.'
        => 'Signed-in Typecho users do not see the CAPTCHA on the comment form when this is enabled.',

    'CaptchaLa is not configured. Please ask the site administrator to set the App Key and App Secret.'
        => 'CaptchaLa is not configured. Please ask the site administrator to set the App Key and App Secret.',
    'Please complete the CAPTCHA verification.'
        => 'Please complete the CAPTCHA verification.',
    'CAPTCHA verification did not pass. Please try again.'
        => 'CAPTCHA verification did not pass. Please try again.',
    'CAPTCHA token already used. Please refresh and try again.'
        => 'CAPTCHA token already used. Please refresh and try again.',
    'CAPTCHA token expired. Please refresh and try again.'
        => 'CAPTCHA token expired. Please refresh and try again.',
    'CAPTCHA was solved for a different action. Please refresh.'
        => 'CAPTCHA was solved for a different action. Please refresh.',
    'CAPTCHA was solved from a different network. Please refresh.'
        => 'CAPTCHA was solved from a different network. Please refresh.',
    'CAPTCHA was not solved by the expected user.'
        => 'CAPTCHA was not solved by the expected user.',
    'CAPTCHA service is temporarily unavailable. Please try again shortly.'
        => 'CAPTCHA service is temporarily unavailable. Please try again shortly.',
    'Too many CAPTCHA attempts. Please wait a moment.'
        => 'Too many CAPTCHA attempts. Please wait a moment.',
    'CAPTCHA configuration error — please contact the site owner.'
        => 'CAPTCHA configuration error — please contact the site owner.',
    'CAPTCHA is currently disabled for this site.'
        => 'CAPTCHA is currently disabled for this site.',
);
