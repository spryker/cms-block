<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\CmsBlock\Business;

use ArrayObject;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\CmsBlockConditionsTransfer;
use Generated\Shared\Transfer\CmsBlockCriteriaTransfer;
use Generated\Shared\Transfer\CmsBlockGlossaryPlaceholderTransfer;
use Generated\Shared\Transfer\CmsBlockGlossaryPlaceholderTranslationTransfer;
use Generated\Shared\Transfer\CmsBlockGlossaryTransfer;
use Generated\Shared\Transfer\CmsBlockTransfer;
use Generated\Shared\Transfer\StoreRelationTransfer;
use Spryker\Zed\CmsBlock\Business\CmsBlockFacade;
use Spryker\Zed\CmsBlock\Business\CmsBlockFacadeInterface;
use SprykerTest\Zed\CmsBlock\CmsBlockBusinessTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group CmsBlock
 * @group Business
 * @group Facade
 * @group GetCmsBlockCollectionFacadeTest
 * Add your own group annotations below this line
 */
class GetCmsBlockCollectionFacadeTest extends Unit
{
    protected const string STORE_NAME = 'DE';

    protected const string STORE_NAME_OTHER = 'AT';

    protected const string LOCALE_NAME = 'en_US';

    protected const string LOCALE_NAME_OTHER = 'de_DE';

    protected const string PLACEHOLDER = 'content';

    protected const string TRANSLATION = 'Block body';

    protected const string TRANSLATION_OTHER = 'Blockinhalt';

    protected const array TRANSLATIONS_BY_LOCALE_NAME = [
        self::LOCALE_NAME => self::TRANSLATION,
        self::LOCALE_NAME_OTHER => self::TRANSLATION_OTHER,
    ];

    protected CmsBlockBusinessTester $tester;

    public function testGetCmsBlockCollectionReturnsTheBlockWithItsTemplateAndPlaceholders(): void
    {
        // Arrange
        $cmsBlockTransfer = $this->haveCmsBlockWithGlossary(static::STORE_NAME);

        // Act
        $cmsBlockCollectionTransfer = $this->createCmsBlockFacade()->getCmsBlockCollection(
            $this->createCmsBlockCriteria((string)$cmsBlockTransfer->getName(), static::STORE_NAME),
        );

        // Assert
        $this->assertSame(1, $cmsBlockCollectionTransfer->getCmsBlocks()->count());

        $foundCmsBlockTransfer = $cmsBlockCollectionTransfer->getCmsBlocks()->offsetGet(0);
        $this->assertSame($cmsBlockTransfer->getName(), $foundCmsBlockTransfer->getName());
        $this->assertNotNull($foundCmsBlockTransfer->getCmsBlockTemplate());
        $this->assertSame(
            static::TRANSLATION,
            $foundCmsBlockTransfer->getGlossaryOrFail()
                ->getGlossaryPlaceholders()
                ->offsetGet(0)
                ->getTranslations()
                ->offsetGet(0)
                ->getTranslation(),
        );
    }

    public function testGetCmsBlockCollectionDoesNotReturnABlockOfAnotherStore(): void
    {
        // Arrange
        $cmsBlockTransfer = $this->haveCmsBlockWithGlossary(static::STORE_NAME_OTHER);

        // Act
        $cmsBlockCollectionTransfer = $this->createCmsBlockFacade()->getCmsBlockCollection(
            $this->createCmsBlockCriteria((string)$cmsBlockTransfer->getName(), static::STORE_NAME),
        );

        // Assert
        $this->assertSame(0, $cmsBlockCollectionTransfer->getCmsBlocks()->count());
    }

    public function testGetCmsBlockCollectionReturnsInactiveAndExpiredBlocksBecauseFilteringIsTheCallersJob(): void
    {
        // Arrange
        $cmsBlockTransfer = $this->haveCmsBlockWithGlossary(static::STORE_NAME, static::TRANSLATIONS_BY_LOCALE_NAME, false);

        // Act
        $cmsBlockCollectionTransfer = $this->createCmsBlockFacade()->getCmsBlockCollection(
            $this->createCmsBlockCriteria((string)$cmsBlockTransfer->getName(), static::STORE_NAME),
        );

        // Assert
        $this->assertSame(1, $cmsBlockCollectionTransfer->getCmsBlocks()->count());
        $this->assertFalse($cmsBlockCollectionTransfer->getCmsBlocks()->offsetGet(0)->getIsActive());
    }

    public function testGetCmsBlockCollectionReturnsAllBlocksWithoutConditions(): void
    {
        // Arrange
        $cmsBlockTransfer = $this->haveCmsBlockWithGlossary(static::STORE_NAME);
        $otherStoreCmsBlockTransfer = $this->haveCmsBlockWithGlossary(static::STORE_NAME_OTHER);
        $bareCmsBlockTransfer = $this->haveCmsBlockWithoutGlossary();

        // Act
        $cmsBlockCollectionTransfer = $this->createCmsBlockFacade()->getCmsBlockCollection(new CmsBlockCriteriaTransfer());

        // Assert
        $cmsBlockNames = [];
        foreach ($cmsBlockCollectionTransfer->getCmsBlocks() as $foundCmsBlockTransfer) {
            $cmsBlockNames[] = $foundCmsBlockTransfer->getName();
        }

        $this->assertContains($cmsBlockTransfer->getName(), $cmsBlockNames);
        $this->assertContains($otherStoreCmsBlockTransfer->getName(), $cmsBlockNames);
        $this->assertContains($bareCmsBlockTransfer->getName(), $cmsBlockNames);
    }

    public function testGetCmsBlockCollectionIgnoresStoreConditionWhenNoStoreIsGiven(): void
    {
        // Arrange
        $cmsBlockTransfer = $this->haveCmsBlockWithGlossary(static::STORE_NAME_OTHER);

        // Act
        $cmsBlockCollectionTransfer = $this->createCmsBlockFacade()->getCmsBlockCollection(
            (new CmsBlockCriteriaTransfer())->setCmsBlockConditions(
                (new CmsBlockConditionsTransfer())
                    ->addCmsBlockName((string)$cmsBlockTransfer->getName())
                    ->addLocaleName(static::LOCALE_NAME),
            ),
        );

        // Assert
        $this->assertSame(1, $cmsBlockCollectionTransfer->getCmsBlocks()->count());
    }

    public function testGetCmsBlockCollectionReturnsTranslationsOfAllLocalesWhenNoLocaleIsGiven(): void
    {
        // Arrange
        $cmsBlockTransfer = $this->haveCmsBlockWithGlossary(static::STORE_NAME);

        // Act
        $cmsBlockCollectionTransfer = $this->createCmsBlockFacade()->getCmsBlockCollection(
            (new CmsBlockCriteriaTransfer())->setCmsBlockConditions(
                (new CmsBlockConditionsTransfer())->addCmsBlockName((string)$cmsBlockTransfer->getName()),
            ),
        );

        // Assert
        $this->assertSame(1, $cmsBlockCollectionTransfer->getCmsBlocks()->count());
        $this->assertCount(1, $cmsBlockCollectionTransfer->getCmsBlocks()->offsetGet(0)->getGlossaryOrFail()->getGlossaryPlaceholders());

        $translationsByLocaleName = [];
        foreach ($this->getTranslationsOfFirstPlaceholder($cmsBlockCollectionTransfer->getCmsBlocks()->offsetGet(0)) as $cmsBlockGlossaryPlaceholderTranslationTransfer) {
            $translationsByLocaleName[(string)$cmsBlockGlossaryPlaceholderTranslationTransfer->getLocaleName()] = $cmsBlockGlossaryPlaceholderTranslationTransfer->getTranslation();
        }

        $this->assertEqualsCanonicalizing(static::TRANSLATIONS_BY_LOCALE_NAME, $translationsByLocaleName);
    }

    public function testGetCmsBlockCollectionReturnsOnlyTheTranslationOfTheRequestedLocale(): void
    {
        // Arrange
        $cmsBlockTransfer = $this->haveCmsBlockWithGlossary(static::STORE_NAME);
        $idLocale = $this->tester->getLocator()->locale()->facade()->getLocale(static::LOCALE_NAME_OTHER)->getIdLocaleOrFail();

        // Act
        $cmsBlockCollectionTransfer = $this->createCmsBlockFacade()->getCmsBlockCollection(
            (new CmsBlockCriteriaTransfer())->setCmsBlockConditions(
                (new CmsBlockConditionsTransfer())
                    ->addCmsBlockName((string)$cmsBlockTransfer->getName())
                    ->addLocaleName(static::LOCALE_NAME_OTHER),
            ),
        );

        // Assert
        $this->assertSame(1, $cmsBlockCollectionTransfer->getCmsBlocks()->count());

        $cmsBlockGlossaryPlaceholderTranslationTransfers = $this->getTranslationsOfFirstPlaceholder($cmsBlockCollectionTransfer->getCmsBlocks()->offsetGet(0));
        $this->assertCount(1, $cmsBlockGlossaryPlaceholderTranslationTransfers);

        $cmsBlockGlossaryPlaceholderTranslationTransfer = $cmsBlockGlossaryPlaceholderTranslationTransfers->getArrayCopy()[0];
        $this->assertSame(static::LOCALE_NAME_OTHER, $cmsBlockGlossaryPlaceholderTranslationTransfer->getLocaleName());
        $this->assertSame($idLocale, $cmsBlockGlossaryPlaceholderTranslationTransfer->getFkLocale());
        $this->assertSame(static::TRANSLATION_OTHER, $cmsBlockGlossaryPlaceholderTranslationTransfer->getTranslation());
    }

    public function testGetCmsBlockCollectionReturnsOnlyTheBlockWithTheGivenKey(): void
    {
        // Arrange
        $cmsBlockTransfer = $this->haveCmsBlockWithGlossary(static::STORE_NAME);
        $this->haveCmsBlockWithGlossary(static::STORE_NAME);

        // Act
        $cmsBlockCollectionTransfer = $this->createCmsBlockFacade()->getCmsBlockCollection(
            (new CmsBlockCriteriaTransfer())->setCmsBlockConditions(
                (new CmsBlockConditionsTransfer())->addCmsBlockKey((string)$cmsBlockTransfer->getKey()),
            ),
        );

        // Assert
        $this->assertSame(1, $cmsBlockCollectionTransfer->getCmsBlocks()->count());
        $this->assertSame($cmsBlockTransfer->getKey(), $cmsBlockCollectionTransfer->getCmsBlocks()->offsetGet(0)->getKey());
    }

    public function testGetCmsBlockCollectionReturnsABlockWithoutPlaceholdersWhenALocaleIsGiven(): void
    {
        // Arrange
        $cmsBlockTransfer = $this->haveCmsBlockWithoutGlossary();

        // Act
        $cmsBlockCollectionTransfer = $this->createCmsBlockFacade()->getCmsBlockCollection(
            (new CmsBlockCriteriaTransfer())->setCmsBlockConditions(
                (new CmsBlockConditionsTransfer())
                    ->addCmsBlockName((string)$cmsBlockTransfer->getName())
                    ->addLocaleName(static::LOCALE_NAME),
            ),
        );

        // Assert
        $this->assertSame(1, $cmsBlockCollectionTransfer->getCmsBlocks()->count());
        $this->assertNull($cmsBlockCollectionTransfer->getCmsBlocks()->offsetGet(0)->getGlossary());
    }

    public function testGetCmsBlockCollectionReturnsThePlaceholderWithoutTranslationsWhenItIsNotTranslatedInTheRequestedLocale(): void
    {
        // Arrange
        $cmsBlockTransfer = $this->haveCmsBlockWithGlossary(static::STORE_NAME, [static::LOCALE_NAME => static::TRANSLATION]);

        // Act
        $cmsBlockCollectionTransfer = $this->createCmsBlockFacade()->getCmsBlockCollection(
            $this->createCmsBlockCriteria((string)$cmsBlockTransfer->getName(), static::STORE_NAME, static::LOCALE_NAME_OTHER),
        );

        // Assert
        $this->assertSame(1, $cmsBlockCollectionTransfer->getCmsBlocks()->count());

        $cmsBlockGlossaryPlaceholderTransfers = $cmsBlockCollectionTransfer->getCmsBlocks()->offsetGet(0)->getGlossaryOrFail()->getGlossaryPlaceholders();
        $this->assertCount(1, $cmsBlockGlossaryPlaceholderTransfers);
        $this->assertSame(static::PLACEHOLDER, $cmsBlockGlossaryPlaceholderTransfers->offsetGet(0)->getPlaceholder());
        $this->assertCount(0, $cmsBlockGlossaryPlaceholderTransfers->offsetGet(0)->getTranslations());
    }

    /**
     * @return \ArrayObject<int, \Generated\Shared\Transfer\CmsBlockGlossaryPlaceholderTranslationTransfer>
     */
    protected function getTranslationsOfFirstPlaceholder(CmsBlockTransfer $cmsBlockTransfer): ArrayObject
    {
        return $cmsBlockTransfer->getGlossaryOrFail()
            ->getGlossaryPlaceholders()
            ->offsetGet(0)
            ->getTranslations();
    }

    protected function haveCmsBlockWithoutGlossary(): CmsBlockTransfer
    {
        $cmsBlockTransfer = (new CmsBlockTransfer())
            ->setName(uniqid('cms-block-collection-bare-', true))
            ->setIsActive(true)
            ->setFkTemplate($this->tester->haveCmsBlockTemplate()->getIdCmsBlockTemplate())
            ->setStoreRelation(new StoreRelationTransfer());

        $this->createCmsBlockFacade()->createCmsBlock($cmsBlockTransfer);

        return $cmsBlockTransfer;
    }

    /**
     * @param array<string, string> $translationsByLocaleName
     */
    protected function haveCmsBlockWithGlossary(
        string $storeName,
        array $translationsByLocaleName = self::TRANSLATIONS_BY_LOCALE_NAME,
        bool $isActive = true
    ): CmsBlockTransfer {
        $cmsBlockTemplateTransfer = $this->tester->haveCmsBlockTemplate();

        $cmsBlockTransfer = (new CmsBlockTransfer())
            ->setName(uniqid('cms-block-collection-', true))
            ->setIsActive($isActive)
            ->setFkTemplate($cmsBlockTemplateTransfer->getIdCmsBlockTemplate())
            ->setStoreRelation(
                (new StoreRelationTransfer())->setIdStores([$this->getIdStore($storeName)]),
            );

        $this->createCmsBlockFacade()->createCmsBlock($cmsBlockTransfer);

        $cmsBlockGlossaryPlaceholderTransfer = (new CmsBlockGlossaryPlaceholderTransfer())
            ->setPlaceholder(static::PLACEHOLDER)
            ->setTemplateName((string)$cmsBlockTemplateTransfer->getTemplateName())
            ->setFkCmsBlock($cmsBlockTransfer->getIdCmsBlockOrFail());

        foreach ($translationsByLocaleName as $localeName => $translation) {
            $cmsBlockGlossaryPlaceholderTransfer->addTranslation(
                (new CmsBlockGlossaryPlaceholderTranslationTransfer())
                    ->setLocaleName($localeName)
                    ->setTranslation($translation),
            );
        }

        $this->createCmsBlockFacade()->saveGlossary(
            (new CmsBlockGlossaryTransfer())->addGlossaryPlaceholder($cmsBlockGlossaryPlaceholderTransfer),
        );

        return $cmsBlockTransfer;
    }

    protected function createCmsBlockCriteria(
        string $cmsBlockName,
        string $storeName,
        string $localeName = self::LOCALE_NAME
    ): CmsBlockCriteriaTransfer {
        return (new CmsBlockCriteriaTransfer())->setCmsBlockConditions(
            (new CmsBlockConditionsTransfer())
                ->addCmsBlockName($cmsBlockName)
                ->addStoreName($storeName)
                ->addLocaleName($localeName),
        );
    }

    protected function getIdStore(string $storeName): int
    {
        return $this->tester->getLocator()->store()->facade()->getStoreByName($storeName)->getIdStoreOrFail();
    }

    protected function createCmsBlockFacade(): CmsBlockFacadeInterface
    {
        return new CmsBlockFacade();
    }
}
