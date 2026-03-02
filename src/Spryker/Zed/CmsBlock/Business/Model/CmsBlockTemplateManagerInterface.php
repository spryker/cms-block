<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CmsBlock\Business\Model;

use Generated\Shared\Transfer\CmsBlockTemplateTransfer;
use Orm\Zed\CmsBlock\Persistence\SpyCmsBlockTemplate;

interface CmsBlockTemplateManagerInterface
{
    public function syncTemplate(string $templatePath): void;

    /**
     * @param string $name
     * @param string $path
     *
     * @return \Generated\Shared\Transfer\CmsBlockTemplateTransfer
     */
    public function createTemplate(string $name, string $path);

    /**
     * @param string $path
     *
     * @throws \Spryker\Zed\CmsBlock\Business\Exception\CmsBlockTemplateNotFoundException
     *
     * @return void
     */
    public function checkTemplateFileExists(string $path): void;

    public function hasTemplateFileById(int $idCmsBlockTemplate): bool;

    public function getTemplateById(int $idCmsBlockTemplate): ?SpyCmsBlockTemplate;

    public function findTemplateByPath(string $path): ?CmsBlockTemplateTransfer;
}
