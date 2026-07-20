<?php
declare(strict_types=1);

use ContentPortal\Domain\MarketingConfig;

final class MarketingConfigTest
{
    public static function run(TestHarness $test): void
    {
        $test->same(
            'GTM-AB12CD',
            MarketingConfig::gtmId(' gtm-ab12cd '),
            'GTM identifiers should be normalized.'
        );
        $test->same('', MarketingConfig::gtmId('G-12345'), 'Non-GTM identifiers should be rejected.');
        $test->same('', MarketingConfig::gtmId(''), 'An empty GTM identifier should remain disabled.');

        $test->same(
            'https://forms.example.test/embed/request-demo',
            MarketingConfig::formEmbedUrl(' https://forms.example.test/embed/request-demo '),
            'HTTPS form embed URLs should be accepted.'
        );
        $test->same(
            '',
            MarketingConfig::formEmbedUrl('http://forms.example.test/embed'),
            'Insecure form embed URLs should be rejected.'
        );
        $test->same('', MarketingConfig::formEmbedUrl('/relative'), 'Relative form URLs should be rejected.');
    }
}
