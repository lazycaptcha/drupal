# LazyCaptcha for Drupal

Self-hostable CAPTCHA challenge type that plugs into Drupal's core CAPTCHA module. Works on Drupal 9, 10, and 11.

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)

## Requirements

- Drupal 9, 10, or 11
- The contributed [CAPTCHA module](https://www.drupal.org/project/captcha)
- PHP 8.1+
- Outbound HTTPS to your LazyCaptcha instance

## Installation

### Composer (recommended)

```bash
composer require drupal/lazycaptcha
drush en lazycaptcha
```

### Manual

Download this repo into `modules/contrib/lazycaptcha` and enable:

```bash
drush en lazycaptcha
```

## Configuration

1. Go to **Configuration → People → CAPTCHA → LazyCaptcha settings** (or `/admin/config/people/captcha/lazycaptcha`)
2. Paste your **Site Key** and **Secret Key** from your LazyCaptcha dashboard
3. (Optional) Choose a widget preset or width override
4. Save

## Enable on a form

1. Go to **Configuration → People → CAPTCHA**
2. Under **Form protection**, find the form you want to protect (e.g. "User login form", "Comment form")
3. Set **Challenge type** to `LazyCaptcha`
4. Save

From now on, that form renders the LazyCaptcha widget and rejects submissions that fail verification. `newsletter` stays intentionally skinny, while any width override is capped at `500px` by the hosted widget.

## How it works

The module registers `LazyCaptcha` as a challenge type via `hook_captcha()`. When the CAPTCHA module renders a protected form, it calls our `generate` case, which outputs the widget's `<div>` and a companion hidden input. On submit, our `lazycaptcha_captcha_validation()` callback reads the `lazycaptcha-token` from the request and verifies it server-to-server via the Guzzle-backed `LazyCaptchaClient` service.

## Programmatic usage

Use the service in your own modules:

```php
/** @var \Drupal\lazycaptcha\Service\LazyCaptchaClient $client */
$client = \Drupal::service('lazycaptcha.client');

$result = $client->verify($request->request->get('lazycaptcha-token'), $request->getClientIp());
if (!$result['success']) {
    throw new AccessDeniedHttpException('Captcha verification failed.');
}
```

## Drush commands

None yet — configuration is via the admin form or `drush config:set`:

```bash
drush config:set lazycaptcha.settings site_key "abc-123"
drush config:set lazycaptcha.settings secret_key "hex..."
```

## Testing

Use the `@group lazycaptcha` test group:

```bash
phpunit --group lazycaptcha
```

## License

[MIT](LICENSE)
