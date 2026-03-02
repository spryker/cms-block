<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CmsBlock\Business\Model;

use Generated\Shared\Transfer\CmsBlockTemplateTransfer;
use Orm\Zed\CmsBlock\Persistence\SpyCmsBlockTemplate;
use Spryker\Zed\CmsBlock\Business\Exception\CmsBlockTemplateNotFoundException;
use Spryker\Zed\CmsBlock\Business\Exception\CmsBlockTemplatePathExistsException;
use Spryker\Zed\CmsBlock\CmsBlockConfig;
use Spryker\Zed\CmsBlock\Persistence\CmsBlockQueryContainerInterface;
use Symfony\Component\Finder\Finder;

class CmsBlockTemplateManager implements CmsBlockTemplateManagerInterface
{
    /**
     * @var string
     */
    public const TEMPLATE_FILE_SUFFIX = '.twig';

    /**
     * @var \Spryker\Zed\CmsBlock\Persistence\CmsBlockQueryContainerInterface
     */
    protected $cmsBlockQueryContainer;

    /**
     * @var \Spryker\Zed\CmsBlock\Business\Model\CmsBlockTemplateMapperInterface
     */
    protected $cmsBlockTemplateMapper;

    /**
     * @var \Spryker\Zed\CmsBlock\CmsBlockConfig
     */
    protected $config;

    /**
     * @var \Symfony\Component\Finder\Finder
     */
    protected $finder;

    public function __construct(
        CmsBlockQueryContainerInterface $cmsBlockQueryContainer,
        CmsBlockTemplateMapperInterface $cmsBlockTemplateMapper,
        CmsBlockConfig $cmsBlockConfig,
        Finder $finder
    ) {
        $this->cmsBlockQueryContainer = $cmsBlockQueryContainer;
        $this->cmsBlockTemplateMapper = $cmsBlockTemplateMapper;
        $this->config = $cmsBlockConfig;
        $this->finder = $finder;
    }

    public function createTemplate(string $name, string $path): CmsBlockTemplateTransfer
    {
        $this->checkTemplatePathDoesNotExist($path);

        $template = new SpyCmsBlockTemplate();
        $template
            ->setTemplateName($name)
            ->setTemplatePath($path)
            ->save();

        return $this->cmsBlockTemplateMapper->mapTemplateEntityToTransfer($template);
    }

    public function syncTemplate(string $templatePath): void
    {
        $templateFolders = $this->config->getTemplateRealPaths($templatePath);

        foreach ($templateFolders as $folder) {
            if (!file_exists($folder)) {
                continue;
            }

            $templatePaths = $this->createTemplateForTwigTemplates($templatePath, $folder);
            $this->createTemplates($templatePaths);
        }
    }

    /**
     * @param string $path
     *
     * @throws \Spryker\Zed\CmsBlock\Business\Exception\CmsBlockTemplateNotFoundException
     *
     * @return void
     */
    public function checkTemplateFileExists(string $path): void
    {
        if (!$this->isTemplateFileExists($path)) {
            throw new CmsBlockTemplateNotFoundException(
                sprintf('Template file not found in "%s"', $path),
            );
        }
    }

    public function hasTemplateFileById(int $idCmsBlockTemplate): bool
    {
        $templateEntity = $this->getTemplateById($idCmsBlockTemplate);

        return $this->isTemplateFileExists($templateEntity->getTemplatePath());
    }

    public function getTemplateById(int $idCmsBlockTemplate): ?SpyCmsBlockTemplate
    {
        return $this->cmsBlockQueryContainer
            ->queryTemplateById($idCmsBlockTemplate)
            ->findOne();
    }

    public function findTemplateByPath(string $path): ?CmsBlockTemplateTransfer
    {
        $spyCmsBlockTemplate = $this->cmsBlockQueryContainer
            ->queryTemplateByPath($path)
            ->findOne();

        if ($spyCmsBlockTemplate) {
            return $this->cmsBlockTemplateMapper->mapTemplateEntityToTransfer($spyCmsBlockTemplate);
        }

        return null;
    }

    /**
     * @param string $path
     *
     * @throws \Spryker\Zed\CmsBlock\Business\Exception\CmsBlockTemplatePathExistsException
     *
     * @return void
     */
    protected function checkTemplatePathDoesNotExist(string $path): void
    {
        if ($this->hasTemplatePath($path)) {
            throw new CmsBlockTemplatePathExistsException(
                sprintf(
                    'Tried to create a template with path %s, but it already exists',
                    $path,
                ),
            );
        }
    }

    protected function hasTemplatePath(string $path): bool
    {
        return $this->cmsBlockQueryContainer
            ->queryTemplateByPath($path)
            ->exists();
    }

    protected function isTemplateFileExists(string $realPath): bool
    {
        $realPaths = $this->config->getTemplateRealPaths($realPath);

        foreach ($realPaths as $realPath) {
            if (file_exists($realPath)) {
                return true;
            }
        }

        return false;
    }

    protected function createTemplateForTwigTemplates(string $cmsTemplateFolderPath, string $folder): array
    {
        $templatePaths = [];
        $this->finder->in($folder)
            ->name('*' . static::TEMPLATE_FILE_SUFFIX)
            ->depth('0');

        foreach ($this->finder->files() as $file) {
            $fullFileName = $file->getRelativePathname();
            $exists = $this->cmsBlockQueryContainer->queryTemplateByPath($cmsTemplateFolderPath . $fullFileName)
                ->exists();

            if (!$exists) {
                $fileName = basename($folder . $fullFileName, static::TEMPLATE_FILE_SUFFIX);
                $absoluteFileName = $cmsTemplateFolderPath . $fullFileName;

                $templatePaths[$absoluteFileName] = $fileName;
            }
        }

        return $templatePaths;
    }

    protected function createTemplates(array $paths): void
    {
        foreach ($paths as $path => $filename) {
            $this->createTemplate($filename, $path);
        }
    }
}
