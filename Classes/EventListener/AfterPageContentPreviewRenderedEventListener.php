<?php

declare(strict_types=1);

namespace Fonda\FSectionMenu\EventListener;

use TYPO3\CMS\Backend\View\Event\AfterPageContentPreviewRenderedEvent;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Localization\LanguageService;

#[AsEventListener]
class AfterPageContentPreviewRenderedEventListener
{
    public function __invoke(AfterPageContentPreviewRenderedEvent $event): void
    {
        $row = $event->getRecord()->getRawRecord()->toArray();
        $sectionHeader = $row['section_header'] ?? '';

        if (!$sectionHeader && $row['section_header_use_default'] && !empty($row['header'])) {
            $sectionHeader = $row['header'];
        } elseif (!$sectionHeader && $row['section_header_menu']) {
            $sectionHeader = $row['section_header_menu'];
        }

        if (!$sectionHeader) {
            return;
        }

        $content = sprintf(
            '<div class="pb-sm-2">
				<span class="badge badge-pill badge-info">
					<strong>%s:&nbsp; </strong>
					%s
				</span>
            </div>',
            $this->getLanguageService()->sL('f_section_menu.be:tt_content.section_header'),
            htmlspecialchars((string)$sectionHeader),
        ) . $event->getPreviewContent();
        $event->setPreviewContent($content);
    }

    private function getLanguageService(): LanguageService
    {
        return $GLOBALS['LANG'];
    }
}
