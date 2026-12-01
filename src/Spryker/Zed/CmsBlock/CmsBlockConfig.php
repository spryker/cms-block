<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CmsBlock;

use Spryker\Shared\CmsBlock\CmsBlockConstants;
use Spryker\Shared\Kernel\KernelConstants;
use Spryker\Shared\Kernel\Transfer\AbstractTransfer;
use Spryker\Zed\Kernel\AbstractBundleConfig;

class CmsBlockConfig extends AbstractBundleConfig
{
    /**
     * @var string
     */
    protected const CMS_TWIG_TEMPLATE_PREFIX = '@CmsBlock';

    /**
     * @var string
     */
    protected const CMS_BLOCK_PLACEHOLDER_PATTERN = '/<!-- CMS_BLOCK_PLACEHOLDER : "[a-zA-Z0-9._-]*" -->/';

    /**
     * @var string
     */
    protected const CMS_BLOCK_PLACEHOLDER_VALUE_PATTERN = '/"([^"]+)"/';

    /**
     * @var string
     */
    protected const THEME_NAME_DEFAULT = 'default';

    /**
     * @var string
     */
    protected const CMS_BLOCK_ABSOLUTE_PATH_PATTERN = '%s/%s/%s/CmsBlock/Theme/%s%s';

    /**
     * @api
     *
     * @return string
     */
    public function getPlaceholderPattern(): string
    {
        return static::CMS_BLOCK_PLACEHOLDER_PATTERN;
    }

    /**
     * @api
     *
     * @return string
     */
    public function getPlaceholderValuePattern(): string
    {
        return static::CMS_BLOCK_PLACEHOLDER_VALUE_PATTERN;
    }

    /**
     * @api
     *
     * @param string $templateRelativePath
     *
     * @return array<string>
     */
    public function getTemplateRealPaths($templateRelativePath): array
    {
        $templatePaths = [];

        foreach ($this->getThemeNames() as $themeName) {
            $templatePaths[] = $this->getAbsolutePath($templateRelativePath, 'Shared', $themeName);
        }

        return $templatePaths;
    }

    protected function getAbsolutePath(
        string $templateRelativePath,
        string $twigLayer,
        string $themeName = self::THEME_NAME_DEFAULT
    ): string {
        $templateRelativePath = str_replace(static::CMS_TWIG_TEMPLATE_PREFIX, '', $templateRelativePath);
        $primaryNamespace = $this->get(CmsBlockConstants::PROJECT_NAMESPACE);
        $namespaces = array_unique(array_merge([$primaryNamespace], $this->get(KernelConstants::PROJECT_NAMESPACES)));

        foreach ($namespaces as $namespace) {
            $path = sprintf(
                static::CMS_BLOCK_ABSOLUTE_PATH_PATTERN,
                APPLICATION_SOURCE_DIR,
                $namespace,
                $twigLayer,
                $themeName,
                $templateRelativePath,
            );

            if (file_exists($path)) {
                return $path;
            }
        }

        return sprintf(
            static::CMS_BLOCK_ABSOLUTE_PATH_PATTERN,
            APPLICATION_SOURCE_DIR,
            $primaryNamespace,
            $twigLayer,
            $themeName,
            $templateRelativePath,
        );
    }

    /**
     * @api
     *
     * @return array<string>
     */
    public function getThemeNames(): array
    {
        if ($this->getThemeName() === '' || $this->getThemeName() === $this->getThemeNameDefault()) {
            return [
                $this->getThemeNameDefault(),
            ];
        }

        return [
            $this->getThemeName(),
            $this->getThemeNameDefault(),
        ];
    }

    /**
     * @api
     *
     * @return array<string>
     */
    public function getCmsBlockTemplatePaths(): array
    {
        $paths = [];
        $primaryNamespace = $this->get(CmsBlockConstants::PROJECT_NAMESPACE);
        $namespaces = array_unique(array_merge([$primaryNamespace], $this->get(KernelConstants::PROJECT_NAMESPACES)));

        foreach ($namespaces as $projectNamespace) {
            $path = sprintf(
                static::CMS_BLOCK_ABSOLUTE_PATH_PATTERN,
                APPLICATION_SOURCE_DIR,
                $projectNamespace,
                'Shared',
                static::THEME_NAME_DEFAULT,
                '',
            );

            if (is_dir($path)) {
                $paths[] = $path;
            }
        }

        return $paths;
    }

    /**
     * Specification:
     * - Defines whether the `renderCmsBlockAsTwig` Twig function renders CMS block placeholder content in a Twig sandbox.
     * - Placeholder content is written in the Back Office. In the sandbox, it cannot use the tags, filters, functions and tests that the `getTwigSandboxRestricted*()` methods return, it can only call the methods that `getTwigSandboxAllowedMethodClasses()` and `getTwigSandboxRestrictedMethodPrefixes()` allow, it can only load the templates that `getTwigSandboxAllowedTemplateExtensions()` allows, and it cannot read the `app` global.
     * - In the sandbox, an output expression that uses a restricted filter, function, test or method, such as `{{ constant('PHP_VERSION') }}`, renders `ACCESS RESTRICTED` instead, and the restriction is logged as a warning.
     * - In the sandbox, a restricted tag, or a restricted call outside of an output expression, renders `ACCESS RESTRICTED` instead of the whole placeholder content.
     * - In debug mode of the Zed Twig environment, a restriction throws a `Twig\Sandbox\SecurityError` instead of rendering `ACCESS RESTRICTED`.
     * - Without the sandbox, placeholder content is rendered by the application Twig environment and can call any Twig function or filter registered there.
     *
     * @api
     */
    public function isPlaceholderTwigSandboxEnabled(): bool
    {
        return false;
    }

    /**
     * Specification:
     * - Returns the Twig tags that CMS block placeholder content cannot use in the Twig sandbox.
     * - Restricts `include`, `embed`, `extends`, `import`, `from` and `use` by default. The `include()` function renders the templates that `getTwigSandboxAllowedTemplateExtensions()` allows.
     * - Tags that the application Twig extensions add are not available in the sandbox.
     *
     * @api
     *
     * @return array<string>
     */
    public function getTwigSandboxRestrictedTags(): array
    {
        return ['include', 'embed', 'extends', 'import', 'from', 'use'];
    }

    /**
     * Specification:
     * - Returns the Twig filters that CMS block placeholder content cannot use in the Twig sandbox.
     * - `executeFilterIfExists` does not execute these filters either.
     * - Restricts `serialize` by default: it reads objects without the sandbox method checks.
     *
     * @api
     *
     * @return array<string>
     */
    public function getTwigSandboxRestrictedFilters(): array
    {
        return ['serialize'];
    }

    /**
     * Specification:
     * - Returns the Twig functions that CMS block placeholder content cannot use in the Twig sandbox.
     * - A `*` matches any characters, so a name that ends with `*` restricts every function with that prefix.
     * - Restricts the functions that render a template from a string, read environment variables, constants or enums, or dump variables by default.
     * - Does not restrict `include()` and `source()` by default. They load only the templates that `getTwigSandboxAllowedTemplateExtensions()` allows.
     * - Does not restrict `configurationValue()` and `configurationValues()` by default. They do not read the settings that the configuration schema marks as `secret`: `configurationValue()` of a secret setting renders `ACCESS RESTRICTED`, and `configurationValues()` leaves secret settings out.
     * - Restricts `render`, `render_*`, `controller` and `fragment_uri` by default: a sub-request skips the Back Office firewall and access control, so placeholder content could read and change Back Office data, for example in an e-mail to its editor.
     * - When `render` and `controller` are removed from the list, `render()` only renders a relative URL, such as `/user/index` or `/`, or a controller reference of `/`-separated names of letters, digits and hyphens, such as `controller('/module/controller/action')`, with the inline strategy and without query parameters that start with `_`.
     * - Restricts the chart functions by default: they render Back Office statistics without an access control check.
     * - An application function that is not restricted and needs the Twig environment or context is called with the application environment and the application globals, so restrict every such function that CMS block placeholder content must not use.
     *
     * @api
     *
     * @return array<string>
     */
    public function getTwigSandboxRestrictedFunctions(): array
    {
        return [
            'include_only',
            'template_from_string',
            'constant',
            'enum',
            'enum_cases',
            'attribute',
            'getenv',
            'dump',
            'fragment_uri',
            'render',
            'render_*',
            'controller',
            'chart',
            'barChart',
            'pieChart',
            'lineChart',
        ];
    }

    /**
     * Specification:
     * - Returns the Twig tests that CMS block placeholder content cannot use in the Twig sandbox.
     * - A `*` matches any characters, so a name that ends with `*` restricts every test with that prefix.
     * - Restricts `constant` by default: it reads any class constant.
     *
     * @api
     *
     * @return array<string>
     */
    public function getTwigSandboxRestrictedTests(): array
    {
        return ['constant'];
    }

    /**
     * Specification:
     * - Returns the class and interface names whose public methods CMS block placeholder content can call in the Twig sandbox.
     * - Allows transfer objects by default, for example `{{ mail.customer.firstName }}` or `{{ mail.order.toArray() }}`.
     * - Methods of other objects cannot be called.
     *
     * @api
     *
     * @return array<string>
     */
    public function getTwigSandboxAllowedMethodClasses(): array
    {
        return [AbstractTransfer::class];
    }

    /**
     * Specification:
     * - Returns the method name prefixes that CMS block placeholder content cannot call, even on the classes of `getTwigSandboxAllowedMethodClasses()`.
     * - Restricts the writers of transfer objects by default, such as `setName()` or `fromArray()`, so CMS block placeholder content cannot change data.
     *
     * @api
     *
     * @return array<string>
     */
    public function getTwigSandboxRestrictedMethodPrefixes(): array
    {
        return ['set', 'add', 'unset', 'fromArray', 'offsetSet', 'offsetUnset', 'unserialize', '__'];
    }

    /**
     * Specification:
     * - Returns the template extensions that CMS block placeholder content can load with the `include()` and `source()` Twig functions in the Twig sandbox, for example `{{ include('@MyModule/mail/snippet.twig') }}`.
     * - A template name cannot start with `/` or contain `..`, a backslash or a control character.
     * - The included template is rendered in the Twig sandbox as well, so it cannot use the restricted tags, such as `extends`.
     *
     * @api
     *
     * @return array<string>
     */
    public function getTwigSandboxAllowedTemplateExtensions(): array
    {
        return ['twig', 'html'];
    }

    protected function getThemeName(): string
    {
        return '';
    }

    protected function getThemeNameDefault(): string
    {
        return static::THEME_NAME_DEFAULT;
    }
}
