<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsGroup\Block\Adminhtml\Group;

use Exception;
use Magento\Framework\Data\Collection\AbstractDb;

/**
 * Grid of the groups.
 */
class Grid extends \Infrangible\BackendWidget\Block\Grid
{
    /**
     * Hides the built-in group.
     *
     * @param AbstractDb $collection
     *
     * @return void
     */
    protected function prepareCollection(AbstractDb $collection): void
    {
        $collection->addFieldToFilter('system', ['eq' => 0]);
    }

    /**
     * Adds the columns.
     *
     * @return void
     * @throws Exception
     */
    protected function prepareFields(): void
    {
        $this->addNumberColumn('group_id', (string)__('ID'));
        $this->addTextColumn('name', (string)__('Name'));
    }

    /**
     * Returns the columns that are hidden by default: none.
     *
     * @return string[]
     */
    protected function getHiddenFieldNames(): array
    {
        return [];
    }
}
