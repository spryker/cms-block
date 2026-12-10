<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CmsBlock\Persistence;

use Generated\Shared\Transfer\CmsBlockCollectionTransfer;
use Generated\Shared\Transfer\CmsBlockCriteriaTransfer;
use Generated\Shared\Transfer\CmsBlockTransfer;

interface CmsBlockRepositoryInterface
{
    public function findCmsBlockById(int $idCmsBlock): ?CmsBlockTransfer;

    public function getCmsBlockCollection(CmsBlockCriteriaTransfer $cmsBlockCriteriaTransfer): CmsBlockCollectionTransfer;

    public function findMaxIdCmsBlock(): int;

    public function hasKey(string $key): bool;

    public function findCmsBlockWithGlossary(
        string $cmsBlockName,
        string $storeName,
        string $localeName
    ): ?CmsBlockTransfer;
}
