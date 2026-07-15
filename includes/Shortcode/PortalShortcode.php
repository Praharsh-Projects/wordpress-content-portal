<?php

declare(strict_types=1);

namespace ContentPortal\Shortcode;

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
        ], $attributes, 'content_portal');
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
        </section>
        <?php

        return (string) ob_get_clean();
    }
}
