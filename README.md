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

1. Open your theme's functions.php file
2. Copy the entire content from redirect-after-logout-admin.php
3. Paste at the end of your functions.php
4. Save the file

### Method 2: Code Snippets Plugin

1. Install and activate the Code Snippets plugin
2. Go to Snippets - Add New
3. Copy content from redirect-after-logout-admin.php WITHOUT the opening php tag
4. Paste into the Code field
5. Activate the snippet

## Usage

After installation, users will automatically be redirected to homepage after logout.

To verify:
1. Login to WordPress admin
2. Logout from admin panel
3. You should be redirected to homepage instead of login screen

## Technical Details

### Action Hook
- Hook: wp_logout (triggered after user logout)
- Priority: 10 (default)
- Arguments: 0

### Functions
- torwald45_logout_redirect_home() - redirects user to homepage after logout

### Redirect Target
- Target URL: home_url() - WordPress homepage
- Method: wp_redirect() - WordPress redirect function
- Exit: Immediate exit() to prevent further execution

## Customization

To redirect to different URL, modify the home_url() function:

Redirect to custom page:
wp_redirect(home_url('/thank-you/'));

Redirect to external URL:
wp_redirect('https://example.com');

Redirect to login page with message:
wp_redirect(wp_login_url() . '?loggedout=true');

## Migration from v1.0.0

No migration needed - this snippet uses action hook only and stores no data.

## Changelog

See CHANGELOG.md for version history.

## License

GPL v2 or later

## Author

Torwald45
