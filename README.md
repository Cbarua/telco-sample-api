# Mock Mobitel TAP API

A PHP-based mock server mimicking the Mobitel TAP API (v1.0) for development and testing purposes. This API allows you to simulate SMS sending, OTP flows, and Subscription services without connecting to the actual telco gateway.

## Features
- **SMS & OTP**: Simulate sending SMS and OTP requests/verifications.
- **Subscriptions**: Mock user subscription flows.
- **Logging**: All requests and responses are logged to `api.log` for debugging.
- **Valid IDs**: Generates valid random alphanumeric Subscriber IDs.

## Prerequisites
- XAMPP (Apache + PHP)
- Windows (as per current environment)

## Setup

### 1. Apache Virtual Host
Ensure your Apache is configured to serve this project. Add the following to `C:\xampp\apache\conf\extra\httpd-vhosts.conf`:

```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/telco-sample-api"
    ServerName telco.api
    <Directory "C:/xampp/htdocs/telco-sample-api">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### 2. Update Hosts File
Map the custom domain to your local machine.
1. Open Notepad as Administrator.
2. Edit `C:\Windows\System32\drivers\etc\hosts`.
3. Add: `127.0.0.1 telco.api`

### 3. Restart Apache
Restart the Apache service from the XAMPP Control Panel.

## API Endpoints

Base URL: `http://telco.api/`

### SMS
- **POST** `/sms/send` - Send an SMS.

### OTP
- **POST** `/otp/request` - Request an OTP (returns a `referenceNo`).
- **POST** `/otp/verify` - Verify an OTP.

Magic values return errors; everything else succeeds.

| `/otp/request` subscriberId (Sri Lanka / Bangladesh) | Response |
|---|---|
| `tel:94781234560` / `tel:8801812345670` | E1853 max OTP requests reached |
| `tel:94781234561` / `tel:8801812345671` | E1857 internal server error |
| `tel:94781234562` / `tel:8801812345672` | E1301 operator unknown |
| `tel:94781234563` / `tel:8801812345673` | E1351 user already registered |
| `tel:94781234564` / `tel:8801812345674` | E1603 temporary system error |

| `/otp/verify` otp | Response |
|---|---|
| `999999` | S1000 success |
| `111111` | E1851 expired |
| `222222` | E1852 max attempts |
| `444444` | E1854 OTP not found |
| `555555` | E1855 invalid reference number |
| `777777` | E1857 internal server error |
| anything else | E1850 invalid OTP |

### Subscription
- **POST** `/subscription/send` - Subscribe (`action: 1`) or Unsubscribe (`action: 0`).
- **POST** `/subscription/getStatus` - Check subscriber status.
- **POST** `/subscription/query-base` - Get total subscriber count.
- **POST** `/subscription/getSubscriberList` - Retrieve paginated list of subscribers with charging and status details.

## Usage

### Testing
A test script is included to verify all endpoints.
Run it via command line:
```bash
php test_api.php
```
Or access via browser: `http://telco.api/test_api.php`

### Logging
Check `api.log` in the project root to see full request and response payloads.

```
--------------------------------------------------
Time: 2026-02-08 16:30:00
Endpoint: POST /sms/send
Request: { ... }
Response: { ... }
--------------------------------------------------
```
