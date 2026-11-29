<?php
/*
 * CaptchaLa — Typecho plugin runtime bootstrap.
 *
 * Copyright (C) 2026 CaptchaLa <supply@captcha.la>
 * SPDX-License-Identifier: GPL-2.0-or-later
 *
 * This program is free software; you can redistribute it and/or modify it
 * under the terms of the GNU General Public License version 2 as published
 * by the Free Software Foundation.
 *
 * Bridges the bundled Composer autoloader for the captchala/captchala-php
 * SDK into Typecho's request lifecycle. Typecho does not call composer's
 * vendor/autoload.php on its own, so each plugin must do it explicitly.
 *
 * The build pipeline (`build.sh`) ships the vendor/ directory inside the
 * plugin folder.
 */

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

(static function () {
    if (class_exists('Captchala\\Client', false)) {
        return;
    }

    $vendor = dirname(__FILE__) . '/vendor/autoload.php';
    if (is_file($vendor)) {
        require_once $vendor;
    }
})();
