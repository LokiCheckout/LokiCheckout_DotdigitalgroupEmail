# Limit cart masking to guest quotes

- Date: 2026-12-13
- Status: Accepted

## Context
Dotdigital uses the masked guest cart ID to correlate visits. Customer quotes
do not need a new mask for this integration.

## Decision
`CartSectionMaskedQuoteIdPlugin::afterGetSectionData()` checks ownership on
the current quote and requires its ID to match the checkout session before
looking up or creating a mask.

## Consequences
Guest tracking keeps its existing identifier. The plugin leaves customer
cart data unchanged, including any identifier supplied by another module.
