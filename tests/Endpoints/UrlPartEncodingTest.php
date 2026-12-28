<?php

declare(strict_types=1);

/**
 * SPDX-License-Identifier: Apache-2.0
 *
 * The OpenSearch Contributors require contributions made to
 * this file be licensed under the Apache-2.0 license or a
 * compatible open source license.
 *
 * Modifications Copyright OpenSearch Contributors. See
 * GitHub history for details.
 */

namespace OpenSearch\Tests\Endpoints;

use OpenSearch\Endpoints\Indices\GetAlias;
use OpenSearch\Endpoints\Indices\GetIndexTemplate;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests that URL parts accepting a list are encoded exactly once.
 */
class UrlPartEncodingTest extends TestCase
{
    /**
     * @return array<string, array{string|string[], string}>
     */
    public static function names(): array
    {
        return [
            'wildcard' => ['logs-*', 'logs-%2A'],
            'list' => [['logs-1', 'logs-2'], 'logs-1%2Clogs-2'],
            'percent sign' => ['100%', '100%25'],
        ];
    }

    /**
     * @param string|string[] $name
     */
    #[DataProvider('names')]
    public function testGetAliasEncodesNameOnce(string|array $name, string $encoded): void
    {
        $endpoint = (new GetAlias())->setName($name);

        $this->assertSame("/_alias/$encoded", $endpoint->getURI());
    }

    /**
     * @param string|string[] $name
     */
    #[DataProvider('names')]
    public function testGetIndexTemplateEncodesNameOnce(string|array $name, string $encoded): void
    {
        $endpoint = (new GetIndexTemplate())->setName($name);

        $this->assertSame("/_index_template/$encoded", $endpoint->getURI());
    }
}
