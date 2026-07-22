<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\CmsBlock\Business\KeyProvider;

use Codeception\Test\Unit;
use Spryker\Zed\CmsBlock\Business\Exception\CmsBlockKeyNotCreatedException;
use Spryker\Zed\CmsBlock\Business\KeyProvider\CmsBlockKeyProvider;
use Spryker\Zed\CmsBlock\Persistence\CmsBlockRepositoryInterface;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group CmsBlock
 * @group Business
 * @group KeyProvider
 * @group CmsBlockKeyProviderTest
 * Add your own group annotations below this line
 */
class CmsBlockKeyProviderTest extends Unit
{
    protected const string KEY_PATTERN = '/^blck-[0-9a-f]{32}$/';

    public function testGenerateKeyWhenKeyIsFreeThenReturnsPrefixedRandomKey(): void
    {
        // Arrange
        $cmsBlockKeyProvider = new CmsBlockKeyProvider($this->createRepositoryStub(false));

        // Act
        $key = $cmsBlockKeyProvider->generateKey();

        // Assert
        $this->assertMatchesRegularExpression(static::KEY_PATTERN, $key);
    }

    public function testGenerateKeyWhenCalledRepeatedlyThenReturnsDistinctKeys(): void
    {
        // Arrange
        $cmsBlockKeyProvider = new CmsBlockKeyProvider($this->createRepositoryStub(false));

        // Act
        $keys = [
            $cmsBlockKeyProvider->generateKey(),
            $cmsBlockKeyProvider->generateKey(),
            $cmsBlockKeyProvider->generateKey(),
        ];

        // Assert
        $this->assertSame($keys, array_unique($keys));
    }

    public function testGenerateKeyWhenFirstCandidateCollidesThenRetriesAndReturnsFreeKey(): void
    {
        // Arrange
        $cmsBlockRepositoryStub = $this->createMock(CmsBlockRepositoryInterface::class);
        $cmsBlockRepositoryStub->method('hasKey')->willReturnOnConsecutiveCalls(true, false);
        $cmsBlockKeyProvider = new CmsBlockKeyProvider($cmsBlockRepositoryStub);

        // Act
        $key = $cmsBlockKeyProvider->generateKey();

        // Assert
        $this->assertMatchesRegularExpression(static::KEY_PATTERN, $key);
    }

    public function testGenerateKeyWhenEveryCandidateCollidesThenThrowsCmsBlockKeyNotCreatedException(): void
    {
        // Arrange
        $cmsBlockKeyProvider = new CmsBlockKeyProvider($this->createRepositoryStub(true));

        // Assert
        $this->expectException(CmsBlockKeyNotCreatedException::class);

        // Act
        $cmsBlockKeyProvider->generateKey();
    }

    public function testGenerateKeyByIdCmsBlockWhenIdBasedKeyIsFreeThenReturnsIdBasedKey(): void
    {
        // Arrange
        $cmsBlockKeyProvider = new CmsBlockKeyProvider($this->createRepositoryStub(false));

        // Act
        $key = $cmsBlockKeyProvider->generateKeyByIdCmsBlock(42);

        // Assert
        $this->assertSame('blck-42', $key);
    }

    public function testGenerateKeyByIdCmsBlockWhenIdBasedKeyIsTakenThenReturnsRandomKey(): void
    {
        // Arrange
        $cmsBlockRepositoryStub = $this->createMock(CmsBlockRepositoryInterface::class);
        $cmsBlockRepositoryStub->method('hasKey')->willReturnOnConsecutiveCalls(true, false);
        $cmsBlockKeyProvider = new CmsBlockKeyProvider($cmsBlockRepositoryStub);

        // Act
        $key = $cmsBlockKeyProvider->generateKeyByIdCmsBlock(42);

        // Assert
        $this->assertMatchesRegularExpression(static::KEY_PATTERN, $key);
    }

    protected function createRepositoryStub(bool $hasKey): CmsBlockRepositoryInterface
    {
        $cmsBlockRepositoryStub = $this->createMock(CmsBlockRepositoryInterface::class);
        $cmsBlockRepositoryStub->method('hasKey')->willReturn($hasKey);

        return $cmsBlockRepositoryStub;
    }
}
