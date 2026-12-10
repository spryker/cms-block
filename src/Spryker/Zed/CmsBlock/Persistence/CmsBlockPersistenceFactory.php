<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CmsBlock\Persistence;

use Orm\Zed\CmsBlock\Persistence\SpyCmsBlockGlossaryKeyMappingQuery;
use Orm\Zed\CmsBlock\Persistence\SpyCmsBlockQuery;
use Orm\Zed\CmsBlock\Persistence\SpyCmsBlockStoreQuery;
use Orm\Zed\CmsBlock\Persistence\SpyCmsBlockTemplateQuery;
use Orm\Zed\Glossary\Persistence\SpyGlossaryTranslationQuery;
use Spryker\Zed\CmsBlock\Persistence\Mapper\CmsBlockMapper;
use Spryker\Zed\CmsBlock\Persistence\Mapper\CmsBlockMapperInterface;
use Spryker\Zed\Kernel\Persistence\AbstractPersistenceFactory;

/**
 * @method \Spryker\Zed\CmsBlock\CmsBlockConfig getConfig()
 * @method \Spryker\Zed\CmsBlock\Persistence\CmsBlockQueryContainerInterface getQueryContainer()
 * @method \Spryker\Zed\CmsBlock\Persistence\CmsBlockRepositoryInterface getRepository()
 */
class CmsBlockPersistenceFactory extends AbstractPersistenceFactory
{
    public function createCmsBlockQuery(): SpyCmsBlockQuery
    {
        return SpyCmsBlockQuery::create();
    }

    public function createCmsBlockGlossaryKeyMappingQuery(): SpyCmsBlockGlossaryKeyMappingQuery
    {
        return SpyCmsBlockGlossaryKeyMappingQuery::create();
    }

    public function createCmsBlockTemplateQuery(): SpyCmsBlockTemplateQuery
    {
        return SpyCmsBlockTemplateQuery::create();
    }

    public function createCmsBlockStoreQuery(): SpyCmsBlockStoreQuery
    {
        return SpyCmsBlockStoreQuery::create();
    }

    public function createGlossaryTranslationQuery(): SpyGlossaryTranslationQuery
    {
        return SpyGlossaryTranslationQuery::create();
    }

    public function createCmsBlockMapper(): CmsBlockMapperInterface
    {
        return new CmsBlockMapper();
    }
}
