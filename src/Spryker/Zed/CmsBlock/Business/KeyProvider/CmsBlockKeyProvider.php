<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CmsBlock\Business\KeyProvider;

use Spryker\Zed\CmsBlock\Business\Exception\CmsBlockKeyNotCreatedException;
use Spryker\Zed\CmsBlock\Persistence\CmsBlockRepositoryInterface;

class CmsBlockKeyProvider implements CmsBlockKeyProviderInterface
{
    protected const string KEY_GENERATOR_PREFIX = 'blck';

    protected const int KEY_GENERATOR_ITERATION_LIMIT = 10;

    protected const int KEY_RANDOM_BYTE_LENGTH = 16;

    public function __construct(protected CmsBlockRepositoryInterface $cmsBlockRepository)
    {
    }

    public function generateKey(): string
    {
        return $this->generateUniqueKey();
    }

    public function generateKeyByIdCmsBlock(int $idCmsBlock): string
    {
        $keyCandidate = $this->suggestCandidateByIdCmsBlock($idCmsBlock);

        if ($this->isCandidateSuitable($keyCandidate)) {
            return $keyCandidate;
        }

        return $this->generateUniqueKey();
    }

    /**
     * Keys use a 128-bit cryptographically random suffix, so two concurrent writers deriving the
     * same value is vanishingly unlikely (unlike the previous `max(id) + 1` scheme, which raced
     * deterministically under parallel inserts). The pre-write suitability check filters out a
     * collision with an already-persisted key before it can reach an INSERT and poison the
     * surrounding transaction; the unique constraint on the column remains the final backstop.
     *
     * @throws \Spryker\Zed\CmsBlock\Business\Exception\CmsBlockKeyNotCreatedException
     *
     * @return string
     */
    protected function generateUniqueKey(): string
    {
        $attempt = 0;
        do {
            if ($attempt >= static::KEY_GENERATOR_ITERATION_LIMIT) {
                throw new CmsBlockKeyNotCreatedException('Cannot create key: maximum iterations threshold met.');
            }

            $candidate = $this->generateRandomCandidate();
            $attempt++;
        } while (!$this->isCandidateSuitable($candidate));

        return $candidate;
    }

    protected function generateRandomCandidate(): string
    {
        return sprintf('%s-%s', static::KEY_GENERATOR_PREFIX, bin2hex(random_bytes(max(1, static::KEY_RANDOM_BYTE_LENGTH))));
    }

    protected function suggestCandidateByIdCmsBlock(int $idCmsBlock): string
    {
        return sprintf('%s-%d', static::KEY_GENERATOR_PREFIX, $idCmsBlock);
    }

    /**
     * @deprecated Use {@link generateUniqueKey()} instead. Kept for BC as modules may override or call this directly.
     *
     * @throws \Spryker\Zed\CmsBlock\Business\Exception\CmsBlockKeyNotCreatedException
     *
     * @return string
     */
    protected function getMaxIdBasedKey(): string
    {
        $index = $this->cmsBlockRepository->findMaxIdCmsBlock() + 1;

        $attempt = 0;
        do {
            if ($attempt >= static::KEY_GENERATOR_ITERATION_LIMIT) {
                throw new CmsBlockKeyNotCreatedException('Cannot create key: maximum iterations threshold met.');
            }

            $candidate = $this->suggestCandidateByIdCmsBlock($index);
            $index++;
            $attempt++;
        } while (!$this->isCandidateSuitable($candidate));

        return $candidate;
    }

    protected function isCandidateSuitable(string $candidate): bool
    {
        return !$this->cmsBlockRepository->hasKey($candidate);
    }
}
