<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsGroup\Model;

use FeWeDev\Base\Variables;
use Infrangible\CmsGroup\Model\ResourceModel\Group\CollectionFactory;
use Magento\Framework\Data\Collection;

/**
 * Provides the names of the groups, and arranges selection lists by group.
 */
class Groups
{
    /**
     * @param CollectionFactory $collectionFactory
     * @param Variables $variables
     */
    public function __construct(protected CollectionFactory $collectionFactory, protected Variables $variables)
    {
    }

    /**
     * Returns the names of the groups by ID: first the built-in group "None", then the others by name.
     *
     * @return array<int, string>
     */
    public function getNames(): array
    {
        $collection = $this->collectionFactory->create();
        $collection->addOrder('system');
        $collection->addOrder('name', Collection::SORT_ORDER_ASC);

        $names = [];

        foreach ($collection->getData() as $row) {
            $name = $this->variables->stringValueOrDefault($row['name']);

            $names[$this->variables->intValue($row['group_id'])] = $row['system'] ? (string)__($name) : $name;
        }

        return $names;
    }

    /**
     * Returns the ID of the built-in group "None" for pages and blocks without a group.
     *
     * @return int|null
     */
    public function getNoneId(): ?int
    {
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter('system', '1');

        $groupId = $collection->getFirstItem()->getData('group_id');

        return $groupId ? $this->variables->intValue($groupId) : null;
    }

    /**
     * Arranges options by the groups of their entities. Entities without a group are part of the built-in group "None".
     *
     * @param array $options
     * @param array $groupIds
     *
     * @phpstan-param array<int, array{value: string, label: string}> $options
     * @phpstan-param array<int, int> $groupIds
     *
     * @return array
     * @phpstan-return array<int, array{value: array<int, array{value: string, label: string}>, label: string}>
     */
    public function arrange(array $options, array $groupIds): array
    {
        $names = $this->getNames();
        $noneId = (int)array_key_first($names);
        $groups = [];

        foreach ($options as $key => $option) {
            $groupId = $groupIds[$key] ?? $noneId;

            $groups[isset($names[$groupId]) ? $groupId : $noneId][] = $option;
        }

        $result = [];

        foreach ($names as $groupId => $name) {
            if (isset($groups[$groupId])) {
                $result[] = ['value' => $groups[$groupId], 'label' => $name];
            }
        }

        return $result;
    }
}
