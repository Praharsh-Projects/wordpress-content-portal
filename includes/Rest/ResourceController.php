<?php

declare(strict_types=1);

namespace ContentPortal\Rest;

use ContentPortal\Domain\ResourceFilter;
use ContentPortal\Plugin;
use WP_Post;
use WP_Query;
use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;

final class ResourceController
{
    public static function registerRoutes(): void
    {
        register_rest_route('content-portal/v1', '/resources', [
            'methods' => WP_REST_Server::READABLE,
            'callback' => [self::class, 'getResources'],
            'permission_callback' => '__return_true',
        ]);
    }

    public static function getResources(WP_REST_Request $request): WP_REST_Response
    {
        $filters = ResourceFilter::fromArray($request->get_params());
        $queryArguments = [
            'post_type' => Plugin::POST_TYPE,
            'post_status' => 'publish',
            'posts_per_page' => $filters['per_page'],
            'paged' => $filters['page'],
            's' => $filters['search'],
            'orderby' => 'date',
            'order' => 'DESC',
            'no_found_rows' => false,
        ];

        if ($filters['topic'] !== '') {
            $queryArguments['tax_query'] = [[
                'taxonomy' => Plugin::TAXONOMY,
                'field' => 'slug',
                'terms' => $filters['topic'],
            ]];
        }

        $query = new WP_Query($queryArguments);
        $resources = array_map([self::class, 'toResource'], $query->posts);

        return new WP_REST_Response([
            'resources' => $resources,
            'page' => $filters['page'],
            'per_page' => $filters['per_page'],
            'total' => (int) $query->found_posts,
        ]);
    }

    /**
     * @return array{id: int, title: string, summary: string, url: string, label: string, topics: list<string>}
     */
    private static function toResource(WP_Post $post): array
    {
        $terms = get_the_terms($post->ID, Plugin::TAXONOMY);
        $topics = is_array($terms)
            ? array_values(array_map(static fn ($term): string => $term->name, $terms))
            : [];
        $externalUrl = (string) get_post_meta($post->ID, 'mw_portal_url', true);

        return [
            'id' => $post->ID,
            'title' => get_the_title($post),
            'summary' => (string) get_post_meta($post->ID, 'mw_portal_summary', true),
            'url' => $externalUrl !== '' ? esc_url_raw($externalUrl) : get_permalink($post),
            'label' => (string) get_post_meta($post->ID, 'mw_portal_label', true),
            'topics' => $topics,
        ];
    }
}
