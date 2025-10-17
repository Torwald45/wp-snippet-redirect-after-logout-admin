# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).

## [2.0.0] - 2025-10-17

### Changed
- **BREAKING CHANGE:** Added unique two-level prefixes to prevent conflicts with other plugins
- Function renamed from torwald45_auto_redirect_after_logout() to torwald45_logout_redirect_home()
- Function name now uses torwald45_logout_ prefix (two-level prefix system)

### Added
- Improved function naming for better code organization

### Technical
- No database changes (action hook only)
- No migration needed (no stored data)

## [1.0.0] - 2025-10-16

### Added
- Automatic redirect to homepage after user logout
- wp_logout action hook implementation
- Clean redirect using wp_redirect() function
- Immediate exit after redirect to prevent further execution
- Improved user experience after logout
