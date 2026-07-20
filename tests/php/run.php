<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/ResourceFilterTest.php';
require_once __DIR__ . '/SchemaBuilderTest.php';
require_once __DIR__ . '/MarketingConfigTest.php';

try {
    $test = new TestHarness();
    ResourceFilterTest::run($test);
    SchemaBuilderTest::run($test);
    MarketingConfigTest::run($test);

    fwrite(STDOUT, $test->assertions() . " PHP assertions passed.\n");
} catch (Throwable $exception) {
    fwrite(STDERR, "PHP test failure: " . $exception->getMessage() . "\n");
    exit(1);
}
