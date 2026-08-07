# f_section_menu

TYPO3 extension that adds section menu fields to `tt_content` and provides backend preview support.

## What it does

Adds following fields to every content element:

- **Section Header** (`section_header`) — custom label used as anchor in the section navigation
- **Use Header field** (`section_header_use_default`) — use the element's standard header instead of a custom value
- **Section Menu** (`section_header_menu`) — used text for the section menu

These fields are used to build an anchor navigation (section menu) from content elements on a page, typically rendered below the hero element.

## Provided classes

| Class | Description |
|---|---|
| `DataProcessing\SectionMenuDataProcessor` | Collects section headers from main content area into `{sectionMenu}` for use in Fluid templates |
| `EventListener\AfterPageContentPreviewRenderedEventListener` | Shows the section header as a badge in the content element backend preview |
| `EventListener\PageLayoutContentEventListener` | Renders the section menu overview in the page layout module |
| `EventListener\News\NewsDetailActionEventListener` | Provides `contentElementsWithSectionHeader` for news detail templates (requires `georgringer/news`) |

## TypoScript

Register the data processor on your page:

```typoscript
page.10.dataProcessing {
    70 = Fonda\FSectionMenu\DataProcessing\SectionMenuDataProcessor
}
```

## Credits

Made by Fonda with ♥