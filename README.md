# LokiCheckout_DotdigitalgroupEmail

<!-- badges.specs.start -->
<div class="github-specs-badges">

![Magento version](https://img.shields.io/badge/Magento-2.4.6%20%7C%202.4.9-orange)
![PHP version](https://img.shields.io/badge/PHP-8.2%E2%80%938.5-777BB4)
![License](https://img.shields.io/badge/License-OSL--3.0-blue)
![Latest Version](https://img.shields.io/packagist/v/loki-checkout/magento2-dotdigitalgroup-email)

</div>
<!-- badges.specs.end -->


**This Magento 2 module is an add-on package to the LokiCheckout.**

## Installation
Install this package via composer:
```bash
composer require loki-checkout/magento2-dotdigitalgroup-email
```

Next, enable this module:
```bash
bin/magento module:enable LokiCheckout_DotdigitalgroupEmail
```

## Features
This module makes the Dotdigital extension (`dotdigital/dotdigital-magento2-extension` 4.38 or higher) work with the Loki Checkout, both in Luma and Hyvä:

- **Email capture for abandoned carts**: The email address entered in the Loki Checkout email field is posted to Dotdigital, so that it is stored on the quote and abandoned cart emails can be sent to guests;
- **Web behaviour tracking**: The Dotdigital tracking tag is loaded in the Loki Checkout and the entered email address is used to identify the visitor. Because Dotdigital only sends tracking calls after its configuration received the masked ID of the cart, this module adds `masked_quote_id` to the `cart` customer-data section when tracking is enabled (on any storefront page);
- **Connector reporting**: The Dotdigital connector lists this module with its installed version.

The documented behaviour is described in the user stories in the `stories/` folder.

## Configuration
No configuration of this module is needed. The features follow the Dotdigital configuration:

- **Stores > Configuration > Dotdigital > Configuration > Abandoned Carts > Easy Email Capture (Checkout)** (`connector_configuration/abandoned_carts/email_capture`) enables email capture in the checkout;
- **Stores > Configuration > Dotdigital > Configuration > Tracking > Dotdigital Tag ID** (`connector_configuration/tracking/tracking_profile_id`) enables web behaviour tracking;
- **Stores > Configuration > Dotdigital > Developer > Tracking > Email Input Selectors** (`connector_developer_settings/tracking/email_capture_selectors`) may be customized. The Loki Checkout email field (`#loki-checkout-customer-customer-email-field`) is always added to the selectors of the checkout.

Sending abandoned cart emails, campaigns and processing tracking data is done by Dotdigital and is outside the scope of this module.


## Current status

<!-- badges.test.start -->
<div class="github-pipeline-badges">

![Static Tests](https://img.shields.io/github/actions/workflow/status/LokiCheckout/LokiCheckout_DotdigitalgroupEmail/static-tests.yml?label=static-tests)
![Unit Tests](https://img.shields.io/github/actions/workflow/status/LokiCheckout/LokiCheckout_DotdigitalgroupEmail/unit-tests.yml?label=unit-tests)
![Integration Tests](https://img.shields.io/github/actions/workflow/status/LokiCheckout/LokiCheckout_DotdigitalgroupEmail/integration-tests.yml?label=integration-tests)
![Playwright](https://img.shields.io/github/actions/workflow/status/LokiCheckout/LokiCheckout_DotdigitalgroupEmail/playwright.yml?label=playwright)
![DI Compilation](https://img.shields.io/github/actions/workflow/status/LokiCheckout/LokiCheckout_DotdigitalgroupEmail/compile.yml?label=compile)

</div>
<!-- badges.test.end -->
