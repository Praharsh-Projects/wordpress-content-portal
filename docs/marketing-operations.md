# Marketing Operations Integration

The content portal can load a Google Tag Manager container, publish a stable
`dataLayer` event contract, and embed a reusable HTTPS marketing form. These
features are disabled by default so the plugin does not inject third-party
scripts or frames without explicit site configuration.

## Configure Google Tag Manager

Define the container ID in `wp-config.php`:

```php
define('CONTENT_PORTAL_GTM_ID', 'GTM-AB12CD');
```

The `content_portal_gtm_id` filter can supply the identifier instead. Invalid
identifiers are rejected. When configured, the container loader is emitted only
on pages containing the portal shortcode.

## Event contract

The browser client pushes these events to `window.dataLayer`:

| Event | Parameters | Purpose |
|---|---|---|
| `content_portal_filter_applied` | `trigger`, `topic`, `has_search`, `per_page` | Measure search and topic-filter use without sending the search text |
| `content_portal_results_loaded` | `result_count`, `total_results` | Validate the result flow and measure content availability |
| `content_portal_resource_clicked` | `resource_position`, `resource_label` | Measure resource-card engagement |
| `content_portal_form_loaded` | component metadata | Confirm that the configured marketing form rendered |

Event names and parameter keys are allowlisted by `assets/tracking.js`. Values
must be scalar. Search text is deliberately reduced to a boolean so arbitrary
visitor input is not sent to the marketing stack.

## Embed a marketing form

Add an HTTPS form URL and accessible title to the reusable shortcode:

```text
[content_portal
  heading="Legal AI resources"
  per_page="9"
  form_url="https://forms.example.com/embed/request-demo"
  form_title="Request a demo"]
```

Only absolute HTTPS URLs are accepted. The iframe uses lazy loading and a strict
origin referrer policy. Consent, vendor configuration, field definitions, spam
controls, and production conversion validation remain responsibilities of the
host website and form provider.

## Verification

Run the full local quality gate:

```bash
npm run verify
```

This checks PHP syntax, validates the GTM and form configuration helpers, checks
the browser modules, and tests the URL, filter, and analytics-event contracts.
