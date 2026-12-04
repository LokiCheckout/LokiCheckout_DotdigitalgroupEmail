# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.0.0] - 04 December 2026
### Added
- Dotdigital web behaviour tracking in the Loki Checkout (Hyvä and Luma), including the masked quote ID in the cart customer-data section so Dotdigital sends tracking calls
- Documentation of supported features, configuration and user stories

### Changed
- Require the Dotdigital extension 4.38 or higher

### Fixed
- Email capture failed with a ReferenceError in Luma (dotDigitalEmailCapture() only exists with Dotdigital's Hyvä module); the Loki checkout email field now uses Dotdigital's own email capture
- Module never showed up in the Dotdigital list of active modules because the plugin targeted a non-existing class; version lookup is skipped when the package is not installed via composer

## [0.0.1] - 27 November 2026
### Added
- Initial release: Dotdigital email capture and web behaviour tracking script in the Loki Checkout
- Report this compatibility module and its version in the Dotdigital connector module listing

### Removed
- Drop PHP 8.1 support, add PHP 8.5 support

