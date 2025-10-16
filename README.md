# WP Snippet: Redirect After Logout Admin

Automatically redirect users to homepage after logout instead of default WordPress login screen.

## Features

- Automatic redirect to homepage after logout
- Cleaner user experience
- No configuration needed
- Lightweight (single action hook)

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher

## Installation

### Method 1: functions.php

1. Open your theme's `functions.php` file
2. Copy the entire content from `redirect-after-logout-admin.php`
3. Paste at the end of your `functions.php`
4. Save the file

### Method 2: Code Snippets Plugin

1. Install and activate the [Code Snippets](https://wordpress.org/plugins/code-snippets/) plugin
2. Go to Snippets → Add New
3. Copy content from `redirect-after-logout-admin.php` **WITHOUT the opening `<?php` tag**
4. Paste into the Code field
5. Activate the snippet

## Usage

After installation, users will be automatically redirected to homepage when they logout.

### Customize redirect URL

To redirect to a different page instead of homepage, modify the code:
```php
// Redirect to custom page
wp_redirect( home_url('/your-page/') );

// Redirect to login page with message
wp_redirect( wp_login_url() . '?loggedout=true' );

// Redirect to previous page
wp_redirect( wp_get_referer() );
```

## Why use this?

- **Better UX:** Users stay on your site instead of seeing login screen
- **Professional:** Smoother logout experience
- **Simple:** No complex configuration needed

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for version history.

## License

GPL v2 or later

## Author

[Torwald45](https://github.com/Torwald45)
