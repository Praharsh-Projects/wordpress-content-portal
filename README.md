# WordPress Content Portal

A WordPress plugin for presenting a searchable, topic-filtered resource portal on
an existing site. It registers a managed content type, exposes public resources
through the WordPress REST API, and renders a responsive JavaScript interface
through a shortcode. It also supports opt-in Google Tag Manager loading, a
tested `dataLayer` event contract, and reusable HTTPS marketing-form embeds.

This is an engineering portfolio project. It does not claim a client
installation, production traffic, Google Search Console ownership, rankings,
conversion results, or affiliation with WordPress or any employer.

## System behavior

- Registers a Portal resource custom post type and Portal topic taxonomy.
- Stores a short summary, external resource URL, and optional label as registered
  post metadata.
- Provides a public REST endpoint with validated topic, search, page, and
  per_page parameters.
- Renders the content_portal shortcode as a semantic, keyboard-accessible
  resource directory with search, topic filtering, result count, loading state,
  and error feedback.
- Uses responsive CSS for a single-column mobile layout and a multi-column
  resource grid on wider screens.
- Emits CollectionPage JSON-LD when the shortcode is present, with a canonical
  page URL supplied by WordPress.
- Loads a configured Google Tag Manager container only on portal pages and
  publishes namespaced events for filters, results, resource clicks, and form
  rendering without sending visitor search text.
- Accepts an optional HTTPS form embed and accessible title through shortcode
  attributes so editors can reuse the same content-and-conversion template.

## Architecture

    WordPress content editor
            |
            v
    Custom post type + taxonomy + registered metadata
            |
            +-- REST controller -> validated WP_Query -> JSON resources
            |
            +-- Shortcode -> semantic portal shell + controls
                                          |
                                          v
                                ES module client + responsive CSS

The PHP domain classes keep request normalization, structured-data generation,
and marketing configuration independent from WordPress so they can be tested
without a WordPress runtime.
The WordPress-specific layer handles registration, querying, shortcode markup,
asset loading, and JSON-LD output.

## Install in WordPress

1. Copy this directory to wp-content/plugins/wordpress-content-portal.
2. Activate WordPress Content Portal from the Plugins screen.
3. Create Portal resources, assign Portal topics, and optionally set:
   - mw_portal_summary
   - mw_portal_url
   - mw_portal_label
4. Add the shortcode to a page, for example:

       [content_portal heading="Resource library" per_page="9"]

   To append a marketing form:

       [content_portal heading="Resource library" per_page="9" form_url="https://forms.example.com/embed/request-demo" form_title="Request a demo"]

5. Open the page and use the topic filter or keyword search.

See [`docs/marketing-operations.md`](docs/marketing-operations.md) for Google
Tag Manager configuration, the analytics event contract, privacy guardrails,
and form-embed setup.

## REST API

The endpoint is /wp-json/content-portal/v1/resources. A typical request accepts
topic, search, page, and per_page query values. Each response contains
resources, page, per_page, and total. Invalid pagination and oversized search
strings are normalized before the query runs.

## Local verification

The project uses no Node dependencies. With PHP 8.1+ and Node 20+:

    npm run verify

This runs PHP syntax checks, PHP domain tests, JavaScript syntax checks, and
JavaScript query-helper tests.

## GitHub Actions

The workflow runs the same PHP and JavaScript verification steps on pushes and
pull requests using PHP 8.3 and Node 20.

## Limitations and trade-offs

- The pure PHP domain logic and JavaScript client are tested locally. A full
  WordPress runtime integration test requires a WordPress test environment and
  is not included in this repository.
- The plugin supplies metadata and JSON-LD. It does not replace editorial SEO,
  analytics, accessibility review, or performance measurement on an actual
  site.
- GTM and form integration are disabled until the host site supplies real
  identifiers and URLs. The repository does not claim production traffic,
  conversion lift, or ownership of a live marketing stack.
- The UI intentionally avoids a build step. It uses browser ES modules so it
  stays easy to inspect and install, at the cost of bundling optimizations.
