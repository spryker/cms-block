<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CmsBlock\Communication\Reader;

use Generated\Shared\Transfer\ConfigurationSettingConditionsTransfer;
use Generated\Shared\Transfer\ConfigurationSettingCriteriaTransfer;
use Spryker\Zed\Configuration\Business\ConfigurationFacadeInterface;

/**
 * Reads which of the given configuration keys belong to settings that the configuration schema marks as `secret`.
 * In Zed, `configurationValue()` returns their decrypted values, so the Twig sandbox of CMS block placeholders
 * restricts them. Only the given keys are looked up, by the key that `configurationValue()` resolves, the `static_key`
 * of a setting included. Without the Configuration module, there are no secret settings.
 */
class SecretConfigurationKeyReader implements SecretConfigurationKeyReaderInterface
{
    public function __construct(protected ?ConfigurationFacadeInterface $configurationFacade)
    {
    }

    /**
     * @param array<string> $configurationKeys
     *
     * @return array<string>
     */
    public function getSecretConfigurationKeys(array $configurationKeys): array
    {
        if ($this->configurationFacade === null || $configurationKeys === []) {
            return [];
        }

        $configurationSettingCriteriaTransfer = (new ConfigurationSettingCriteriaTransfer())
            ->setConfigurationSettingConditions((new ConfigurationSettingConditionsTransfer())->setSettingKeys($configurationKeys));
        $secretConfigurationKeys = [];

        foreach ($this->configurationFacade->getConfigurationSettingCollection($configurationSettingCriteriaTransfer)->getSettings() as $configurationSettingTransfer) {
            if ($configurationSettingTransfer->getIsSecret()) {
                $secretConfigurationKeys[] = $configurationSettingTransfer->getKeyOrFail();
            }
        }

        return $secretConfigurationKeys;
    }
}
