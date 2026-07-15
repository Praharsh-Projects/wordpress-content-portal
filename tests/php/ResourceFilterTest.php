<?php
declare(strict_types=1);

use ContentPortal\Domain\ResourceFilter;

final class ResourceFilterTest
{
    public static function run(TestHarness $test): void
    {
        $filters = ResourceFilter::fromArray([
            'topic' => ' Accessibility & Updates ',
            'search' => "  Keyboard\x00  navigation   ",
            'page' => '0',
            'per_page' => '999',
        ]);

        $test->same('accessibility-updates', $filters['topic'], 'Topic should normalize to a safe slug.');
        $test->same('Keyboard navigation', $filters['search'], 'Search should remove controls and normalize spacing.');
        $test->same(1, $filters['page'], 'Page should have a minimum of one.');
        $test->same(24, $filters['per_page'], 'Per-page should be capped.');

        $valid = ResourceFilter::fromArray([
            'topic' => 'news',
            'search' => 'Quarterly release',
            'page' => '7',
            'per_page' => '12',
        ]);

        $test->same([
            'topic' => 'news',
            'search' => 'Quarterly release',
            'page' => 7,
            'per_page' => 12,
        ], $valid, 'A valid filter request should remain intact.');
    }
}
