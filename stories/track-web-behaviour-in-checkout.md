---
%title: Track web behaviour in the checkout
%status: complete
---

**As a** merchant using Dotdigital,  
**I want** the Dotdigital web behaviour tracking tag to run in the Loki Checkout,  
**So that** checkout visits are tracked even when email capture is disabled.

## Acceptance Criteria

### when-tracking-is-enabled

**Given** a Dotdigital tracking profile ID is configured  
**And** Dotdigital email capture is disabled  
**And** the storefront uses the Luma or Hyvä CSP theme  
**When** a guest opens the Loki Checkout and enters an email address  
**Then** the Dotdigital tracking tag for that profile is loaded once  
**And** Dotdigital tracking is configured with the masked ID of the guest's cart as session ID  
**And** on Hyvä the email capture script is absent and the guest is not identified by email\
**And** on Luma the upstream script identifies the guest by email\
**And** no email address is posted to the Dotdigital email capture endpoint.

Proof: `Test/Playwright/web-tracking-test.spec.ts` ("should track the cart with email capture disabled").

### when-cart-data-is-loaded

**Given** a Dotdigital tracking profile ID is configured  
**And** a guest has items in the cart  
**When** the storefront loads the cart data of the guest  
**Then** the cart data contains the masked ID of the cart  
**And** no masked ID is added when no tracking profile ID is configured.

Proof: `Test/Unit/Plugin/CartSectionMaskedQuoteIdPluginTest.php`, `Test/Integration/CartSectionTest.php`, `Test/Integration/LayoutTest.php`.

### when-tracking-is-disabled

**Given** no Dotdigital tracking profile ID is configured  
**When** a guest opens the Loki Checkout and enters an email address  
**Then** the Dotdigital tracking tag is not loaded.

Proof: `Test/Playwright/web-tracking-test.spec.ts` ("should not load the tracking tag when tracking is disabled").
