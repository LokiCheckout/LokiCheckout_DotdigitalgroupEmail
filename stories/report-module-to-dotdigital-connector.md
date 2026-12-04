---
%title: Report the module to the Dotdigital connector
%status: complete
---

**As a** merchant or support engineer,  
**I want** the Dotdigital connector to list this compatibility module with its installed version,  
**So that** support can see which Loki Checkout integration is active.

## Acceptance Criteria

### when-connector-lists-active-modules

**Given** the module is installed and enabled  
**When** the Dotdigital connector lists its active modules  
**Then** the list contains "Loki Checkout Compatibility module for Dotdigitalgroup_Email"  
**And** its version equals the installed Composer version of `loki-checkout/magento2-dotdigitalgroup-email`.

Proof: `Test/Integration/DiConfigurationTest.php`, `Test/Unit/Plugin/ModulePluginTest.php`.
