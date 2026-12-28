<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsGroup\Setup\Patch\Data;

use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Adds the built-in group "None", and assigns all pages and blocks without a group to it.
 *
 * Installations of version 1 already have the group.
 */
class NoneGroup implements DataPatchInterface
{
    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     */
    public function __construct(protected ModuleDataSetupInterface $moduleDataSetup)
    {
    }

    /**
     * Adds the group if it does not exist yet.
     *
     * @return $this
     */
    public function apply(): static
    {
        $connection = $this->moduleDataSetup->getConnection();
        $groupTableName = $this->moduleDataSetup->getTable('cms_group');

        $select = $connection->select()->from($groupTableName, ['group_id'])->where('system = 1')->limit(1);

        $groupId = $connection->fetchOne($select);

        if (! $groupId) {
            $now = gmdate('Y-m-d H:i:s');

            $connection->insert(
                $groupTableName,
                ['name' => 'None', 'system' => 1, 'created_at' => $now, 'updated_at' => $now]
            );

            $groupId = $connection->fetchOne($select);
        }

        foreach (['cms_block', 'cms_page'] as $tableName) {
            $connection->update(
                $this->moduleDataSetup->getTable($tableName),
                ['group_id' => $groupId],
                'group_id IS NULL'
            );
        }

        return $this;
    }

    /**
     * Returns the patches that have to run first: none.
     *
     * @return string[]
     */
    public static function getDependencies(): array
    {
        return [];
    }

    /**
     * Returns other names of the patch: none.
     *
     * @return string[]
     */
    public function getAliases(): array
    {
        return [];
    }
}
