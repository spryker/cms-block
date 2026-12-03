<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CmsBlock;

use Spryker\Zed\CmsBlock\Dependency\Facade\CmsBlockToEventFacadeBridge;
use Spryker\Zed\CmsBlock\Dependency\Facade\CmsBlockToGlossaryBridge;
use Spryker\Zed\CmsBlock\Dependency\Facade\CmsBlockToLocaleBridge;
use Spryker\Zed\CmsBlock\Dependency\Facade\CmsBlockToStoreFacadeBridge;
use Spryker\Zed\CmsBlock\Dependency\Facade\CmsBlockToTouchBridge;
use Spryker\Zed\CmsBlock\Dependency\QueryContainer\CmsBlockToGlossaryQueryContainerBridge;
use Spryker\Zed\Configuration\Business\ConfigurationFacadeInterface;
use Spryker\Zed\Kernel\AbstractBundleDependencyProvider;
use Spryker\Zed\Kernel\Container;

/**
 * @method \Spryker\Zed\CmsBlock\CmsBlockConfig getConfig()
 */
class CmsBlockDependencyProvider extends AbstractBundleDependencyProvider
{
    /**
     * @var string
     */
    public const FACADE_TOUCH = 'FACADE_TOUCH';

    /**
     * @var string
     */
    public const FACADE_EVENT = 'FACADE_EVENT';

    /**
     * @var string
     */
    public const FACADE_GLOSSARY = 'FACADE_GLOSSARY';

    /**
     * @var string
     */
    public const FACADE_LOCALE = 'FACADE_LOCALE';

    /**
     * @var string
     */
    public const FACADE_STORE = 'FACADE_STORE';

    public const string FACADE_CONFIGURATION = 'FACADE_CONFIGURATION';

    /**
     * @var string
     */
    public const QUERY_CONTAINER_GLOSSARY = 'QUERY_CONTAINER_GLOSSARY';

    /**
     * @var string
     */
    public const PLUGIN_CMS_BLOCK_UPDATE = 'CMS_BLOCK:PLUGIN_CMS_BLOCK_UPDATE';

    public function provideBusinessLayerDependencies(Container $container): Container
    {
        $container = parent::provideBusinessLayerDependencies($container);
        $container = $this->addTouchFacade($container);
        $container = $this->addEventFacade($container);
        $container = $this->addGlossaryFacade($container);
        $container = $this->addLocaleFacade($container);
        $container = $this->addGlossaryQueryContainer($container);
        $container = $this->addCmsBlockUpdatePlugins($container);

        return $container;
    }

    public function provideCommunicationLayerDependencies(Container $container): Container
    {
        $container = parent::provideCommunicationLayerDependencies($container);
        $container = $this->addStoreFacade($container);
        $container = $this->addConfigurationFacade($container);

        return $container;
    }

    /**
     * The Configuration module is optional. Without it, there are no secret settings to restrict.
     */
    protected function addConfigurationFacade(Container $container): Container
    {
        $container->set(static::FACADE_CONFIGURATION, function (Container $container): ?ConfigurationFacadeInterface {
            if (!interface_exists(ConfigurationFacadeInterface::class)) {
                return null;
            }

            return $container->getLocator()->configuration()->facade();
        });

        return $container;
    }

    protected function addTouchFacade(Container $container): Container
    {
        $container->set(static::FACADE_TOUCH, function (Container $container) {
            return new CmsBlockToTouchBridge($container->getLocator()->touch()->facade());
        });

        return $container;
    }

    protected function addEventFacade(Container $container): Container
    {
        $container->set(static::FACADE_EVENT, function (Container $container) {
            return new CmsBlockToEventFacadeBridge($container->getLocator()->event()->facade());
        });

        return $container;
    }

    protected function addGlossaryFacade(Container $container): Container
    {
        $container->set(static::FACADE_GLOSSARY, function (Container $container) {
            return new CmsBlockToGlossaryBridge($container->getLocator()->glossary()->facade());
        });

        return $container;
    }

    protected function addLocaleFacade(Container $container): Container
    {
        $container->set(static::FACADE_LOCALE, function (Container $container) {
            return new CmsBlockToLocaleBridge($container->getLocator()->locale()->facade());
        });

        return $container;
    }

    protected function addStoreFacade(Container $container): Container
    {
        $container->set(static::FACADE_STORE, function (Container $container) {
            return new CmsBlockToStoreFacadeBridge($container->getLocator()->store()->facade());
        });

        return $container;
    }

    protected function addGlossaryQueryContainer(Container $container): Container
    {
        $container->set(static::QUERY_CONTAINER_GLOSSARY, function (Container $container) {
            return new CmsBlockToGlossaryQueryContainerBridge($container->getLocator()->glossary()->queryContainer());
        });

        return $container;
    }

    protected function addCmsBlockUpdatePlugins(Container $container): Container
    {
        $container->set(static::PLUGIN_CMS_BLOCK_UPDATE, function (Container $container) {
            return $this->getCmsBlockUpdatePlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\CmsBlockExtension\Dependency\Plugin\CmsBlockUpdatePluginInterface>
     */
    protected function getCmsBlockUpdatePlugins(): array
    {
        return [];
    }
}
