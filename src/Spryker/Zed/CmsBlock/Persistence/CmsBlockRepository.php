<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CmsBlock\Persistence;

use Generated\Shared\Transfer\CmsBlockCollectionTransfer;
use Generated\Shared\Transfer\CmsBlockConditionsTransfer;
use Generated\Shared\Transfer\CmsBlockCriteriaTransfer;
use Generated\Shared\Transfer\CmsBlockTransfer;
use Orm\Zed\CmsBlock\Persistence\Map\SpyCmsBlockTableMap;
use Orm\Zed\CmsBlock\Persistence\SpyCmsBlockQuery;
use Propel\Runtime\Collection\Collection;
use Spryker\Zed\Kernel\Persistence\AbstractRepository;
use Spryker\Zed\PropelOrm\Business\Runtime\ActiveQuery\Criteria;

/**
 * @method \Spryker\Zed\CmsBlock\Persistence\CmsBlockPersistenceFactory getFactory()
 */
class CmsBlockRepository extends AbstractRepository implements CmsBlockRepositoryInterface
{
    public function findCmsBlockById(int $idCmsBlock): ?CmsBlockTransfer
    {
        $cmsBlockEntity = $this->getFactory()->createCmsBlockQuery()->findOneByIdCmsBlock($idCmsBlock);

        if (!$cmsBlockEntity) {
            return null;
        }

        return $this->getFactory()->createCmsBlockMapper()->mapCmsBlockEntityToTransfer($cmsBlockEntity);
    }

    public function findMaxIdCmsBlock(): int
    {
        /** @var int|null $maxIdCmsBlock */
        $maxIdCmsBlock = $this->getFactory()->createCmsBlockQuery()
            ->orderByIdCmsBlock(Criteria::DESC)
            ->select(SpyCmsBlockTableMap::COL_ID_CMS_BLOCK)
            ->findOne();

        return $maxIdCmsBlock ?: 0;
    }

    public function hasKey(string $key): bool
    {
        return $this->getFactory()
            ->createCmsBlockQuery()
            ->filterByKey($key)
            ->exists();
    }

    /**
     * @module Glossary
     * @module Locale
     * @module Store
     *
     * @param string $cmsBlockName
     * @param string $storeName
     * @param string $localeName
     *
     * @return \Generated\Shared\Transfer\CmsBlockTransfer|null
     */
    public function findCmsBlockWithGlossary(
        string $cmsBlockName,
        string $storeName,
        string $localeName
    ): ?CmsBlockTransfer {
        /** @var \Orm\Zed\CmsBlock\Persistence\SpyCmsBlockQuery $cmsBlockStorageQuery */
        $cmsBlockStorageQuery = $this->getFactory()->createCmsBlockQuery()
            ->filterByName($cmsBlockName)
            ->joinWithCmsBlockTemplate()
            ->joinWithSpyCmsBlockGlossaryKeyMapping()
            ->useSpyCmsBlockGlossaryKeyMappingQuery()
                ->joinWithGlossaryKey()
                ->useGlossaryKeyQuery()
                    ->joinWithSpyGlossaryTranslation()
                    ->useSpyGlossaryTranslationQuery()
                        ->joinWithLocale()
                        ->useLocaleQuery()
                            ->filterByLocaleName($localeName)
                        ->endUse()
                    ->endUse()
                ->endUse()
            ->endUse();

        $cmsBlockStorageQuery
            ->useSpyCmsBlockStoreQuery()
                ->useSpyStoreQuery()
                    ->filterByName($storeName)
                ->endUse()
            ->endUse();

        $cmsBlockEntities = $cmsBlockStorageQuery->find();

        if (!$cmsBlockEntities->count()) {
            return null;
        }

        /** @var \Orm\Zed\CmsBlock\Persistence\SpyCmsBlock $cmsBlockEntity */
        $cmsBlockEntity = $cmsBlockEntities->getFirst();

        return $this->getFactory()
            ->createCmsBlockMapper()
            ->mapCmsBlockEntityWithRelatedEntitiesToCmsBlockTransfer($cmsBlockEntity);
    }

    public function getCmsBlockCollection(CmsBlockCriteriaTransfer $cmsBlockCriteriaTransfer): CmsBlockCollectionTransfer
    {
        $cmsBlockConditionsTransfer = $cmsBlockCriteriaTransfer->getCmsBlockConditions() ?? new CmsBlockConditionsTransfer();
        $cmsBlockEntities = $this->buildCmsBlockCollectionQuery($cmsBlockConditionsTransfer)->find();

        // Translations come from a query of their own: a block row joined with several translations of one placeholder is a
        // nested one-to-many, which Propel hydrates incompletely when instance pooling is off (tests, queue workers).
        $glossaryTranslationEntities = $this->getGlossaryTranslationEntities(
            $this->extractGlossaryKeyIds($cmsBlockEntities),
            $cmsBlockConditionsTransfer->getLocaleNames(),
        );

        return $this->getFactory()
            ->createCmsBlockMapper()
            ->mapCmsBlockEntitiesToCmsBlockCollectionTransfer($cmsBlockEntities, $glossaryTranslationEntities, new CmsBlockCollectionTransfer());
    }

    /**
     * @module Store
     */
    protected function buildCmsBlockCollectionQuery(CmsBlockConditionsTransfer $cmsBlockConditionsTransfer): SpyCmsBlockQuery
    {
        /** @var \Orm\Zed\CmsBlock\Persistence\SpyCmsBlockQuery $cmsBlockQuery */
        $cmsBlockQuery = $this->getFactory()->createCmsBlockQuery();

        $cmsBlockQuery->joinWithCmsBlockTemplate();
        $cmsBlockQuery->leftJoinWithSpyCmsBlockGlossaryKeyMapping();

        if ($cmsBlockConditionsTransfer->getStoreNames() !== []) {
            $cmsBlockQuery->useSpyCmsBlockStoreQuery()
                ->useSpyStoreQuery()
                    ->filterByName_In($cmsBlockConditionsTransfer->getStoreNames())
                ->endUse()
            ->endUse();
        }

        if ($cmsBlockConditionsTransfer->getCmsBlockNames() !== []) {
            $cmsBlockQuery->filterByName_In($cmsBlockConditionsTransfer->getCmsBlockNames());
        }

        if ($cmsBlockConditionsTransfer->getCmsBlockKeys() !== []) {
            $cmsBlockQuery->filterByKey_In($cmsBlockConditionsTransfer->getCmsBlockKeys());
        }

        return $cmsBlockQuery;
    }

    /**
     * @param \Propel\Runtime\Collection\Collection<\Orm\Zed\CmsBlock\Persistence\SpyCmsBlock> $cmsBlockEntities
     *
     * @return array<int>
     */
    protected function extractGlossaryKeyIds(Collection $cmsBlockEntities): array
    {
        $glossaryKeyIds = [];
        foreach ($cmsBlockEntities as $cmsBlockEntity) {
            foreach ($cmsBlockEntity->getSpyCmsBlockGlossaryKeyMappings() as $cmsBlockGlossaryKeyMappingEntity) {
                $glossaryKeyIds[] = $cmsBlockGlossaryKeyMappingEntity->getFkGlossaryKey();
            }
        }

        return array_values(array_unique($glossaryKeyIds));
    }

    /**
     * @module Glossary
     * @module Locale
     *
     * @param array<int> $glossaryKeyIds
     * @param array<string> $localeNames
     *
     * @return \Propel\Runtime\Collection\Collection<\Orm\Zed\Glossary\Persistence\SpyGlossaryTranslation>
     */
    protected function getGlossaryTranslationEntities(array $glossaryKeyIds, array $localeNames): Collection
    {
        if ($glossaryKeyIds === []) {
            return new Collection();
        }

        $glossaryTranslationQuery = $this->getFactory()
            ->createGlossaryTranslationQuery()
            ->filterByFkGlossaryKey_In($glossaryKeyIds)
            ->joinWithLocale();

        if ($localeNames === []) {
            return $glossaryTranslationQuery->find();
        }

        return $glossaryTranslationQuery
            ->useLocaleQuery()
                ->filterByLocaleName_In($localeNames)
            ->endUse()
            ->find();
    }
}
