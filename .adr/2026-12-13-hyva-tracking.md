# Separate Hyvä page tracking from email identification

- Date: 2026-12-13
- Status: Accepted

## Context
The upstream capture script also identifies visitors by email. Disabling
capture previously stopped the POST but left identification active. The
configuration script was loaded outside the page asset renderer.

## Decision
In `hyva_loki_checkout.xml`, condition `dotdigital.email.capture` on
`connector_configuration/abandoned_carts/email_capture`. Register
`dotdigital-configuration.js` as a deferred head asset so Magento can
apply subresource integrity and the script sees the parsed configuration.

## Consequences
Hyvä no longer identifies visitors by email when capture is off. Page and
guest cart tracking remain available. Luma retains the upstream behavior.
The local script loads on Hyvä checkout but exits without tracking config.
Themes overriding `tracking/configuration.phtml` should remove the old
script tag to prevent duplicate execution.
