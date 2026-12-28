# Infrangible CMS Group

Arranges CMS pages and blocks in groups, so that they are easier to find in the admin.

## Features

- Groups such as "Landing pages" or "Footer", which are managed under Content > Elements > Groups.
- A field "Group" in the forms of pages and blocks.
- A column "Group" with a filter in the grids of pages and blocks, in the block selection of Page Builder and in the
  chooser of the widget "CMS Static Block".
- Selection lists arranged by group: the CMS block of categories, the pages and blocks in the configuration, and the
  block lists of other Infrangible modules.
- A built-in group "None" for all pages and blocks without a group. It cannot be changed or deleted.

## Configuration

1. Open Content > Elements > Groups and add the groups. Each name can only be used once.
2. Select the group in the forms of the pages and blocks.

A group can only be deleted if it no longer contains pages or blocks. Access is controlled by the permission Content >
Elements > Groups in the user roles.

There are no settings.

## For developers

The source model `Infrangible\CmsGroup\Model\Entity\Attribute\Source\CmsBlock` provides the blocks arranged by group for
own attributes.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-cms-group
bin/magento module:enable Infrangible_CmsGroup
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible CMS Group is licensed under the MIT License - see the LICENSE file for details.
