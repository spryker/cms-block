<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CmsBlock\Persistence\Mapper;

use Generated\Shared\Transfer\CmsBlockCollectionTransfer;
use Generated\Shared\Transfer\CmsBlockTransfer;
use Orm\Zed\CmsBlock\Persistence\SpyCmsBlock;
use Propel\Runtime\Collection\Collection;

interface CmsBlockMapperInterface
{
    public function mapCmsBlockEntityToTransfer(SpyCmsBlock $cmsBlockEntity): CmsBlockTransfer;

    public function mapCmsBlockEntityWithRelatedEntitiesToCmsBlockTransfer(
        SpyCmsBlock $cmsBlockEntity
    ): CmsBlockTransfer;

    /**
     * @param \Propel\Runtime\Collection\Collection<\Orm\Zed\CmsBlock\Persistence\SpyCmsBlock> $cmsBlockEntities
     * @param \Propel\Runtime\Collection\Collection<\Orm\Zed\Glossary\Persistence\SpyGlossaryTranslation> $glossaryTranslationEntities
     */
    public function mapCmsBlockEntitiesToCmsBlockCollectionTransfer(
        Collection $cmsBlockEntities,
        Collection $glossaryTranslationEntities,
        CmsBlockCollectionTransfer $cmsBlockCollectionTransfer
    ): CmsBlockCollectionTransfer;
}
