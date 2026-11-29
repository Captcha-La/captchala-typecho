<?php
/*
 * CaptchaLa — Typecho plugin · Simplified Chinese translations.
 *
 * Copyright (C) 2026 CaptchaLa <supply@captcha.la>
 * SPDX-License-Identifier: GPL-2.0-or-later
 *
 * Returns a flat map of source-language string → 简体中文 translation.
 * Typecho's _t() falls back to the source string when no translation
 * is registered, so this file is consumed by gen-i18n.js when Typecho's
 * locale resolver is active. Keys must match the English source text
 * passed to _t() inside Plugin.php exactly.
 */

return array(
    // Activation / deactivation messages
    'CaptchaLa enabled. Configure your App Key / App Secret in the plugin settings.'
        => 'CaptchaLa 已启用，请在插件设置中填入 App Key 与 App Secret。',
    'CaptchaLa disabled.'
        => 'CaptchaLa 已停用。',

    // Settings form labels & descriptions
    'App Key'
        => 'App Key',
    'App Secret'
        => 'App Secret',
    'App Key is required.'
        => 'App Key 不能为空。',
    'App Secret is required.'
        => 'App Secret 不能为空。',
    'Find your App Key in the CaptchaLa dashboard at https://dash.captcha.la/.'
        => '请前往 https://dash.captcha.la/ 控制台查看 App Key。',
    'Find your App Secret in the CaptchaLa dashboard at https://dash.captcha.la/. Treat this value as confidential.'
        => '请前往 https://dash.captcha.la/ 控制台查看 App Secret，请妥善保管。',

    'Widget product'
        => '组件样式',
    'Visual style of the widget. "Bind" is the lightest-weight option and is recommended for most sites.'
        => '验证码组件展示样式。「绑定」为最轻量方案，推荐使用。',
    'Bind (recommended) — bind to submit button'
        => '绑定（推荐）— 绑定到提交按钮',
    'Popup — full-screen modal challenge'
        => '弹窗 — 全屏模态验证',
    'Float — floating bubble next to the submit button'
        => '浮动 — 提交按钮旁的浮动气泡',
    'Embed — inline embedded widget'
        => '内嵌 — 行内嵌入组件',

    'Language'
        => '语言',
    'BCP-47 language tag for the widget (e.g. en, zh-CN, ja). Use "auto" to follow the visitor browser.'
        => '组件语言（BCP-47 标签，如 en、zh-CN、ja）。填写 auto 时跟随访客浏览器语言。',

    'Trusted users'
        => '可信用户',
    'Skip the CAPTCHA for logged-in users'
        => '已登录用户跳过验证',
    'Signed-in Typecho users do not see the CAPTCHA on the comment form when this is enabled.'
        => '启用后已登录的 Typecho 用户在评论表单中不再显示验证码。',

    // Runtime errors (fallback to English in Cms\Errors when no key matches)
    'CaptchaLa is not configured. Please ask the site administrator to set the App Key and App Secret.'
        => 'CaptchaLa 未完成配置，请联系站点管理员填写 App Key 与 App Secret。',
    'Please complete the CAPTCHA verification.'
        => '请先完成人机验证。',
    'CAPTCHA verification did not pass. Please try again.'
        => '验证码校验未通过，请重试。',
    'CAPTCHA token already used. Please refresh and try again.'
        => '验证码已被使用，请刷新页面后重试。',
    'CAPTCHA token expired. Please refresh and try again.'
        => '验证码已过期，请刷新页面后重试。',
    'CAPTCHA was solved for a different action. Please refresh.'
        => '验证码与当前操作不匹配，请刷新页面后重试。',
    'CAPTCHA was solved from a different network. Please refresh.'
        => '验证码所在的网络环境已变化，请刷新页面后重试。',
    'CAPTCHA was not solved by the expected user.'
        => '验证码并非由当前用户完成。',
    'CAPTCHA service is temporarily unavailable. Please try again shortly.'
        => '验证码服务暂时不可用，请稍后再试。',
    'Too many CAPTCHA attempts. Please wait a moment.'
        => '验证码尝试次数过多，请稍候再试。',
    'CAPTCHA configuration error — please contact the site owner.'
        => '验证码配置错误，请联系站点管理员。',
    'CAPTCHA is currently disabled for this site.'
        => '本站点的验证码当前已停用。',
);
