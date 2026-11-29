# CaptchaLa for Typecho

Privacy-first CAPTCHA for Typecho 1.2+ — drop-in replacement for reCAPTCHA,
hCaptcha, and your existing CAPTCHA on the comment and registration forms.

- **Homepage:** <https://captcha.la/>
- **Dashboard:** <https://dash.captcha.la/>
- **Docs:** <https://docs.captcha.la/cms/typecho>
- **Support:** <supply@captcha.la>
- **License:** GPL-2.0-or-later

## Features

- Every widget uses a server token issued for its form.
- Comment form protection (anti-spam): the token is checked on the server
  in the `Widget_Feedback->comment` filter, before the comment is saved.
  The widget is placed into the theme's comment form (`#comment-form`, or
  the form posting to the comment URL) from the `Widget_Archive->footer`
  hook, so themes need no changes.
- Registration form protection: checked in the `Widget_Register->register`
  filter, before the account is created.
- Optional skip for trusted (logged-in) Typecho users on the comment form.
- Bundled English + 简体中文 translations; gen-i18n.js produces the rest.

## Requirements

- Typecho 1.2 or newer (tested on 1.3.0)
- PHP 8.0 or newer
- Outbound HTTPS access to the CaptchaLa service and the widget CDN
  `cdn.captcha-cdn.net`

## Install

### From a release ZIP

1. Download `typecho-<version>.zip` from
   <https://github.com/Captcha-La/captchala-typecho/releases>.
2. Unpack it. You will get a single top-level `Captchala/` directory.
3. Upload that directory into your Typecho install at:

   ```
   <typecho>/usr/plugins/Captchala/
   ```

   The folder must be named exactly `Captchala` (case-sensitive on Linux).
4. Sign in to Typecho's 控制台 (admin console), open
   *控制台 → 插件* (Console → Plugins), find **CaptchaLa** in the list, and
   click **启用** (Enable).
5. Click **设置** (Settings) on the same row.

### From source / for development

```bash
git clone https://github.com/Captcha-La/captchala-typecho.git Captchala
cd Captchala
./build.sh   # Composer 2.2+; writes release/typecho-<version>.zip with vendor/
# Unzip release/typecho-<version>.zip into usr/plugins/.
```

## Configure

Open *控制台 → 插件 → CaptchaLa → 设置* and fill in:

| Field | What to put there |
|---|---|
| **App Key**          | The key from <https://dash.captcha.la/> → your app → *Keys* |
| **App Secret**       | The secret from the same page (treat as confidential) |
| **Widget product**   | `Bind` (recommended) / `Popup` / `Float` / `Embed` |
| **Language**         | BCP-47 tag (`en`, `zh-CN`, `ja`, …) or `auto` |
| **Trusted users**    | Tick to skip the comment-form CAPTCHA for logged-in Typecho users |

Save. Reload the front page comment form — you should see the CaptchaLa
widget placed above the submit button.

## What the plugin protects

- The default Typecho comment form on every post / page.
- The user-registration form (when registration is open in Typecho's
  *设置 → 评论* / *设置 → 阅读* settings).

## Reporting issues

- Bug reports → <https://github.com/Captcha-La/captchala-typecho/issues>
- Security disclosures → <supply@captcha.la> (encrypted preferred — see
  <https://captcha.la/security>)

## License

GPL-2.0-or-later. The bundled `captchala/captchala-php` SDK is MIT-licensed
and re-distributable under that license; see `vendor/captchala/captchala-php`
for its copy of the MIT terms.
