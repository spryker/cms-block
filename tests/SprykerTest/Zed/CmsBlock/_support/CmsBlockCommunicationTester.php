<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\CmsBlock;

use Codeception\Actor;
use Codeception\Stub;
use Generated\Shared\DataBuilder\CmsBlockBuilder;
use Generated\Shared\Transfer\CmsBlockGlossaryPlaceholderTransfer;
use Generated\Shared\Transfer\CmsBlockGlossaryPlaceholderTranslationTransfer;
use Generated\Shared\Transfer\CmsBlockGlossaryTransfer;
use Generated\Shared\Transfer\CmsBlockTransfer;
use Generated\Shared\Transfer\ConfigurationSettingCollectionTransfer;
use Generated\Shared\Transfer\ConfigurationSettingCriteriaTransfer;
use Generated\Shared\Transfer\ConfigurationSettingTransfer;
use Generated\Shared\Transfer\LocaleTransfer;
use Generated\Shared\Transfer\StoreRelationTransfer;
use Spryker\Zed\CmsBlock\Business\CmsBlockFacadeInterface;
use Spryker\Zed\CmsBlock\CmsBlockDependencyProvider;
use Spryker\Zed\CmsBlock\Communication\Plugin\Twig\CmsBlockTwigExtensionPlugin;
use Spryker\Zed\Configuration\Business\ConfigurationFacadeInterface;
use Twig\Environment;
use Twig\Loader\ArrayLoader;
use Twig\TwigFunction;

/**
 * @method void wantToTest($text)
 * @method void wantTo($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method \Codeception\Lib\Friend haveFriend($name, $actorClass = null)
 *
 * @SuppressWarnings(PHPMD)
 */
class CmsBlockCommunicationTester extends Actor
{
    use _generated\CmsBlockCommunicationTesterActions;

    public const string INCLUDABLE_TEMPLATE_NAME = '@CmsBlock/template/footer.twig';

    public const string INCLUDABLE_TEMPLATE_CONTENT = 'footer';

    public const string CONFIGURATION_KEY_PREFIX = 'feature:tab:group';

    public const string CONFIGURATION_KEY_PUBLIC = 'feature:tab:group:public';

    public const string CONFIGURATION_KEY_SECRET = 'feature:tab:group:secret';

    protected const string CONFIGURATION_RELATIVE_KEY_PUBLIC = 'public';

    protected const string CONFIGURATION_RELATIVE_KEY_SECRET = 'secret';

    protected const string PLACEHOLDER_NAME = 'content';

    /**
     * @uses \Spryker\Zed\CmsBlock\Communication\Twig\RenderCmsBlockAsTwigFunctionProvider::FUNCTION_NAME
     */
    protected const string FUNCTION_NAME_RENDER_CMS_BLOCK_AS_TWIG = 'renderCmsBlockAsTwig';

    public function haveCmsBlockWithPlaceholder(string $placeholderTemplate): CmsBlockTransfer
    {
        $cmsBlockTemplateTransfer = $this->haveCmsBlockTemplate();
        $cmsBlockTransfer = (new CmsBlockBuilder([CmsBlockTransfer::IS_ACTIVE => true]))->build()
            ->setIdCmsBlock(null)
            ->setFkTemplate($cmsBlockTemplateTransfer->getIdCmsBlockTemplateOrFail())
            ->setStoreRelation((new StoreRelationTransfer())->setIdStores([$this->getAllowedStore()->getIdStoreOrFail()]));

        $cmsBlockTransfer = $this->getCmsBlockFacade()->createCmsBlock($cmsBlockTransfer);
        $this->getCmsBlockFacade()->saveGlossary($this->createCmsBlockGlossaryTransfer($cmsBlockTransfer, $placeholderTemplate));

        return $cmsBlockTransfer->setCmsBlockTemplate($cmsBlockTemplateTransfer);
    }

    /**
     * @param array<string, mixed> $templateContext
     */
    public function renderCmsBlock(CmsBlockTransfer $cmsBlockTransfer, array $templateContext = [], bool $isDebug = false): string
    {
        $templatePath = $cmsBlockTransfer->getCmsBlockTemplateOrFail()->getTemplatePathOrFail();
        $twigEnvironment = new Environment(new ArrayLoader([
            $templatePath => sprintf('{{ placeholders.%s|raw }}', static::PLACEHOLDER_NAME),
            static::INCLUDABLE_TEMPLATE_NAME => static::INCLUDABLE_TEMPLATE_CONTENT,
        ]), ['debug' => $isDebug]);
        $twigEnvironment->addExtension($this->createCmsBlockTwigExtensionPlugin());
        $twigEnvironment->addFunction(new TwigFunction('render', fn (): string => 'rendered'));
        $twigEnvironment->addFunction(new TwigFunction('controller', fn (string $controller): string => $controller));
        $twigEnvironment->addFunction(new TwigFunction('configurationValue', fn (string $key): string => sprintf('value:%s', $key)));
        $twigEnvironment->addFunction(new TwigFunction('configurationValues', fn (string $prefix): array => [
            static::CONFIGURATION_RELATIVE_KEY_PUBLIC => 'public-value',
            static::CONFIGURATION_RELATIVE_KEY_SECRET => 'secret-value',
        ]));

        return $twigEnvironment
            ->createTemplate(sprintf('{{ %s(cmsBlockName, storeName, localeName, templateContext) }}', static::FUNCTION_NAME_RENDER_CMS_BLOCK_AS_TWIG))
            ->render([
                'cmsBlockName' => $cmsBlockTransfer->getNameOrFail(),
                'storeName' => $this->getAllowedStore()->getNameOrFail(),
                'localeName' => $this->getStoreLocale()->getLocaleNameOrFail(),
                'templateContext' => $templateContext,
            ]);
    }

    public function mockConfigurationFacadeWithSecretSetting(): void
    {
        $secretFlagsByKey = [static::CONFIGURATION_KEY_PUBLIC => false, static::CONFIGURATION_KEY_SECRET => true];
        $configurationFacadeMock = Stub::makeEmpty(ConfigurationFacadeInterface::class, [
            'getConfigurationSettingCollection' => function (
                ConfigurationSettingCriteriaTransfer $configurationSettingCriteriaTransfer
            ) use ($secretFlagsByKey): ConfigurationSettingCollectionTransfer {
                $configurationSettingCollectionTransfer = new ConfigurationSettingCollectionTransfer();

                foreach ($configurationSettingCriteriaTransfer->getConfigurationSettingConditionsOrFail()->getSettingKeys() as $settingKey) {
                    $configurationSettingCollectionTransfer->addSetting(
                        (new ConfigurationSettingTransfer())->setKey($settingKey)->setIsSecret($secretFlagsByKey[$settingKey] ?? false),
                    );
                }

                return $configurationSettingCollectionTransfer;
            },
        ]);

        $this->setDependency(CmsBlockDependencyProvider::FACADE_CONFIGURATION, $configurationFacadeMock);
    }

    protected function createCmsBlockGlossaryTransfer(CmsBlockTransfer $cmsBlockTransfer, string $placeholderTemplate): CmsBlockGlossaryTransfer
    {
        $cmsBlockGlossaryPlaceholderTranslationTransfer = (new CmsBlockGlossaryPlaceholderTranslationTransfer())
            ->setFkLocale($this->getStoreLocale()->getIdLocaleOrFail())
            ->setLocaleName($this->getStoreLocale()->getLocaleNameOrFail())
            ->setTranslation($placeholderTemplate);

        $cmsBlockGlossaryPlaceholderTransfer = (new CmsBlockGlossaryPlaceholderTransfer())
            ->setPlaceholder(static::PLACEHOLDER_NAME)
            ->setFkCmsBlock($cmsBlockTransfer->getIdCmsBlockOrFail())
            ->setTemplateName($cmsBlockTransfer->getNameOrFail())
            ->addTranslation($cmsBlockGlossaryPlaceholderTranslationTransfer);

        return (new CmsBlockGlossaryTransfer())->addGlossaryPlaceholder($cmsBlockGlossaryPlaceholderTransfer);
    }

    protected function getStoreLocale(): LocaleTransfer
    {
        $idLocale = $this->getDefaultLocaleByIdStore($this->getAllowedStore()->getIdStoreOrFail());

        return $this->getLocator()->locale()->facade()->getLocaleById($idLocale);
    }

    protected function createCmsBlockTwigExtensionPlugin(): CmsBlockTwigExtensionPlugin
    {
        $cmsBlockTwigExtensionPlugin = new CmsBlockTwigExtensionPlugin();
        $cmsBlockTwigExtensionPlugin->setFactory($this->getFactory());

        return $cmsBlockTwigExtensionPlugin;
    }

    protected function getCmsBlockFacade(): CmsBlockFacadeInterface
    {
        return $this->getLocator()->cmsBlock()->facade();
    }
}
