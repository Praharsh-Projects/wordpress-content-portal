<?php

declare(strict_types=1);

namespace ContentPortal\Shortcode;

use ContentPortal\Domain\MarketingConfig;
use ContentPortal\Plugin;

final class PortalShortcode
{
    /**
     * @param array<string, string> $attributes
     */
    public static function render(array $attributes = []): string
    {
        $attributes = shortcode_atts([
            'heading' => 'Resource library',
            'per_page' => '9',
            'form_url' => '',
            'form_title' => 'Request more information',
        ], $attributes, 'content_portal');
        $formUrl = MarketingConfig::formEmbedUrl((string) $attributes['form_url']);
        $topics = get_terms([
            'taxonomy' => Plugin::TAXONOMY,
            'hide_empty' => false,
        ]);
        if (is_wp_error($topics)) {
            $topics = [];
        }

        ob_start();
        ?>
        <section
            class="content-portal"
            data-content-portal
            data-endpoint="<?php echo esc_url(rest_url('content-portal/v1/resources')); ?>"
            data-per-page="<?php echo esc_attr($attributes['per_page']); ?>"
            data-component-id="content_portal"
            aria-labelledby="content-portal-heading"
        >
            <div class="content-portal__heading">
                <p class="content-portal__eyebrow">Browse resources</p>
                <h2 id="content-portal-heading"><?php echo esc_html($attributes['heading']); ?></h2>
            </div>
            <form class="content-portal__filters" data-portal-form novalidate>
                <label class="content-portal__field">
                    <span>Search resources</span>
                    <input data-portal-search type="search" name="search" maxlength="80" autocomplete="off">
                </label>
                <label class="content-portal__field">
                    <span>Topic</span>
                    <select data-portal-topic name="topic">
                        <option value="">All topics</option>
                        <?php foreach ($topics as $topic) : ?>
                            <option value="<?php echo esc_attr($topic->slug); ?>">
                                <?php echo esc_html($topic->name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <button type="submit">Apply filters</button>
            </form>
            <p class="content-portal__status" data-portal-status role="status" aria-live="polite">Loading resources.</p>
            <ul class="content-portal__grid" data-portal-results aria-live="polite"></ul>
            <?php if ($formUrl !== '') : ?>
                <div class="content-portal__form" data-portal-form-embed>
                    <h3><?php echo esc_html($attributes['form_title']); ?></h3>
                    <iframe
                        src="<?php echo esc_url($formUrl); ?>"
                        title="<?php echo esc_attr($attributes['form_title']); ?>"
                        loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin"
                    ></iframe>
                </div>
            <?php endif; ?>
        </section>
        <?php

        return (string) ob_get_clean();
    }
}
