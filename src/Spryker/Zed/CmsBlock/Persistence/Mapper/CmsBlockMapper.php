<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CmsBlock\Persistence\Mapper;

use ArrayObject;
use Generated\Shared\Transfer\CmsBlockCollectionTransfer;
use Generated\Shared\Transfer\CmsBlockGlossaryPlaceholderTransfer;
use Generated\Shared\Transfer\CmsBlockGlossaryPlaceholderTranslationTransfer;
use Generated\Shared\Transfer\CmsBlockGlossaryTransfer;
use Generated\Shared\Transfer\CmsBlockTemplateTransfer;
use Generated\Shared\Transfer\CmsBlockTransfer;
use Orm\Zed\CmsBlock\Persistence\SpyCmsBlock;
use Orm\Zed\CmsBlock\Persistence\SpyCmsBlockGlossaryKeyMapping;
use Orm\Zed\CmsBlock\Persistence\SpyCmsBlockTemplate;
use Orm\Zed\Glossary\Persistence\SpyGlossaryTranslation;
use Propel\Runtime\Collection\Collection;

class CmsBlockMapper implements CmsBlockMapperInterface
{
    public function mapCmsBlockEntityToTransfer(SpyCmsBlock $cmsBlockEntity): CmsBlockTransfer
    {
        return (new CmsBlockTransfer())->fromArray($cmsBlockEntity->toArray(), true);
    }

    public function mapCmsBlockEntityWithRelatedEntitiesToCmsBlockTransfer(
        SpyCmsBlock $cmsBlockEntity
    ): CmsBlockTransfer {
        $cmsBlockTransfer = $this->mapCmsBlockEntityToTransfer($cmsBlockEntity);

        $cmsBlockTemplateTransfer = $this->mapCmsBlockTemplateEntityToTransfer(
            $cmsBlockEntity->getCmsBlockTemplate(),
            new CmsBlockTemplateTransfer(),
        );
        $cmsBlockTransfer->setCmsBlockTemplate($cmsBlockTemplateTransfer);

        $cmsBlockEntity->initSpyCmsBlockGlossaryKeyMappings(false);

        if (!$cmsBlockEntity->countSpyCmsBlockGlossaryKeyMappings()) {
            return $cmsBlockTransfer;
        }

        $cmsBlockGlossaryTransfer = new CmsBlockGlossaryTransfer();

        foreach ($cmsBlockEntity->getSpyCmsBlockGlossaryKeyMappings() as $cmsBlockGlossaryKeyMappingsEntity) {
            $cmsBlockGlossaryPlaceholderTransfer = $this->mapCmsBlockGlossaryKeyMappingsEntityToCmsBlockGlossaryPlaceholderTransfer(
                $cmsBlockGlossaryKeyMappingsEntity,
                new CmsBlockGlossaryPlaceholderTransfer(),
            );

            $cmsBlockGlossaryTransfer->addGlossaryPlaceholder($cmsBlockGlossaryPlaceholderTransfer);
        }

        return $cmsBlockTransfer->setGlossary($cmsBlockGlossaryTransfer);
    }

    /**
     * @param \Propel\Runtime\Collection\Collection<\Orm\Zed\CmsBlock\Persistence\SpyCmsBlock> $cmsBlockEntities
     * @param \Propel\Runtime\Collection\Collection<\Orm\Zed\Glossary\Persistence\SpyGlossaryTranslation> $glossaryTranslationEntities
     */
    public function mapCmsBlockEntitiesToCmsBlockCollectionTransfer(
        Collection $cmsBlockEntities,
        Collection $glossaryTranslationEntities,
        CmsBlockCollectionTransfer $cmsBlockCollectionTransfer
    ): CmsBlockCollectionTransfer {
        $cmsBlockGlossaryPlaceholderTranslationTransfersByIdGlossaryKey = [];
        foreach ($glossaryTranslationEntities as $glossaryTranslationEntity) {
            $cmsBlockGlossaryPlaceholderTranslationTransfersByIdGlossaryKey[$glossaryTranslationEntity->getFkGlossaryKey()][] = $this->mapGlossaryTranslationEntityToCmsBlockGlossaryPlaceholderTranslationTransfer(
                $glossaryTranslationEntity,
                new CmsBlockGlossaryPlaceholderTranslationTransfer(),
            );
        }

        foreach ($cmsBlockEntities as $cmsBlockEntity) {
            $cmsBlockCollectionTransfer->addCmsBlocks(
                $this->mapCmsBlockEntityWithPlaceholderTranslationsToCmsBlockTransfer(
                    $cmsBlockEntity,
                    $cmsBlockGlossaryPlaceholderTranslationTransfersByIdGlossaryKey,
                ),
            );
        }

        return $cmsBlockCollectionTransfer;
    }

    /**
     * @param array<int, array<\Generated\Shared\Transfer\CmsBlockGlossaryPlaceholderTranslationTransfer>> $cmsBlockGlossaryPlaceholderTranslationTransfersByIdGlossaryKey
     */
    protected function mapCmsBlockEntityWithPlaceholderTranslationsToCmsBlockTransfer(
        SpyCmsBlock $cmsBlockEntity,
        array $cmsBlockGlossaryPlaceholderTranslationTransfersByIdGlossaryKey
    ): CmsBlockTransfer {
        $cmsBlockTransfer = $this->mapCmsBlockEntityToTransfer($cmsBlockEntity);
        $cmsBlockTemplateEntity = $cmsBlockEntity->getCmsBlockTemplate();

        if ($cmsBlockTemplateEntity !== null) {
            $cmsBlockTransfer->setCmsBlockTemplate(
                $this->mapCmsBlockTemplateEntityToTransfer($cmsBlockTemplateEntity, new CmsBlockTemplateTransfer()),
            );
        }

        if ($cmsBlockEntity->getSpyCmsBlockGlossaryKeyMappings()->count() === 0) {
            return $cmsBlockTransfer;
        }

        $cmsBlockGlossaryTransfer = new CmsBlockGlossaryTransfer();
        foreach ($cmsBlockEntity->getSpyCmsBlockGlossaryKeyMappings() as $cmsBlockGlossaryKeyMappingEntity) {
            $cmsBlockGlossaryTransfer->addGlossaryPlaceholder(
                (new CmsBlockGlossaryPlaceholderTransfer())
                    ->fromArray($cmsBlockGlossaryKeyMappingEntity->toArray(), true)
                    ->setTranslations(new ArrayObject(
                        $cmsBlockGlossaryPlaceholderTranslationTransfersByIdGlossaryKey[$cmsBlockGlossaryKeyMappingEntity->getFkGlossaryKey()] ?? [],
                    )),
            );
        }

        return $cmsBlockTransfer->setGlossary($cmsBlockGlossaryTransfer);
    }

    protected function mapCmsBlockGlossaryKeyMappingsEntityToCmsBlockGlossaryPlaceholderTransfer(
        SpyCmsBlockGlossaryKeyMapping $cmsBlockGlossaryKeyMappingsEntity,
        CmsBlockGlossaryPlaceholderTransfer $cmsBlockGlossaryPlaceholderTransfer
    ): CmsBlockGlossaryPlaceholderTransfer {
        $cmsBlockGlossaryPlaceholderTransfer->fromArray($cmsBlockGlossaryKeyMappingsEntity->toArray(), true);
        $glossaryKeyEntity = $cmsBlockGlossaryKeyMappingsEntity->getGlossaryKey();
        $glossaryKeyEntity->initSpyGlossaryTranslations(false);

        if (!$glossaryKeyEntity->countSpyGlossaryTranslations()) {
            return $cmsBlockGlossaryPlaceholderTransfer;
        }

        foreach ($glossaryKeyEntity->getSpyGlossaryTranslations() as $glossaryTranslationEntity) {
            $cmsBlockGlossaryPlaceholderTranslationTransfer = $this->mapGlossaryTranslationEntityToCmsBlockGlossaryPlaceholderTranslationTransfer(
                $glossaryTranslationEntity,
                new CmsBlockGlossaryPlaceholderTranslationTransfer(),
            );

            $cmsBlockGlossaryPlaceholderTransfer->addTranslation($cmsBlockGlossaryPlaceholderTranslationTransfer);
        }

        return $cmsBlockGlossaryPlaceholderTransfer;
    }

    protected function mapGlossaryTranslationEntityToCmsBlockGlossaryPlaceholderTranslationTransfer(
        SpyGlossaryTranslation $glossaryTranslationEntity,
        CmsBlockGlossaryPlaceholderTranslationTransfer $cmsBlockGlossaryPlaceholderTranslationTransfer
    ): CmsBlockGlossaryPlaceholderTranslationTransfer {
        $cmsBlockGlossaryPlaceholderTranslationTransfer->fromArray($glossaryTranslationEntity->toArray(), true);

        return $cmsBlockGlossaryPlaceholderTranslationTransfer
            ->setTranslation($glossaryTranslationEntity->getValue())
            ->setLocaleName($glossaryTranslationEntity->getLocale()->getLocaleName());
    }

    protected function mapCmsBlockTemplateEntityToTransfer(
        SpyCmsBlockTemplate $spyCmsBlockTemplate,
        CmsBlockTemplateTransfer $cmsBlockTemplateTransfer
    ): CmsBlockTemplateTransfer {
        return $cmsBlockTemplateTransfer->fromArray($spyCmsBlockTemplate->toArray(), true);
    }
}
