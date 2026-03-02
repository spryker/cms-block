<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CmsBlock\Communication;

use Spryker\Shared\Twig\Loader\FilesystemLoader;
use Spryker\Shared\Twig\Loader\FilesystemLoaderInterface;
use Spryker\Shared\Twig\TwigFunctionProvider;
use Spryker\Zed\CmsBlock\CmsBlockDependencyProvider;
use Spryker\Zed\CmsBlock\Communication\Twig\RenderCmsBlockAsTwigFunctionProvider;
use Spryker\Zed\CmsBlock\Dependency\Facade\CmsBlockToStoreFacadeInterface;
use Spryker\Zed\Kernel\Communication\AbstractCommunicationFactory;
use Twig\TwigFunction;

/**
 * @method \Spryker\Zed\CmsBlock\CmsBlockConfig getConfig()
 * @method \Spryker\Zed\CmsBlock\Persistence\CmsBlockQueryContainerInterface getQueryContainer()
 * @method \Spryker\Zed\CmsBlock\Business\CmsBlockFacadeInterface getFacade()
 * @method \Spryker\Zed\CmsBlock\Persistence\CmsBlockRepositoryInterface getRepository()
 */
class CmsBlockCommunicationFactory extends AbstractCommunicationFactory
{
    public function createRenderCmsBlockAsTwigFunctionProvider(): TwigFunctionProvider
    {
        return new RenderCmsBlockAsTwigFunctionProvider(
            $this->getRepository(),
            $this->getStoreFacade(),
        );
    }

    public function createRenderCmsBlockAsTwigFunction(): TwigFunction
    {
        $functionProvider = $this->createRenderCmsBlockAsTwigFunctionProvider();

        return new TwigFunction(
            $functionProvider->getFunctionName(),
            $functionProvider->getFunction(),
            $functionProvider->getOptions(),
        );
    }

    public function createTwigFilesystemLoader(): FilesystemLoaderInterface
    {
        return new FilesystemLoader($this->getConfig()->getCmsBlockTemplatePaths(), 'CmsBlock');
    }

    public function getStoreFacade(): CmsBlockToStoreFacadeInterface
    {
        return $this->getProvidedDependency(CmsBlockDependencyProvider::FACADE_STORE);
    }
}
