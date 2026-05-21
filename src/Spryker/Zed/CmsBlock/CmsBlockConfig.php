<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CmsBlock;

use Spryker\Shared\CmsBlock\CmsBlockConstants;
use Spryker\Shared\Kernel\KernelConstants;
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

    protected function getThemeName(): string
    {
        return '';
    }

    protected function getThemeNameDefault(): string
    {
        return static::THEME_NAME_DEFAULT;
    }
}
