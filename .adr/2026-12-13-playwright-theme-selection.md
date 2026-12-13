# Match Playwright scenarios to the installed theme

- Date: 2026-12-13
- Status: Accepted

## Context
Both spec files register Luma and Hyvä scenarios. Filtering by filename
alone ran Hyvä script integrity assertions on a Luma-only installation.

## Decision
Pass the matrix theme to the test step in `.github/workflows/playwright.yml`
as `PLAYWRIGHT_THEME`. Select scenarios in `Test/Playwright/config/config.ts`
before Playwright registers them.

## Consequences
Each job runs its own theme. Without a theme selection, local runs still
exercise both themes. Storefront behavior and assertions are unchanged.
