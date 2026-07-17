# Laravel SMTP Email Sending

This repository demonstrates how to send emails in Laravel using SMTP. It explains the complete flow, from configuring SMTP credentials to sending an email using a Mailable class.

---

# 📌 Flow Overview

```
        .env
          │
          ▼
SMTP Configuration
          │
          ▼
   Mailable Class
          │
          ▼
   Blade Email View
          │
          ▼
 Controller / Route
          │
          ▼
      SMTP Server
          │
          ▼
    Recipient Inbox
```

---

# Project Structure

```
app/
 └── Mail/
      └── WelcomeMail.php

resources/
 └── views/
      └── emails/
            └── welcome.blade.php

routes/
 └── web.php

.env
config/mail.php
```

---

# Step 1 — Configure SMTP

Laravel does not send emails directly.

It connects to an SMTP server such as:

- Gmail
- Mailtrap
- Mailgun
- Amazon SES
- Outlook SMTP

Add the following inside your `.env` file.

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-16-character-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

## Why use `.env`?

SMTP credentials are different for every environment.

Example:

Local Development

```
Mailtrap
```

Staging

```
Company SMTP
```

Production

```
Mailgun
```

Instead of changing PHP code, only `.env` changes.

---

# Step 2 — Create a Mailable

Generate a Mailable class.

```bash
php artisan make:mail WelcomeMail
```

Laravel creates:

```
app/Mail/WelcomeMail.php
```

Example:

```php
<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Content;

class WelcomeMail extends Mailable
{
    public function __construct(
        public string $name
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome!'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.welcome'
        );
    }
}
```

## What happens here?

### Constructor

```php
public function __construct(public string $name)
```

Receives data.

Example:

```php
new WelcomeMail("Alex");
```

stores

```
$name = "Alex"
```

inside the class.

---

### envelope()

Defines email metadata.

Example:

- Subject
- From Address
- Reply-To

```php
subject: 'Welcome!'
```

---

### content()

Tells Laravel which Blade file to load.

```php
view: 'emails.welcome'
```

Laravel looks for

```
resources/views/emails/welcome.blade.php
```

---

# Step 3 — Create the Blade View

Create

```
resources/views/emails/welcome.blade.php
```

```blade
<!DOCTYPE html>
<html>

<head>
    <title>Welcome</title>
</head>

<body>

<h1>Hello {{ $name }}</h1>

<p>
Welcome to our platform.
</p>

</body>

</html>
```

## What happens?

The public property

```php
public string $name
```

automatically becomes

```blade
{{ $name }}
```

inside the Blade template.

Laravel injects it automatically.

---

# Step 4 — Send the Email

Inside a controller or route:

```php
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;

Mail::to('recipient@example.com')
    ->send(new WelcomeMail('Alex'));
```

---

# Complete Flow

```
Mail::to()

↓

Creates WelcomeMail object

↓

Loads welcome.blade.php

↓

Injects variables

↓

Creates Email

↓

Connects to SMTP

↓

SMTP sends email

↓

Recipient receives email
```

---

# Understanding the Flow

Suppose a new user registers.

```
User Registration

↓

Controller

↓

Mail::to($user->email)

↓

new WelcomeMail($user->name)

↓

WelcomeMail receives data

↓

Loads Blade template

↓

Replaces

{{ $name }}

with

Alex

↓

Builds Email

↓

Connects to Gmail SMTP

↓

Email Sent
```

---

# Why Laravel Uses Different Files

## `.env`

Stores secret credentials.

Examples:

- Passwords
- API Keys
- SMTP Credentials

Never commit this file to GitHub.

---

## `config/mail.php`

Contains Laravel's mail configuration.

It reads values from `.env`.

Example:

```php
'host' => env('MAIL_HOST'),
```

Laravel loads these values during application startup.

---

## `Mailable`

Contains business logic for one email.

Responsible for:

- Subject
- Data
- Attachments
- Blade View

---

## Blade View

Responsible only for HTML design.

Keeps presentation separate from logic.

---

## Controller

Only decides **when** to send the email.

It should not contain email-building logic.

---

# Why Not Put Everything Inside Controller?

Instead of:

```php
Mail::send(...50 lines...);
```

Laravel encourages:

```php
Mail::to($email)
    ->send(new WelcomeMail($name));
```

Benefits:

- Cleaner code
- Easier maintenance
- Reusable emails
- Better testing
- Separation of concerns

---

# When to Use `.env`

Use `.env` for:

- SMTP Credentials
- Database Credentials
- API Keys
- Third-party secrets
- Environment-specific values

Example:

```env
DB_PASSWORD=password
MAIL_PASSWORD=password
STRIPE_SECRET=xxxxxxxx
```

---

# When to Use `config`

Use configuration files for application settings.

Example:

```php
config/mail.php
config/app.php
config/cache.php
config/filesystems.php
```

These files usually retrieve values using:

```php
env('VARIABLE_NAME')
```

---

# Summary

| File | Responsibility |
|------|----------------|
| `.env` | Stores environment-specific secrets and credentials |
| `config/mail.php` | Reads SMTP configuration from `.env` |
| `WelcomeMail.php` | Builds the email (subject, data, view) |
| `welcome.blade.php` | Email HTML template |
| `Controller` | Triggers email sending |

---

# Commands Used

Create a Mailable

```bash
php artisan make:mail WelcomeMail
```

Clear configuration cache

```bash
php artisan config:clear
```

Clear application cache

```bash
php artisan cache:clear
```

Cache configuration (Production)

```bash
php artisan config:cache
```

---

# Key Takeaways

- Configure SMTP credentials in `.env`.
- Laravel reads these values through `config/mail.php`.
- Use a Mailable class to organize email logic.
- Keep email design in Blade templates.
- Trigger email sending with a single `Mail::to()->send()` call.
- This separation makes the application clean, maintainable, and scalable.

---
**Happy Coding! 🚀**
