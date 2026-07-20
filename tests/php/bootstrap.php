<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/Domain/ResourceFilter.php';
require_once dirname(__DIR__, 2) . '/includes/Domain/SchemaBuilder.php';
require_once dirname(__DIR__, 2) . '/includes/Domain/MarketingConfig.php';

final class TestHarness
{
    private int $assertions = 0;

    public function same(mixed $expected, mixed $actual, string $message): void
    {
        $this->assertions++;

        if ($expected !== $actual) {
            throw new RuntimeException(
                $message . PHP_EOL
                . 'Expected: ' . var_export($expected, true) . PHP_EOL
                . 'Actual: ' . var_export($actual, true)
            );
        }
    }

    public function truthy(bool $value, string $message): void
    {
        $this->assertions++;

        if (!$value) {
            throw new RuntimeException($message);
        }
    }

    public function throws(callable $callback, string $className, string $message): void
    {
        $this->assertions++;

        try {
            $callback();
        } catch (Throwable $exception) {
            if ($exception instanceof $className) {
                return;
            }

            throw new RuntimeException($message . ': unexpected ' . $exception::class);
        }

        throw new RuntimeException($message . ': no exception was thrown');
    }

    public function assertions(): int
    {
        return $this->assertions;
    }
}
