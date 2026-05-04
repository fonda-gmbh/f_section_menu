<?php

declare(strict_types=1);

namespace Fonda\FSectionMenu\EventListener\News;

use GeorgRinger\News\Domain\Model\News;
use GeorgRinger\News\Event\NewsDetailActionEvent;
use TYPO3\CMS\Backend\Utility\BackendUtility;
use TYPO3\CMS\Core\Attribute\AsEventListener;

#[AsEventListener]
final class NewsDetailActionEventListener
{
    public function __invoke(NewsDetailActionEvent $event): void
    {
        $assigned = $event->getAssignedValues();
        /** @var News|null $news */
        $news = $assigned['newsItem'];
        if ($news !== null && $news->getContentElements() !== null) {
            $contentElementsWithSectionHeader = [];
            foreach ($news->getContentElements() as $ce) {
                $raw = BackendUtility::getRecord('tt_content', (int)$ce->getUid(), 'uid,header,section_header,section_header_use_default');
                if ($raw['section_header'] ?? false) {
                    $contentElementsWithSectionHeader[$raw['uid']] = $raw['section_header'];
                } elseif (($raw['section_header_use_default'] ?? false) && ($raw['header'] ?? false)) {
                    $contentElementsWithSectionHeader[$raw['uid']] = $raw['header'];
                }
            }
            $assigned['contentElementsWithSectionHeader'] = $contentElementsWithSectionHeader;
        }
        $event->setAssignedValues($assigned);
    }
}
