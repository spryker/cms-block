<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CmsBlock\Business\Model;

use Generated\Shared\Transfer\CmsBlockTransfer;

interface CmsBlockWriterInterface
{
    public function activateById(int $idCmsBlock): void;

    public function deactivateById(int $idCmsBlock): void;

    public function updateCmsBlock(CmsBlockTransfer $cmsBlockTransfer): CmsBlockTransfer;

    public function createCmsBlock(CmsBlockTransfer $cmsBlockTransfer): CmsBlockTransfer;
}
