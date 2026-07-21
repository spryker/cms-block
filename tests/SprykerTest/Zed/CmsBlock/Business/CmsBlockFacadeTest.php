<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\CmsBlock\Business;

use Codeception\Test\Unit;
use Exception;
use Generated\Shared\Transfer\CmsBlockGlossaryPlaceholderTransfer;
use Generated\Shared\Transfer\CmsBlockGlossaryPlaceholderTranslationTransfer;
use Generated\Shared\Transfer\CmsBlockGlossaryTransfer;
use Generated\Shared\Transfer\CmsBlockTransfer;
use Generated\Shared\Transfer\StoreRelationTransfer;
use Propel\Runtime\Exception\PropelException;
use Spryker\Zed\CmsBlock\Business\CmsBlockFacadeInterface;
use Spryker\Zed\CmsBlock\Business\KeyProvider\CmsBlockKeyProviderInterface;
use Spryker\Zed\CmsBlock\Business\Model\CmsBlockGlossaryWriterInterface;
use Spryker\Zed\CmsBlock\Business\Model\CmsBlockMapperInterface;
use Spryker\Zed\CmsBlock\Business\Model\CmsBlockStoreRelationWriterInterface;
use Spryker\Zed\CmsBlock\Business\Model\CmsBlockTemplateManagerInterface;
use Spryker\Zed\CmsBlock\Business\Model\CmsBlockWriter;
use Spryker\Zed\CmsBlock\Dependency\Facade\CmsBlockToTouchInterface;
use Spryker\Zed\CmsBlock\Persistence\CmsBlockQueryContainerInterface;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group CmsBlock
 * @group Business
 * @group Facade
 * @group CmsBlockFacadeTest
 * Add your own group annotations below this line
 */
class CmsBlockFacadeTest extends Unit
{
    /**
     * @var string
     */
    protected const STORE_NAME_DE = 'DE';

    /**
     * @var string
     */
    protected const STORE_NAME_AT = 'AT';

    /**
     * @var \SprykerTest\Zed\CmsBlock\CmsBlockBusinessTester
     */
    protected $tester;

    public function setUp(): void
    {
        parent::setUp();

        $this->tester->ensureCmsBlockTableIsEmpty();
    }

    public function testFindCmsBlockById(): void
    {
        $cmsBlockTransfer = $this->tester->haveCmsBlock();

        $cmsBlockTransfer = $this->createCmsBlockFacade()
            ->findCmsBlockById($cmsBlockTransfer->getIdCmsBlock());

        $this->assertInstanceOf(CmsBlockTransfer::class, $cmsBlockTransfer);
    }

    public function testActivateById(): void
    {
        $cmsBlockTransfer = $this->tester->haveCmsBlock(['is_active' => false]);

        $this->assertFalse($cmsBlockTransfer->getIsActive());

        $this->createCmsBlockFacade()
            ->activateById($cmsBlockTransfer->getIdCmsBlock());

        $cmsBlockTransfer = $this->createCmsBlockFacade()
            ->findCmsBlockById($cmsBlockTransfer->getIdCmsBlock());

        $this->assertTrue($cmsBlockTransfer->getIsActive());
    }

    public function testDeactivateById(): void
    {
        $cmsBlockTransfer = $this->tester->haveCmsBlock(['is_active' => true]);

        $this->assertTrue($cmsBlockTransfer->getIsActive());

        $this->createCmsBlockFacade()
            ->deactivateById($cmsBlockTransfer->getIdCmsBlock());

        $cmsBlockTransfer = $this->createCmsBlockFacade()
            ->findCmsBlockById($cmsBlockTransfer->getIdCmsBlock());

        $this->assertFalse($cmsBlockTransfer->getIsActive());
    }

    public function testUpdateCmsBlock(): void
    {
        $cmsBlockTransfer = $this->tester->haveCmsBlock();
        $cmsBlockTransfer->setName('Test name');

        $this->createCmsBlockFacade()
            ->updateCmsBlock($cmsBlockTransfer);

        $cmsBlockTransfer = $this->createCmsBlockFacade()
            ->findCmsBlockById($cmsBlockTransfer->getIdCmsBlock());

        $this->assertSame('Test name', $cmsBlockTransfer->getName());
    }

    public function testCreateCmsBlock(): void
    {
        $cmsBlockTemplateTransfer = $this->tester->haveCmsBlockTemplate();

        $cmsBlockTransfer = new CmsBlockTransfer();
        $cmsBlockTransfer->setName('Test name');
        $cmsBlockTransfer->setFkTemplate($cmsBlockTemplateTransfer->getIdCmsBlockTemplate());

        $this->createCmsBlockFacade()
            ->createCmsBlock($cmsBlockTransfer);

        $this->assertNotEmpty($cmsBlockTransfer->getIdCmsBlock());
    }

    public function testFindGlossaryPlaceholders(): void
    {
        $cmsBlockTransfer = $this->tester->haveCmsBlock();

        $translation = new CmsBlockGlossaryPlaceholderTranslationTransfer();
        $translation->setFkLocale(66);
        $translation->setTranslation('Test translation');

        $placeholder = new CmsBlockGlossaryPlaceholderTransfer();
        $placeholder->addTranslation($translation);
        $placeholder->setPlaceholder('placeholder');
        $placeholder->setFkCmsBlock($cmsBlockTransfer->getIdCmsBlock());
        $placeholder->setTemplateName('test template name');

        $glossary = new CmsBlockGlossaryTransfer();
        $glossary->addGlossaryPlaceholder($placeholder);

        $this->createCmsBlockFacade()
            ->saveGlossary($glossary);

        $glossary = $this->createCmsBlockFacade()
            ->findGlossary($cmsBlockTransfer->getIdCmsBlock());

        foreach ($glossary->getGlossaryPlaceholders() as $placeholder) {
            $this->assertSame('placeholder', $placeholder->getPlaceholder());
        }
    }

    public function testSaveGlossary(): void
    {
        $cmsBlockTransfer = $this->tester->haveCmsBlock();

        $translation = new CmsBlockGlossaryPlaceholderTranslationTransfer();
        $translation->setFkLocale(66);
        $translation->setTranslation('Test translation');

        $placeholder = new CmsBlockGlossaryPlaceholderTransfer();
        $placeholder->addTranslation($translation);
        $placeholder->setPlaceholder('placeholder');
        $placeholder->setFkCmsBlock($cmsBlockTransfer->getIdCmsBlock());
        $placeholder->setTemplateName('test template name');

        $glossary = new CmsBlockGlossaryTransfer();
        $glossary->addGlossaryPlaceholder($placeholder);

        $this->createCmsBlockFacade()
            ->saveGlossary($glossary);

        $glossary = $this->createCmsBlockFacade()
            ->findGlossary($cmsBlockTransfer->getIdCmsBlock());

        $this->assertNotEmpty($glossary);
    }

    public function testCreateTemplate(): void
    {
        $this->createCmsBlockFacade()
            ->createTemplate('test name', 'test path');

        $cmsBlockTemplateTransfer = $this->createCmsBlockFacade()
            ->findTemplate('test path');

        $this->assertNotEmpty($cmsBlockTemplateTransfer);
    }

    public function testFindTemplate(): void
    {
        $this->createCmsBlockFacade()
            ->createTemplate('test name', 'test path');

        $cmsBlockTemplateTransfer = $this->createCmsBlockFacade()
            ->findTemplate('test path');

        $this->assertSame('test name', $cmsBlockTemplateTransfer->getTemplateName());
    }

    /**
     * @dataProvider relationUpdate
     *
     * @param array<int> $originalRelation
     * @param array<int> $modifiedRelation
     *
     * @return void
     */
    public function testUpdateCmsBlockUpdatesStoreRelation(array $originalRelation, array $modifiedRelation): void
    {
        // Assign
        $originalRelationStoreIds = $this->tester->createStoresByNames($originalRelation);
        $modifiedRelationStoreIds = $this->tester->createStoresByNames($modifiedRelation);
        $cmsBlockTransfer = $this->tester->haveCmsBlock(
            [
                CmsBlockTransfer::STORE_RELATION => [
                    StoreRelationTransfer::ID_STORES => $originalRelationStoreIds,
                ],
            ],
        );

        $this->createCmsBlockFacade()->updateCmsBlock($cmsBlockTransfer);

        // Act
        $cmsBlockTransfer->getStoreRelation()->setIdStores($modifiedRelationStoreIds);
        $this->createCmsBlockFacade()
            ->updateCmsBlock($cmsBlockTransfer);

        $cmsBlockTransfer = $this->createCmsBlockFacade()
            ->findCmsBlockById($cmsBlockTransfer->getIdCmsBlock());

        $resultIdStores = $cmsBlockTransfer->getStoreRelation()->getIdStores();

        // Assert
        sort($resultIdStores);
        $this->assertEquals($modifiedRelationStoreIds, $resultIdStores);
    }

    public function relationUpdate(): array
    {
        return [
            [
                ['DE', 'AT'], ['AT'],
            ],
            [
                ['DE'], ['DE', 'AT'],
            ],
            [
                ['AT'], ['DE'],
            ],
        ];
    }

    public function testCreateCmsBlockSavesStoreRelation(): void
    {
        // Assign
        $expectedIdStores = $this->tester->createStoresByNames([
            static::STORE_NAME_DE,
            static::STORE_NAME_AT,
        ]);

        $cmsBlockTransfer = $this->tester->haveCmsBlock([
            CmsBlockTransfer::STORE_RELATION => [StoreRelationTransfer::ID_STORES => $expectedIdStores],
        ]);

        // Act
        $cmsBlockTransfer = $this->createCmsBlockFacade()->findCmsBlockById($cmsBlockTransfer->getIdCmsBlock());
        $resultIdStores = $cmsBlockTransfer->getStoreRelation()->getIdStores();

        // Assert
        sort($resultIdStores);
        $this->assertEquals($expectedIdStores, $resultIdStores);
    }

    public function testGivenGeneratedKeyAlreadyExistsWhenCreatingCmsBlockThenKeyIsRegeneratedAndBlockIsPersisted(): void
    {
        // Arrange
        $existingKey = 'blck-collision-' . uniqid('', true);
        $freeKey = 'blck-free-' . uniqid('', true);
        $this->tester->haveCmsBlock([CmsBlockTransfer::KEY => $existingKey]);

        $cmsBlockTemplateTransfer = $this->tester->haveCmsBlockTemplate();
        $cmsBlockTransfer = (new CmsBlockTransfer())
            ->setName('Race recovery block ' . uniqid('', true))
            ->setFkTemplate($cmsBlockTemplateTransfer->getIdCmsBlockTemplate());

        $keyProviderStub = $this->createMock(CmsBlockKeyProviderInterface::class);
        $keyProviderStub->method('generateKey')->willReturnOnConsecutiveCalls($existingKey, $freeKey);
        $this->tester->mockFactoryMethod('createCmsBlockKeyProvider', $keyProviderStub);

        // Act
        /** @var \Spryker\Zed\CmsBlock\Business\CmsBlockBusinessFactory $cmsBlockBusinessFactory */
        $cmsBlockBusinessFactory = $this->tester->getFactory();
        $cmsBlockBusinessFactory->createCmsBlockWrite()->createCmsBlock($cmsBlockTransfer);

        // Assert
        $this->assertSame($freeKey, $cmsBlockTransfer->getKey());
        $this->assertNotEmpty($cmsBlockTransfer->getIdCmsBlock());
    }

    public function testGivenIntegrityViolationOnNonKeyConstraintWhenCreatingCmsBlockThenExceptionIsSurfacedWithoutRetry(): void
    {
        // Arrange
        $name = 'Duplicate name ' . uniqid('', true);
        $this->tester->haveCmsBlock([CmsBlockTransfer::NAME => $name]);

        $cmsBlockTemplateTransfer = $this->tester->haveCmsBlockTemplate();
        $cmsBlockTransfer = (new CmsBlockTransfer())
            ->setName($name)
            ->setFkTemplate($cmsBlockTemplateTransfer->getIdCmsBlockTemplate());

        $keyProviderStub = $this->createMock(CmsBlockKeyProviderInterface::class);
        $keyProviderStub->expects($this->once())->method('generateKey')->willReturn('blck-free-' . uniqid('', true));
        $this->tester->mockFactoryMethod('createCmsBlockKeyProvider', $keyProviderStub);

        // Assert
        $this->expectException(PropelException::class);

        // Act
        /** @var \Spryker\Zed\CmsBlock\Business\CmsBlockBusinessFactory $cmsBlockBusinessFactory */
        $cmsBlockBusinessFactory = $this->tester->getFactory();
        $cmsBlockBusinessFactory->createCmsBlockWrite()->createCmsBlock($cmsBlockTransfer);
    }

    public function testGivenNonIntegrityViolationWhenCreatingCmsBlockThenExceptionIsSurfacedWithoutRetry(): void
    {
        // Arrange
        $keyProviderStub = $this->createMock(CmsBlockKeyProviderInterface::class);
        $keyProviderStub->expects($this->once())->method('generateKey')->willReturn('blck-free-' . uniqid('', true));

        $nonIntegrityViolation = new PropelException('write failed', 0, new Exception('deadlock detected', 40001));
        $cmsBlockWriter = $this->createCmsBlockWriterWithFailingTransaction($keyProviderStub, $nonIntegrityViolation);

        $cmsBlockTransfer = (new CmsBlockTransfer())->setFkTemplate(1);

        // Assert
        $this->expectException(PropelException::class);

        // Act
        $cmsBlockWriter->createCmsBlock($cmsBlockTransfer);
    }

    protected function createCmsBlockWriterWithFailingTransaction(
        CmsBlockKeyProviderInterface $cmsBlockKeyProvider,
        PropelException $propelException
    ): CmsBlockWriter {
        $cmsBlockWriterMock = $this->getMockBuilder(CmsBlockWriter::class)
            ->setConstructorArgs([
                $this->createMock(CmsBlockQueryContainerInterface::class),
                $this->createMock(CmsBlockMapperInterface::class),
                $this->createMock(CmsBlockGlossaryWriterInterface::class),
                $this->createMock(CmsBlockStoreRelationWriterInterface::class),
                $this->createMock(CmsBlockToTouchInterface::class),
                $this->createMock(CmsBlockTemplateManagerInterface::class),
                [],
                $cmsBlockKeyProvider,
            ])
            ->onlyMethods(['handleDatabaseTransaction'])
            ->getMock();

        $cmsBlockWriterMock->method('handleDatabaseTransaction')->willThrowException($propelException);

        return $cmsBlockWriterMock;
    }

    protected function createCmsBlockFacade(): CmsBlockFacadeInterface
    {
        return $this->tester->getLocator()->cmsBlock()->facade();
    }
}
