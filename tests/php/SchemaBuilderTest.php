<?php
declare(strict_types=1);

use ContentPortal\Domain\SchemaBuilder;

final class SchemaBuilderTest
{
    public static function run(TestHarness $test): void
    {
        $schema = SchemaBuilder::collectionPage(
            'https://example.test/resources/',
            'Resource library',
            'Useful notes and guides.'
        );

        $test->same('https://schema.org', $schema['@context'], 'Schema should use the Schema.org context.');
        $test->same('CollectionPage', $schema['@type'], 'Schema should describe a collection page.');
        $test->same(
            'https://example.test/resources/',
            $schema['@id'],
            'Schema id should be stable for the page.'
        );
        $test->truthy(
            $schema['name'] === 'Resource library' && $schema['description'] === 'Useful notes and guides.',
            'Schema should preserve visible page information.'
        );
        $test->throws(
            static fn (): array => SchemaBuilder::collectionPage('/relative', 'Title', 'Description'),
            InvalidArgumentException::class,
            'Relative page URLs should be rejected.'
        );
    }
}
