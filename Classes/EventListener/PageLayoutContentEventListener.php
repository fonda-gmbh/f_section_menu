<?php

declare(strict_types=1);

namespace Fonda\FSectionMenu\EventListener;

use Doctrine\DBAL\ParameterType;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Backend\Context\PageContext;
use TYPO3\CMS\Backend\Controller\Event\ModifyPageLayoutContentEvent;
use TYPO3\CMS\Backend\Module\ModuleData;
use TYPO3\CMS\Backend\View\PageViewMode;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\DeletedRestriction;
use TYPO3\CMS\Core\Database\Query\Restriction\WorkspaceRestriction;
use TYPO3\CMS\Core\Domain\Repository\PageRepository;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\View\ViewFactoryData;
use TYPO3\CMS\Core\View\ViewFactoryInterface;

#[AsEventListener]
final readonly class PageLayoutContentEventListener
{
    public function __construct(
        private ViewFactoryInterface $viewFactory,
        private ExtensionConfiguration $extensionConfiguration,
        private Context $context,
        private PageRepository $pageRepository,
    ) {}

    public function __invoke(ModifyPageLayoutContentEvent $event): void
    {
        if (!(bool)$this->extensionConfiguration->get('f_section_menu', 'layoutPreview')) {
            return;
        }

        $pageId = $this->getPageId($event->getRequest());
        if ($pageId === 0) {
            return;
        }

        /** @var ModuleData $moduleData */
        $moduleData = $event->getRequest()->getAttribute('moduleData');
        if ((int)$moduleData->get('viewMode') !== PageViewMode::LayoutView->value) {
            return;
        }

        /** @var PageContext $pageContext */
        $pageContext = $event->getRequest()->getAttribute('pageContext');
        $sectionMenu = $this->getSectionMenuItems($pageId, $pageContext->getPrimaryLanguageId());
        if ($sectionMenu === []) {
            return;
        }

        $normalizedParams = $event->getRequest()->getAttribute('normalizedParams');
        $viewFactoryData = new ViewFactoryData(
            templatePathAndFilename: 'EXT:f_section_menu/Resources/Private/Backend/SectionMenuPreview.fluid.html',
        );
        $view = $this->viewFactory->create($viewFactoryData);
        $view->assignMultiple([
            'sectionMenu' => $sectionMenu,
            'returnUrl' => ($normalizedParams !== null ? $normalizedParams->getRequestUri() : ''),
        ]);

        $event->addHeaderContent($view->render());
    }

    /**
     * @return array<mixed>
     */
    private function getSectionMenuItems(int $pageId, int $languageId): array
    {
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable('tt_content');
        $queryBuilder->getRestrictions()
            ->removeAll()
            ->add(GeneralUtility::makeInstance(DeletedRestriction::class))
            ->add(GeneralUtility::makeInstance(WorkspaceRestriction::class, (int)$this->context->getPropertyFromAspect('workspace', 'id', 0)));
        $raw = $queryBuilder
            ->select('uid', 'pid', 't3ver_wsid', 't3ver_oid', 't3ver_state', 'header', 'section_header', 'section_header_use_default', 'section_header_menu')
            ->from('tt_content')
            ->where(
                $queryBuilder->expr()->eq('colPos', $queryBuilder->createNamedParameter(0, ParameterType::INTEGER)),
                $queryBuilder->expr()->eq('sys_language_uid', $queryBuilder->createNamedParameter($languageId, ParameterType::INTEGER)),
                $queryBuilder->expr()->eq('pid', $queryBuilder->createNamedParameter($pageId, ParameterType::INTEGER))
            )
            ->orderBy('sorting')
            ->executeQuery()
            ->fetchAllAssociative();

        $sectionMenu = [];
        foreach ($raw as $row) {
            // Overlays the workspace version; delete placeholders come back as false
            $this->pageRepository->versionOL('tt_content', $row, false, true);
            if (!is_array($row)) {
                continue;
            }
            if ($row['section_header'] !== '') {
                $sectionMenu[] = $row;
            } elseif ($row['section_header_menu'] !== '') {
                $sectionMenu[] = $row;
            } elseif ($row['section_header_use_default'] && $row['header']) {
                $sectionMenu[] = $row;
            }
        }

        return $sectionMenu;
    }

    private function getPageId(ServerRequestInterface $request): int
    {
        // @phpstan-ignore offsetAccess.nonOffsetAccessible
        return (int)($request->getParsedBody()['id'] ?? $request->getQueryParams()['id'] ?? 0);
    }
}
