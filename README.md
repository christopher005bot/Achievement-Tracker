# AchieveHub - Secure Achievement Tracker

## Software Requirements

- PHP 8.5.13
- Composer 2.11.3
- Node.js 26.15.0
- NPM 11.21.0
- Laravel Herd 2.4.0
- Laravel Framework 12.77.0
- SQLite

These are the versions used during development and testing.

## Installation

Open PowerShell inside the project folder and run the following commands for a new installation only:

```powershell
composer install
npm ci
Copy-Item .env.example .env
php artisan key:generate
New-Item -Itemtype File -Path database/database.sqlite
php artisan migrate
npm run build 
herd link achievehub
herd secure achievehub
```

Open https://achievehub.test in your browser. 

Ensure the local HTTPS certificate is trusted.


## Testing

A fresh installation was successfully tested on Windows, with all 52 automated tests passing and 198 assertions completed.

Create a separate testing environment:

```powershell
Copy-Item .env.example .env.testing
php artisan key:generate --env=testing
```

Run automated tests:

```powershell
php artisan test
```

Run static code analysis:

```powershell
.\vendor\bin\psalm.bat --no-cache
```

Run taint analysis:

```powershell
.\vendor\bin\psalm.bat --taint-analysis --no-cache
```

Run dependency security checks:

```powershell
composer audit
npm audit
```

## Security Features

- Minimum password length of 15 characters.
- Prevention of current and previous five password reuse.
- Secure password hashing.
- Login rate limiting.
- Encrypted sessions and a 30-minute session timeout.
- Secure, HttpOnly and SameSite session cookies.
- HTTPS encryption.
- HTTP security headers, including CSP and HSTS.
- SQL injection protection through Laravel Eloquent.
- Cross-Site Scripting (XSS) protection.
- Insecure Direct Object Reference (IDOR) protection.
- Cross-Site Request Forgery (CSRF) protection.
- Server-side input validation.
- Automated security testing.
- Dependency vulnerability scanning.

## Known Limitations

- Some static analysis findings remain in Psalm.
- PHP and Nginx security configurations must be applied locally.
- Full authenticated OWASP ZAP active scan coverage was not verified.
- HTTPS requires a configured and trusted local certificate. 
- Password reset emails are written to local logs for development purposes. 