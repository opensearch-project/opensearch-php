<?php

declare(strict_types=1);

namespace OpenSearch\Tests\Exception;

use OpenSearch\Exception\BadMethodCallException;
use OpenSearch\Exception\HttpException;
use OpenSearch\Exception\JsonException;
use OpenSearch\Exception\RuntimeException;
use OpenSearch\Exception\UnexpectedValueException;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;

/**
 * Tests that the exceptions implementing the deprecated OpenSearchException interface load without a deprecation.
 */
class LegacyOpenSearchExceptionTest extends TestCase
{
    #[RunInSeparateProcess]
    public function testLoadingExceptionsTriggersNoDeprecation(): void
    {
        $deprecations = [];
        set_error_handler(static function (int $errno, string $errstr) use (&$deprecations): bool {
            $deprecations[] = $errstr;

            return true;
        }, E_USER_DEPRECATED);

        try {
            foreach ([HttpException::class, RuntimeException::class, JsonException::class, BadMethodCallException::class, UnexpectedValueException::class] as $class) {
                $this->assertTrue(class_exists($class));
            }
        } finally {
            restore_error_handler();
        }

        $this->assertSame([], $deprecations);
    }
}
