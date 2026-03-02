<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CmsBlock\Persistence\Mapper;

use Generated\Shared\Transfer\CmsBlockGlossaryPlaceholderTransfer;
use Generated\Shared\Transfer\CmsBlockGlossaryPlaceholderTranslationTransfer;
use Generated\Shared\Transfer\CmsBlockGlossaryTransfer;
use Generated\Shared\Transfer\CmsBlockTemplateTransfer;
use Generated\Shared\Transfer\CmsBlockTransfer;
use Orm\Zed\CmsBlock\Persistence\SpyCmsBlock;
use Orm\Zed\CmsBlock\Persistence\SpyCmsBlockGlossaryKeyMapping;
use Orm\Zed\CmsBlock\Persistence\SpyCmsBlockTemplate;
use Orm\Zed\Glossary\Persistence\SpyGlossaryTranslation;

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

        return $cmsBlockGlossaryPlaceholderTranslationTransfer->setTranslation($glossaryTranslationEntity->getValue());
    }

    protected function mapCmsBlockTemplateEntityToTransfer(
        SpyCmsBlockTemplate $spyCmsBlockTemplate,
        CmsBlockTemplateTransfer $cmsBlockTemplateTransfer
    ): CmsBlockTemplateTransfer {
        return $cmsBlockTemplateTransfer->fromArray($spyCmsBlockTemplate->toArray(), true);
    }
}
