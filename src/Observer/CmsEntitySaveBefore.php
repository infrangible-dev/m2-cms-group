<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsGroup\Observer;

use FeWeDev\Base\Variables;
use Infrangible\CmsGroup\Model\Groups;
use Infrangible\Core\Helper\Database;
use Magento\Cms\Model\Block;
use Magento\Cms\Model\Page;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * Assigns pages and blocks without a group to the built-in group "None".
 */
class CmsEntitySaveBefore implements ObserverInterface
{
    /**
     * @param Groups $groups
     * @param Database $databaseHelper
     * @param Variables $variables
     */
    public function __construct(
        protected Groups $groups,
        protected Database $databaseHelper,
        protected Variables $variables
    ) {
    }

    /**
     * Sets the group of a new page or block, or of one that was saved with an empty group.
     *
     * An existing one keeps its group if other code saves it without this field; Magento would clear it.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $object = $observer->getData('object');

        if ((! $object instanceof Block && ! $object instanceof Page) ||
            $object->getData('group_id')) {
            return;
        }

        $groupId = $object->getId() && ! $object->hasData('group_id') ? $this->getSavedGroupId($object) : null;

        $object->setData('group_id', $groupId ?? $this->groups->getNoneId());
    }

    /**
     * Returns the group of an existing page or block in the database.
     *
     * @param Block|Page $object
     *
     * @return int|null
     */
    private function getSavedGroupId(Block|Page $object): ?int
    {
        [$tableName, $idFieldName] = $object instanceof Block ? ['cms_block', 'block_id'] : ['cms_page', 'page_id'];

        $select = $this->databaseHelper->select($this->databaseHelper->getTableName($tableName), ['group_id']);
        $select->where($idFieldName . ' = ?', $object->getId());

        $groupId = $this->databaseHelper->fetchOne($select);

        return $groupId ? $this->variables->intValue($groupId) : null;
    }
}
