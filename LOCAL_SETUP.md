# Local development setup (PerformDigi / PDM)

Run the PHP site on your machine and test **all forms** without deploying. Emails can go to **Mailpit** (recommended) or real **Gmail** via `.env`.

## Requirements

| Tool | Purpose |
|------|---------|
| **PHP 8.1+** | Built-in web server |
| **Composer** | PHPMailer (`vendor/`) |
| **Mailpit** (optional) | Local SMTP catcher — [install](https://github.com/axllent/mailpit#installation) |

### Install on Windows

1. **PHP** — [windows.php.net](https://windows.php.net/download/) or `winget install PHP.PHP`
2. **Composer** — [getcomposer.org](https://getcomposer.org/download/)
3. **Mailpit** — `winget install Axllent.Mailpit` or download from GitHub releases

Enable PHP extension **openssl** in `php.ini` (needed for Gmail SMTP).

## Quick start

```powershell
cd "c:\Users\Tanuj verma\Downloads\pdm"
.\start-local.ps1
```

Or manually:

```powershell
copy .env.example .env
composer install
php -S 127.0.0.1:8080 -t . router.php
```

Open:

- Home: http://127.0.0.1:8080/
- Contact form: http://127.0.0.1:8080/contact-us.php
- Career apply: http://127.0.0.1:8080/apply-form.php
- **Mailpit inbox** (test emails): http://127.0.0.1:8025

## Configuration (`.env`)

Copy `.env.example` → `.env`.

### Default: Mailpit (no real email sent)

```ini
APP_ENV=local
SKIP_RECAPTCHA=true
SMTP_HOST=127.0.0.1
SMTP_PORT=1025
SMTP_AUTH=false
```

Start Mailpit before submitting forms (`mailpit` in a terminal, or let `start-local.ps1` try to start it).

### Test real Gmail SMTP

Edit `.env`:

```ini
SKIP_RECAPTCHA=false
RECAPTCHA_SECRET=your-secret-key
SMTP_HOST=smtp.gmail.com
SMTP_PORT=465
SMTP_SECURE=smtps
SMTP_AUTH=true
SMTP_USER=you@gmail.com
SMTP_PASS=xxxx xxxx xxxx xxxx
MAIL_FROM=you@gmail.com
MAIL_TO=you@gmail.com
```

Use a [Google App Password](https://myaccount.google.com/apppasswords), not your normal password.

## Which form uses which handler

| Form | File | Handler |
|------|------|---------|
| Header “Send Message” | `header.php` | `mailer.php` (AJAX JSON) |
| Contact page | `contact-us.php` | `mailer.php` (AJAX JSON) |
| Modal “Talk to expert” | `*.php` modals | `action.php` (POST → `thank_you.php`) |
| Job application | `apply-form.php` | `submit-form.php` |

## Notes

- **Assets** (`assets/`, `images/`, `sass/`, `fonts/`): if pages look unstyled, run:
  ```powershell
  .\scripts\sync-assets-from-live.ps1
  ```
  This pulls CSS/JS/images from your live site into the local folder.
- **URL with underscore:** `contact_us.php` works locally via `router.php` (maps to `contact-us.php`).
- **reCAPTCHA** is skipped when `SKIP_RECAPTCHA=true` (default for local).
- **Production**: set `APP_ENV=production`, `SKIP_RECAPTCHA=false`, real SMTP and `RECAPTCHA_SECRET` in `.env` (never commit `.env`).
- Remove **`mass.php`** on the server — it is malware and not needed for forms.

## Troubleshooting

| Problem | Fix |
|---------|-----|
| `vendor/autoload.php` missing | Run `composer install` |
| Connection refused on port 1025 | Start Mailpit |
| Blank / 404 on `action.php` | Use `router.php` with `php -S` as above |
| Gmail “Could not authenticate” | App password, 2FA enabled, correct port 465 + `smtps` |
| Modal form 500 | Check terminal output — local mode prints SMTP debug |
