---
%title: Capture the checkout email for abandoned carts
%status: complete
---

**As a** merchant using Dotdigital,  
**I want** the email address that a guest enters in the Loki Checkout to be captured,  
**So that** Dotdigital can send abandoned cart emails when the guest leaves without ordering.

## Acceptance Criteria

### when-guest-enters-email-in-checkout

**Given** Dotdigital email capture is enabled  
**And** the storefront uses the Luma or Hyvä CSP theme  
**When** a guest enters a valid email address in the Loki Checkout email field  
**Then** the email address is posted to the Dotdigital email capture endpoint  
**And** the endpoint responds successfully.

Proof: `Test/Playwright/email-capture-test.spec.ts` ("should post the email address to Dotdigital"), `Test/Integration/EmailCaptureViewTest.php`.

### when-guest-corrects-email-and-leaves

**Given** Dotdigital email capture is enabled  
**When** a guest enters an email address, corrects it and leaves the checkout without ordering  
**Then** both email addresses are posted to the Dotdigital email capture endpoint  
**And** the active quote contains the corrected email address only.

Proof: `Test/Playwright/email-capture-test.spec.ts` ("should keep the corrected email address on the abandoned quote").

### when-email-capture-is-disabled

**Given** Dotdigital email capture is disabled  
**When** a guest enters an email address in the Loki Checkout email field  
**Then** no email address is posted to the Dotdigital email capture endpoint.

Proof: `Test/Playwright/email-capture-test.spec.ts` ("should not post the email address when email capture is disabled").

### when-merchant-customized-capture-selectors

**Given** the merchant configured custom Dotdigital email capture selectors  
**When** the checkout renders the Dotdigital email capture configuration  
**Then** the custom selectors are kept  
**And** the Loki Checkout email field is added to the checkout selectors once.

Proof: `Test/Unit/Plugin/EmailCaptureSelectorsPluginTest.php`, `Test/Integration/EmailCaptureViewTest.php`.

### when-guest-completes-the-order

**Given** Dotdigital email capture is enabled  
**When** a guest completes the Loki Checkout  
**Then** the order is placed without Dotdigital JavaScript errors.

Proof: `Test/Playwright/email-capture-test.spec.ts` ("should allow me to checkout completely", "should not throw Dotdigital JavaScript errors").
