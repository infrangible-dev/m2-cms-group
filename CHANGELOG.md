# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-backend-widget` 4.0, `infrangible/m2-core` 5.0 and `infrangible/m2-foundation` 3.0.
- The name of a group must not be empty or used by another group. Existing groups are not changed, but need a valid name
  when they are saved again.
- The plugins and source models use the new classes `Groups` and `GroupedOptions`; their constructors have changed.

### Fixed

- A single page or block without a group, for example from an import, caused errors on the category page and in the
  configuration in developer mode. Such pages and blocks are now part of the group "None".
- If several pages have the same URL key, only one of them could be selected in the configuration. Now the values are
  the same as in Magento.
- The built-in group "None" could be renamed by its URL, or deleted if it was empty. After that, pages and blocks
  that were created by other code had no group.
- Pages and blocks lost their group if other code saved them without this field.
- The block lists in the configuration of other Infrangible modules were not arranged by group with current versions of
  `infrangible/m2-core`.
- Groups with the same name were shown as one group in the selection lists.
- In shops with a table prefix, the installation used the names of the tables without the prefix.
- `composer.json` did not require `fewedev/base`, `infrangible/m2-core`, `infrangible/m2-foundation` and the used
  Magento modules.

### Changed

- The group "None" is the first one in the selection lists, and pages and blocks are sorted by title.
- The tables are declared in `db_schema.xml`. The groups and their assignments are kept.

### Added

- Translations into 24 languages and regions.
- Unit tests.
