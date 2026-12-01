<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CmsBlock\Communication\Reader;

interface SecretConfigurationKeyReaderInterface
{
    /**
     * @param array<string> $configurationKeys
     *
     * @return array<string>
     */
    public function getSecretConfigurationKeys(array $configurationKeys): array;
}
