<?php

declare(strict_types=1);

namespace Fonda\FSectionMenu\DataProcessing;

use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;
use TYPO3\CMS\Core\Domain\Record;
use TYPO3\CMS\Core\Page\ContentAreaCollection;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;

#[Autoconfigure(public: true)]
class SectionMenuDataProcessor implements DataProcessorInterface
{
    /**
     * @param array<mixed> $contentObjectConfiguration
     * @param array<mixed> $processorConfiguration
     * @param array<mixed> $processedData
     * @return array<mixed>
     */
    public function process(ContentObjectRenderer $cObj, array $contentObjectConfiguration, array $processorConfiguration, array $processedData): array
    {
        /** @var ContentAreaCollection $contentAreas */
        $contentAreas = $processedData['content'];
        if (!$contentAreas->has('main')) {
            return $processedData;
        }

        $sectionMenu = [];
        foreach ($contentAreas->get('main') as $record) {
            /** @var Record $record */
            if ($record->has('section_header') && !empty($record->get('section_header'))) {
                $sectionMenu[$record->get('uid')] = $record->get('section_header');
            } elseif ($record->has('section_header_menu') && !empty($record->get('section_header_menu'))) {
                $sectionMenu[$record->get('uid')] = $record->get('section_header_menu');
            } elseif ($record->has('section_header_use_default')
                && $record->get('section_header_use_default')
                && $record->has('header')
                && !empty($record->get('header'))
            ) {
                $sectionMenu[$record->get('uid')] = $record->get('header');
            }
        }

        $processedData['sectionMenu'] = $sectionMenu;
        return $processedData;
    }
}
