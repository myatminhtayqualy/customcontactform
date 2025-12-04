
# Custom Contact Form (PHP + PHPMailer)

This is a simple contact form that sends emails (using PHPMailer) and accepts a single file upload (PDF/JPG/PNG). The instructions below are written for beginners and assume you will upload the project to your server via FTP and use XAMPP only for local PHP testing.

Step-by-step setup (simple)

1) Make a copy of the example config and edit it
- Copy `config/config.example.php` to `config/config.php`.
- Open `config/config.php` in a text editor and set these values:
	- `admin_email` — the address that will receive form submissions
	- `from_email` / `from_name` — sender details shown in emails
	- `smtp` -> `host`, `username`, `password`, `port`, `secure` — your SMTP settings

2) Upload to your server (FTP)
- Upload the project files to your web host using FTP. If your host requires the `uploads/` folder, create it via FTP on the server.

3) PHPMailer availability
- Option A: Use the included PHPMailer clone at `vendor/phpmailer/phpmailer` (already in this project).
- Option B (if you use Composer locally): run `composer require phpmailer/phpmailer` and upload the `vendor/` folder to your server.

4) Run locally with XAMPP (optional)
- Start Apache in XAMPP and open `http://localhost/customform/` to test on your machine.

5) Test the contact form
- Open `/contact/` on your site, complete the form, attach a PDF/JPG/PNG, and submit. On success you'll see a thank-you page.

If sending fails, the page will show an error message. Check your hosting control panel or PHP error logs for details.

Gmail SMTP quick notes (if you use Gmail)
- Use `smtp.gmail.com` with port `587` and `secure` set to `tls` (or port `465` with `ssl`).
- Prefer creating an App Password (Google Account -> Security -> App passwords) and use that as the SMTP password.
- If you test locally with XAMPP, ensure OpenSSL is enabled in the `php.ini` used by XAMPP (look for `extension=openssl`) and restart Apache.

Keep secrets out of Git
- Do NOT commit `config/config.php` — it can contain passwords. This project already includes `.gitignore` that ignores `/config/config.php`.
- Instead commit `config/config.example.php` so other developers know what values to provide.

Quick Git steps (when you are ready)

- Initialize a repository and make a first commit (example):

```
git init
git add .
git commit -m "Initial import - contact form (config excluded)"
```

If you accidentally committed `config/config.php`, remove it from the repo but keep it locally:

```
git rm --cached config/config.php
git commit -m "Stop tracking config.php (local only)"
```

Want help testing SMTP?
- I can add a small `tools/test_smtp.php` script that sends a single test email and prints detailed PHPMailer debug output. Say “Add test script” and I will create it.

That's it — if anything fails, paste the error message here and I will help troubleshoot.

If you'd like, I can also:
- add `tools/test_smtp.php` for one-click SMTP tests,
- enable optional SMTP debug via config, or
- prepare a `.env` loader (`vlucas/phpdotenv`) and update `config` usage.
