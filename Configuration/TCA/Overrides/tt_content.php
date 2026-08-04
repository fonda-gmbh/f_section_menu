<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

$newColumns = [
    'section_header' => [
        'label' => 'f_section_menu.be:tt_content.section_header',
        'description' => 'f_section_menu.be:tt_content.section_header.description',
        'config' => [
            'type' => 'input',
            'size' => '15',
        ],
    ],
    'section_header_menu' => [
        'label' => 'f_section_menu.be:tt_content.section_header_menu',
        'config' => [
            'type' => 'input',
            'size' => '15',
        ],
    ],
    'section_header_use_default' => [
        'label' => 'f_section_menu.be:tt_content.section_header_use_default',
        'description' => 'f_section_menu.be:tt_content.section_header_use_default.description',
        'config' => [
            'type' => 'check',
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $newColumns);
ExtensionManagementUtility::addToAllTCAtypes(
    'tt_content',
    '--palette--;;paletteThemeSectionHeader,',
    '',
    'after:header'
);

$GLOBALS['TCA']['tt_content']['palettes']['paletteThemeSectionHeader'] = [
    'label' => 'f_section_menu.be:tt_content.section_header.palette',
    'showitem' => 'section_header_use_default,section_header,section_header_menu',
];
