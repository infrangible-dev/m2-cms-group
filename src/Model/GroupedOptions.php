<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsGroup\Model;

use FeWeDev\Base\Variables;
use Magento\Cms\Model\ResourceModel\AbstractCollection;
use Magento\Cms\Model\ResourceModel\Block\CollectionFactory as BlockCollectionFactory;
use Magento\Cms\Model\ResourceModel\Page\CollectionFactory as PageCollectionFactory;
use Magento\Framework\Data\Collection;

/**
 * Selection lists of the CMS pages and blocks, arranged by group.
 */
class GroupedOptions
{
    /**
     * @param Groups $groups
     * @param BlockCollectionFactory $blockCollectionFactory
     * @param PageCollectionFactory $pageCollectionFactory
     * @param Variables $variables
     */
    public function __construct(
        protected Groups $groups,
        protected BlockCollectionFactory $blockCollectionFactory,
        protected PageCollectionFactory $pageCollectionFactory,
        protected Variables $variables
    ) {
    }

    /**
     * Returns the blocks with their IDs as values.
     *
     * @return array
     * @phpstan-return array<int, array{value: array<int, array{value: string, label: string}>, label: string}>
     */
    public function getBlocks(): array
    {
        $options = [];
        $groupIds = [];

        foreach ($this->getRows($this->blockCollectionFactory->create()) as $row) {
            $options[] = ['value' => $row['block_id'], 'label' => $row['title']];
            $groupIds[] = $this->variables->intValue($row['group_id']);
        }

        return $this->groups->arrange($options, $groupIds);
    }

    /**
     * Returns the pages with their URL keys as values, like Magento.
     *
     * Pages of different store views can have the same URL key; Magento appends the ID to the further ones.
     *
     * @return array
     * @phpstan-return array<int, array{value: array<int, array{value: string, label: string}>, label: string}>
     */
    public function getPages(): array
    {
        $rows = $this->getRows($this->pageCollectionFactory->create());
        $firstIds = [];

        foreach ($rows as $row) {
            $firstIds[$row['identifier']] = min(
                $firstIds[$row['identifier']] ?? PHP_INT_MAX,
                $this->variables->intValue($row['page_id'])
            );
        }

        $options = [];
        $groupIds = [];

        foreach ($rows as $row) {
            $isFirst = $firstIds[$row['identifier']] === $this->variables->intValue($row['page_id']);

            $options[] = [
                'value' => $isFirst ? $row['identifier'] : $row['identifier'] . '|' . $row['page_id'],
                'label' => $row['title']
            ];
            $groupIds[] = $this->variables->intValue($row['group_id']);
        }

        return $this->groups->arrange($options, $groupIds);
    }

    /**
     * Returns the entities sorted by title, with all values as text.
     *
     * @param AbstractCollection $collection
     *
     * @return array<int, array<string, string>>
     */
    private function getRows(AbstractCollection $collection): array
    {
        $collection->addOrder('title', Collection::SORT_ORDER_ASC);

        return array_map(
            fn(array $row): array => array_map(
                fn(mixed $value): string => $this->variables->stringValueOrDefault($value),
                $row
            ),
            array_values($collection->getData())
        );
    }
}
