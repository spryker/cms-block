<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CmsBlock\Business\Model;

use Generated\Shared\Transfer\StoreRelationTransfer;

interface CmsBlockStoreRelationReaderInterface
{
    public function getStoreRelation(StoreRelationTransfer $storeRelationTransfer): StoreRelationTransfer;
}
