# Email/OTP Configuration Guide

## How to Set Up OTP Email Sending

### What Was Fixed
1. ✅ Added `sendMail.php` include to `signup.php` 
2. ✅ Installed PHPMailer via Composer for reliable email sending
3. ✅ Created email configuration system

### Setup Steps

#### Step 1: Update Email Credentials
Edit the file: `api/config/email.php`

For **Gmail** (recommended):
1. Go to: https://myaccount.google.com/apppasswords
2. Select "Mail" and "Windows Computer" (or your device)
3. Google will generate a 16-character app password
4. Copy that password

Update `api/config/email.php`:
```php
'username' => 'your_email@gmail.com',  // Your Gmail address
'password' => 'xxxx xxxx xxxx xxxx',   // 16-char app password from step 3
```

#### Step 2: Alternative Email Services

If you prefer a different email service (SendGrid, Mailgun, etc.), update:
- `host`: SMTP server address
- `port`: Usually 587 (TLS) or 465 (SSL)
- `secure`: Set to 'tls' or 'ssl'
- `username`: Your email service username
- `password`: Your email service password

#### Step 3: Test Email Sending

Send a POST request to:
```
http://localhost/fyp-ms/api/sendMail.php
```

With JSON body:
```json
{
  "to": "test@example.com",
  "subject": "Test Email",
  "message": "<h1>Test</h1><p>This is a test email</p>"
}
```

### How OTP is Now Sent During Signup

1. User signs up with username
2. System checks if username exists
3. If exists:
   - Generates a 6-digit OTP
   - Saves it to database
   - Retrieves user's email from database
   - Sends OTP to user's email via PHPMailer
   - Returns success response

### Troubleshooting

**"Email failed: SMTP connect failed"**
- Check internet connection
- Verify email credentials are correct
- For Gmail: Ensure 2-factor authentication is enabled and you used an app password
- Check firewall isn't blocking port 587

**"Email failed: SMTP Error: Server does not support authentication"**
- Verify `host`, `port`, and `secure` settings match your email service
- Gmail: use `smtp.gmail.com:587` with `tls`

**No emails received**
- Check spam/junk folders
- Verify recipient email address is correct
- Check email service logs for delivery failures

