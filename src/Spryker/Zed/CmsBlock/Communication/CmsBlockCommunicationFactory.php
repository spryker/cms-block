<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CmsBlock\Communication;

use Spryker\Shared\Twig\Loader\FilesystemLoader;
use Spryker\Shared\Twig\Loader\FilesystemLoaderInterface;
use Spryker\Shared\Twig\Sandbox\TwigSandboxApplicationCallableBinder;
use Spryker\Shared\Twig\Sandbox\TwigSandboxApplicationCallableBinderInterface;
use Spryker\Shared\Twig\Sandbox\TwigSandboxEnvironmentBuilder;
use Spryker\Shared\Twig\Sandbox\TwigSandboxEnvironmentBuilderInterface;
use Spryker\Shared\Twig\Sandbox\TwigSandboxFragmentValidator;
use Spryker\Shared\Twig\Sandbox\TwigSandboxFragmentValidatorInterface;
use Spryker\Shared\Twig\Sandbox\TwigSandboxFunctionGuard;
use Spryker\Shared\Twig\Sandbox\TwigSandboxFunctionGuardInterface;
use Spryker\Shared\Twig\Sandbox\TwigSandboxNodeVisitor;
use Spryker\Shared\Twig\Sandbox\TwigSandboxRenderer;
use Spryker\Shared\Twig\Sandbox\TwigSandboxRendererInterface;
use Spryker\Shared\Twig\Sandbox\TwigSandboxRestrictedCallableExpander;
use Spryker\Shared\Twig\Sandbox\TwigSandboxRestrictedCallableExpanderInterface;
use Spryker\Shared\Twig\Sandbox\TwigSandboxSecurityErrorHandler;
use Spryker\Shared\Twig\Sandbox\TwigSandboxSecurityErrorHandlerInterface;
use Spryker\Shared\Twig\Sandbox\TwigSandboxSecurityPolicy;
use Spryker\Shared\Twig\Sandbox\TwigSandboxSecurityPolicyInterface;
use Spryker\Shared\Twig\TwigFunctionProvider;
use Spryker\Zed\CmsBlock\CmsBlockDependencyProvider;
use Spryker\Zed\CmsBlock\Communication\Reader\SecretConfigurationKeyReader;
use Spryker\Zed\CmsBlock\Communication\Reader\SecretConfigurationKeyReaderInterface;
use Spryker\Zed\CmsBlock\Communication\Twig\RenderCmsBlockAsTwigFunctionProvider;
use Spryker\Zed\CmsBlock\Dependency\Facade\CmsBlockToStoreFacadeInterface;
use Spryker\Zed\Configuration\Business\ConfigurationFacadeInterface;
use Spryker\Zed\Kernel\Communication\AbstractCommunicationFactory;
use Twig\NodeVisitor\NodeVisitorInterface;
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
            $this->getConfig(),
            $this->createTwigSandboxRenderer(),
        );
    }

    public function createTwigSandboxRenderer(): TwigSandboxRendererInterface
    {
        return new TwigSandboxRenderer($this->createTwigSandboxEnvironmentBuilder(), $this->createTwigSandboxSecurityPolicy());
    }

    public function createTwigSandboxEnvironmentBuilder(): TwigSandboxEnvironmentBuilderInterface
    {
        return new TwigSandboxEnvironmentBuilder(
            $this->createTwigSandboxSecurityPolicy(),
            $this->createTwigSandboxFunctionGuard(),
            $this->createTwigSandboxRestrictedCallableExpander(),
            $this->createTwigSandboxApplicationCallableBinder(),
            $this->createTwigSandboxSecurityErrorHandler(),
            $this->createTwigSandboxNodeVisitor(),
        );
    }

    public function createTwigSandboxNodeVisitor(): NodeVisitorInterface
    {
        return new TwigSandboxNodeVisitor();
    }

    public function createTwigSandboxApplicationCallableBinder(): TwigSandboxApplicationCallableBinderInterface
    {
        return new TwigSandboxApplicationCallableBinder();
    }

    public function createTwigSandboxRestrictedCallableExpander(): TwigSandboxRestrictedCallableExpanderInterface
    {
        return new TwigSandboxRestrictedCallableExpander($this->createTwigSandboxSecurityPolicy());
    }

    public function createTwigSandboxFunctionGuard(): TwigSandboxFunctionGuardInterface
    {
        return new TwigSandboxFunctionGuard(
            $this->createTwigSandboxSecurityPolicy(),
            $this->createTwigSandboxFragmentValidator(),
        );
    }

    public function createTwigSandboxSecurityErrorHandler(): TwigSandboxSecurityErrorHandlerInterface
    {
        return new TwigSandboxSecurityErrorHandler();
    }

    public function createTwigSandboxFragmentValidator(): TwigSandboxFragmentValidatorInterface
    {
        return new TwigSandboxFragmentValidator();
    }

    public function createTwigSandboxSecurityPolicy(): TwigSandboxSecurityPolicyInterface
    {
        return new TwigSandboxSecurityPolicy(
            $this->getConfig(),
            fn (array $configurationKeys): array => $this->createSecretConfigurationKeyReader()->getSecretConfigurationKeys($configurationKeys),
        );
    }

    public function createSecretConfigurationKeyReader(): SecretConfigurationKeyReaderInterface
    {
        return new SecretConfigurationKeyReader($this->getConfigurationFacade());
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

    public function getConfigurationFacade(): ?ConfigurationFacadeInterface
    {
        return $this->getProvidedDependency(CmsBlockDependencyProvider::FACADE_CONFIGURATION);
    }
}
