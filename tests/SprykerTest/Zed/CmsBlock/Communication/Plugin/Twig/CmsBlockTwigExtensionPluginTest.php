<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\CmsBlock\Communication\Plugin\Twig;

use Codeception\Test\Unit;
use Spryker\Zed\CmsBlock\CmsBlockConfig;
use SprykerTest\Zed\CmsBlock\CmsBlockCommunicationTester;
use Twig\Error\Error;
use Twig\Sandbox\SecurityError;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group CmsBlock
 * @group Communication
 * @group Plugin
 * @group Twig
 * @group CmsBlockTwigExtensionPluginTest
 * Add your own group annotations below this line
 */
class CmsBlockTwigExtensionPluginTest extends Unit
{
    /**
     * @uses \Spryker\Shared\Twig\TwigConfig::SANDBOX_ACCESS_RESTRICTED_OUTPUT
     */
    protected const string ACCESS_RESTRICTED_OUTPUT = 'ACCESS RESTRICTED';

    /**
     * @uses \Symfony\Bridge\Twig\Extension\HttpKernelExtension::getFunctions()
     */
    protected const string FUNCTION_NAME_RENDER = 'render';

    /**
     * @uses \Symfony\Bridge\Twig\Extension\HttpKernelExtension::getFunctions()
     */
    protected const string FUNCTION_NAME_CONTROLLER = 'controller';

    protected CmsBlockCommunicationTester $tester;

    public function testGivenPlaceholderTwigSandboxEnabledWhenPlaceholderPassesFunctionNameToFilterInDebugModeThenTwigErrorIsThrown(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isPlaceholderTwigSandboxEnabled', true);
        $cmsBlockTransfer = $this->tester->haveCmsBlockWithPlaceholder("{{ ['HOME']|map('getenv')|join }}");

        // Expect
        $this->expectException(Error::class);
        $this->expectExceptionMessageMatches('/The callable passed to the "map" filter must be a Closure in sandbox mode/');

        // Act
        $this->tester->renderCmsBlock($cmsBlockTransfer, [], true);
    }

    public function testGivenPlaceholderTwigSandboxEnabledWhenPlaceholderPassesFunctionNameToFilterThenAccessRestrictedIsRenderedInItsPlace(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isPlaceholderTwigSandboxEnabled', true);
        $cmsBlockTransfer = $this->tester->haveCmsBlockWithPlaceholder("before {{ ['HOME']|map('getenv')|join }} after");

        // Act
        $output = $this->tester->renderCmsBlock($cmsBlockTransfer);

        // Assert
        $this->assertSame(sprintf('before %s after', static::ACCESS_RESTRICTED_OUTPUT), $output);
    }

    public function testGivenPlaceholderTwigSandboxEnabledWhenPlaceholderUsesAllowedConstructsThenPlaceholderIsRendered(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isPlaceholderTwigSandboxEnabled', true);
        $cmsBlockTransfer = $this->tester->haveCmsBlockWithPlaceholder('{% for name in names %}{{ name|upper }}{% endfor %}-{{ cmsBlock.name }}-{{ cmsBlock.toArray().name }}');

        // Act
        $output = $this->tester->renderCmsBlock($cmsBlockTransfer, ['names' => ['a', 'b'], 'cmsBlock' => $cmsBlockTransfer]);

        // Assert
        $this->assertSame(sprintf('AB-%1$s-%1$s', $cmsBlockTransfer->getName()), $output);
    }

    public function testGivenPlaceholderTwigSandboxEnabledWhenPlaceholderCallsTransferWriterThenAccessRestrictedIsRenderedInItsPlace(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isPlaceholderTwigSandboxEnabled', true);
        $cmsBlockTransfer = $this->tester->haveCmsBlockWithPlaceholder("before {{ cmsBlock.setName('changed') }} after");

        // Act
        $output = $this->tester->renderCmsBlock($cmsBlockTransfer, ['cmsBlock' => $cmsBlockTransfer]);

        // Assert
        $this->assertSame(sprintf('before %s after', static::ACCESS_RESTRICTED_OUTPUT), $output);
    }

    public function testGivenPlaceholderTwigSandboxEnabledWhenPlaceholderCallsTransferWriterInDebugModeThenSecurityErrorIsThrown(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isPlaceholderTwigSandboxEnabled', true);
        $cmsBlockTransfer = $this->tester->haveCmsBlockWithPlaceholder("before {{ cmsBlock.setName('changed') }} after");

        // Expect
        $this->expectException(SecurityError::class);

        // Act
        $this->tester->renderCmsBlock($cmsBlockTransfer, ['cmsBlock' => $cmsBlockTransfer], true);
    }

    public function testGivenPlaceholderTwigSandboxEnabledWhenPlaceholderRendersFragmentsWithDefaultRestrictionsThenAccessRestrictedIsRenderedInTheirPlace(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isPlaceholderTwigSandboxEnabled', true);
        $cmsBlockTransfer = $this->tester->haveCmsBlockWithPlaceholder("before {{ render('/customer/index/table?length=500') }}|{{ render(controller('/customer/index/table')) }} after");

        // Act
        $output = $this->tester->renderCmsBlock($cmsBlockTransfer);

        // Assert
        $this->assertSame(sprintf('before %1$s|%1$s after', static::ACCESS_RESTRICTED_OUTPUT), $output);
    }

    public function testGivenPlaceholderTwigSandboxEnabledAndRenderAllowedWhenPlaceholderRendersFragmentsThenOnlyInternalFragmentIsRendered(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isPlaceholderTwigSandboxEnabled', true);
        $this->tester->mockConfigMethod('getTwigSandboxRestrictedFunctions', array_values(array_diff(
            (new CmsBlockConfig())->getTwigSandboxRestrictedFunctions(),
            [static::FUNCTION_NAME_RENDER, static::FUNCTION_NAME_CONTROLLER],
        )));
        $cmsBlockTransfer = $this->tester->haveCmsBlockWithPlaceholder("{{ render('/user') }}|{{ render('/en/my_page') }}|{{ render('https://example.com/user') }}");

        // Act
        $output = $this->tester->renderCmsBlock($cmsBlockTransfer);

        // Assert
        $this->assertSame(sprintf('rendered|rendered|%s', static::ACCESS_RESTRICTED_OUTPUT), $output);
    }

    public function testGivenPlaceholderTwigSandboxEnabledWhenPlaceholderReadsConfigurationValuesThenOnlySettingThatIsNotSecretIsRendered(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isPlaceholderTwigSandboxEnabled', true);
        $this->tester->mockConfigurationFacadeWithSecretSetting();
        $cmsBlockTransfer = $this->tester->haveCmsBlockWithPlaceholder(sprintf(
            "{{ configurationValue('%s') }}|{{ configurationValue('%s') }}",
            CmsBlockCommunicationTester::CONFIGURATION_KEY_PUBLIC,
            CmsBlockCommunicationTester::CONFIGURATION_KEY_SECRET,
        ));

        // Act
        $output = $this->tester->renderCmsBlock($cmsBlockTransfer);

        // Assert
        $this->assertSame(sprintf('value:%s|%s', CmsBlockCommunicationTester::CONFIGURATION_KEY_PUBLIC, static::ACCESS_RESTRICTED_OUTPUT), $output);
    }

    public function testGivenPlaceholderTwigSandboxEnabledWhenPlaceholderReadsConfigurationValuesByPrefixThenSecretSettingIsLeftOut(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isPlaceholderTwigSandboxEnabled', true);
        $this->tester->mockConfigurationFacadeWithSecretSetting();
        $cmsBlockTransfer = $this->tester->haveCmsBlockWithPlaceholder(sprintf(
            "{%% for key, value in configurationValues('%s') %%}{{ key }}={{ value }};{%% endfor %%}",
            CmsBlockCommunicationTester::CONFIGURATION_KEY_PREFIX,
        ));

        // Act
        $output = $this->tester->renderCmsBlock($cmsBlockTransfer);

        // Assert
        $this->assertSame('public=public-value;', $output);
    }

    /**
     * @dataProvider secretConfigurationKeyArgumentDataProvider
     */
    public function testGivenPlaceholderTwigSandboxEnabledWhenPlaceholderPassesSecretKeyOtherThanAsStringArgumentThenAccessRestrictedIsRendered(
        string $placeholderTemplate
    ): void {
        // Arrange
        $this->tester->mockConfigMethod('isPlaceholderTwigSandboxEnabled', true);
        $this->tester->mockConfigurationFacadeWithSecretSetting();
        $cmsBlockTransfer = $this->tester->haveCmsBlockWithPlaceholder(sprintf($placeholderTemplate, CmsBlockCommunicationTester::CONFIGURATION_KEY_SECRET));

        // Act
        $output = $this->tester->renderCmsBlock($cmsBlockTransfer);

        // Assert
        $this->assertSame(sprintf('before %s after', static::ACCESS_RESTRICTED_OUTPUT), $output);
    }

    /**
     * @return array<string, array<string>>
     */
    public static function secretConfigurationKeyArgumentDataProvider(): array
    {
        return [
            'key captured by a set tag' => ['{%% set key %%}%s{%% endset %%}before {{ configurationValue(key) }} after'],
            'key as a spread argument' => ["before {{ configurationValue(...{key: '%s'}) }} after"],
            'key as a named argument' => ["before {{ configurationValue(key: '%s') }} after"],
        ];
    }

    /**
     * @dataProvider restrictedPlaceholderContentDataProvider
     */
    public function testGivenPlaceholderTwigSandboxEnabledWhenPlaceholderUsesRestrictedConstructOutsideOfAnOutputExpressionThenWholePlaceholderIsAccessRestricted(
        string $placeholderTemplate
    ): void {
        // Arrange
        $this->tester->mockConfigMethod('isPlaceholderTwigSandboxEnabled', true);
        $cmsBlockTransfer = $this->tester->haveCmsBlockWithPlaceholder($placeholderTemplate);

        // Act
        $output = $this->tester->renderCmsBlock($cmsBlockTransfer);

        // Assert
        $this->assertSame(static::ACCESS_RESTRICTED_OUTPUT, $output);
    }

    /**
     * @return array<string, array<string>>
     */
    public static function restrictedPlaceholderContentDataProvider(): array
    {
        return [
            'restricted tag' => [sprintf("before {%% include '%s' %%} after", CmsBlockCommunicationTester::INCLUDABLE_TEMPLATE_NAME)],
            'restricted function in a set tag' => ["before {% set version = constant('PHP_INT_SIZE') %}{{ version }} after"],
        ];
    }

    public function testGivenPlaceholderTwigSandboxEnabledWhenPlaceholderLoadsTemplatesThenOnlyTemplateWithAllowedNameIsLoaded(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isPlaceholderTwigSandboxEnabled', true);
        $cmsBlockTransfer = $this->tester->haveCmsBlockWithPlaceholder("{{ include(templateName) }}|{{ source(templateName) }}|{{ source('/etc/passwd') }}");

        // Act
        $output = $this->tester->renderCmsBlock($cmsBlockTransfer, ['templateName' => CmsBlockCommunicationTester::INCLUDABLE_TEMPLATE_NAME]);

        // Assert
        $this->assertSame(sprintf('%1$s|%1$s|%2$s', CmsBlockCommunicationTester::INCLUDABLE_TEMPLATE_CONTENT, static::ACCESS_RESTRICTED_OUTPUT), $output);
    }

    public function testGivenPlaceholderTwigSandboxDisabledWhenPlaceholderUsesFunctionNotAllowedInSandboxThenPlaceholderIsRendered(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isPlaceholderTwigSandboxEnabled', false);
        $cmsBlockTransfer = $this->tester->haveCmsBlockWithPlaceholder("{{ constant('PHP_INT_SIZE') }}");

        // Act
        $output = $this->tester->renderCmsBlock($cmsBlockTransfer);

        // Assert
        $this->assertSame((string)PHP_INT_SIZE, $output);
    }
}
