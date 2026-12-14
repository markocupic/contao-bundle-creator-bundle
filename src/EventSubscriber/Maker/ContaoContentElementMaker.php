<?php

declare(strict_types=1);

/*
 * This file is part of Contao Bundle Creator Bundle.
 *
 * (c) Marko Cupic <m.cupic@gmx.ch>
 * @license MIT
 * For the full copyright and license information,
 * please view the LICENSE file that was distributed with this source code.
 * @link https://github.com/markocupic/contao-bundle-creator-bundle
 */

namespace Markocupic\ContaoBundleCreatorBundle\EventSubscriber\Maker;

use Contao\StringUtil;
use Markocupic\ContaoBundleCreatorBundle\BundleMaker\Str\Str;
use Markocupic\ContaoBundleCreatorBundle\Event\AddMakerEvent;
use Markocupic\ContaoBundleCreatorBundle\Event\AddTagsEvent;

final class ContaoContentElementMaker extends AbstractMaker
{
    public const PRIORITY = 910;

    public static function getSubscribedEvents(): array
    {
        return [
            AddTagsEvent::NAME => ['addTagsToStorage', self::PRIORITY],
            AddMakerEvent::NAME => ['addFilesToStorage', self::PRIORITY],
        ];
    }

    public function addTagsToStorage(AddTagsEvent $event): void
    {
        parent::addTagsToStorage($event);

        if (!$this->input->addContentElement) {
            return;
        }

        /** @var StringUtil $stringUtilAdapter */
        $stringUtilAdapter = $this->framework->getAdapter(StringUtil::class);

        /** @var Str $strAdapter */
        $strAdapter = $this->framework->getAdapter(Str::class);
        $toplevelnamespace = $strAdapter->asClassName((string) $this->input->vendorname);
        $sublevelnamespace = $strAdapter->asClassName((string) $this->input->repositoryname);
        $contentelementclassname = $strAdapter->asContaoContentElementClassName((string) $this->input->contentelementtype);

        $this->tagStorage->set('fullyquallifiedcontentelementclassname', \sprintf('%s\%s\Controller\ContentElement\%s', $toplevelnamespace, $sublevelnamespace, $contentelementclassname));

        $this->tagStorage->set('contentelementclassname', $strAdapter->asContaoContentElementClassName((string) $this->input->contentelementtype));
        $this->tagStorage->set('contentelementtype', (string) $this->input->contentelementtype);
        $this->tagStorage->set('contentelementcategory', (string) $this->input->contentelementcategory);

        $arrLabel = $stringUtilAdapter->deserialize($this->input->contentelementtrans, true);

        $this->tagStorage->set('contentelementtrans_0', $arrLabel[0]);
        $this->tagStorage->set('contentelementtrans_1', $arrLabel[1]);
    }

    /**
     * Add content element files to file storage.
     *
     * @throws \Exception
     */
    public function addFilesToStorage(AddMakerEvent $event): void
    {
        parent::addFilesToStorage($event);

        if (!$this->input->addContentElement) {
            return;
        }

        /** @var Str $strAdapter */
        $strAdapter = $this->framework->getAdapter(Str::class);

        // Get the content element template name
        $strContentElementTemplateName = $strAdapter->asContaoContentElementTemplateName((string) $this->input->contentelementtype);

        // Get the content element classname
        $strContentElementClassname = $strAdapter->asContaoContentElementClassName((string) $this->input->contentelementtype);

        // Add content element class to src/Controller/ContentElement
        $source = \sprintf(
            '%s/src/Controller/ContentElement/ContentElementController.php.ttpl',
            $this->skeletonPath,
        );

        $target = \sprintf(
            '%s/vendor/%s/%s/src/Controller/ContentElement/%s.php',
            $this->projectDir,
            $this->input->vendorname,
            $this->input->repositoryname,
            $strContentElementClassname,
        );

        if (!$this->fileStorage->has($target)) {
            $this->fileStorage->addFile($source, $target);
        }

        // Add the content element template
        $source = \sprintf(
            '%s/contao/templates/twig/content_element/sample_element.html.twig.ttpl',
            $this->skeletonPath,
        );

        $target = \sprintf(
            '%s/vendor/%s/%s/contao/templates/twig/content_element/%s.html.twig',
            $this->projectDir,
            $this->input->vendorname,
            $this->input->repositoryname,
            $strContentElementTemplateName,
        );

        if (!$this->fileStorage->has($target)) {
            $this->fileStorage->addFile($source, $target);
        }

        // Add the .twig-root file to the content element template directory
        $source = \sprintf(
            '%s/contao/templates/twig/.twig-root',
            $this->skeletonPath,
        );

        $target = \sprintf(
            '%s/vendor/%s/%s/contao/templates/twig/.twig-root',
            $this->projectDir,
            $this->input->vendorname,
            $this->input->repositoryname,
        );

        if (!$this->fileStorage->has($target)) {
            $this->fileStorage->addFile($source, $target);
        }

        // Add contao/dca/tl_content.php
        $source = \sprintf(
            '%s/contao/dca/tl_content.php.ttpl',
            $this->skeletonPath,
        );

        $target = \sprintf(
            '%s/vendor/%s/%s/contao/dca/tl_content.php',
            $this->projectDir,
            $this->input->vendorname,
            $this->input->repositoryname,
        );

        if (!$this->fileStorage->has($target)) {
            $this->fileStorage->addFile($source, $target);
        }

        // Add contao/languages/en/modules.php to file storage
        $target = \sprintf(
            '%s/vendor/%s/%s/contao/languages/en/default.php',
            $this->projectDir,
            $this->input->vendorname,
            $this->input->repositoryname,
        );

        $source = \sprintf(
            '%s/contao/languages/en/default.php.ttpl',
            $this->skeletonPath,
        );

        if (!$this->fileStorage->has($target)) {
            $this->fileStorage->addFile($source, $target);
        }
    }
}
