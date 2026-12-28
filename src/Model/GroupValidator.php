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
use Infrangible\Core\Helper\Cms;
use Magento\Framework\Exception\LocalizedException;

/**
 * Checks groups before they are saved or deleted in the admin.
 */
class GroupValidator
{
    /** Length of the column in the database. */
    private const MAX_NAME_LENGTH = 255;

    /**
     * @param CollectionFactory $collectionFactory
     * @param Cms $cmsHelper
     * @param Variables $variables
     */
    public function __construct(
        protected CollectionFactory $collectionFactory,
        protected Cms $cmsHelper,
        protected Variables $variables
    ) {
    }

    /**
     * Checks a group before saving, and removes spaces around its name.
     *
     * @param Group $group
     *
     * @return void
     * @throws LocalizedException
     */
    public function validateSave(Group $group): void
    {
        $this->validateNotSystem($group);

        $name = trim($this->variables->stringValueOrDefault($group->getData('name')));

        if ($name === '') {
            throw new LocalizedException(__('Please enter a name.'));
        }

        if (mb_strlen($name) > self::MAX_NAME_LENGTH) {
            throw new LocalizedException(__('The name can have at most %1 characters.', self::MAX_NAME_LENGTH));
        }

        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter('name', $name);

        if ($group->getId()) {
            $collection->addFieldToFilter('group_id', ['neq' => $group->getId()]);
        }

        if ($collection->getSize() > 0) {
            throw new LocalizedException(__('A group with this name already exists.'));
        }

        $group->setData('name', $name);
    }

    /**
     * Checks a group before deleting.
     *
     * @param Group $group
     *
     * @return void
     * @throws LocalizedException
     */
    public function validateDelete(Group $group): void
    {
        $this->validateNotSystem($group);

        foreach ([$this->cmsHelper->getCmsPageCollection(), $this->cmsHelper->getCmsBlockCollection()] as $collection) {
            $collection->addFieldToFilter('group_id', $this->variables->intValue($group->getId()));

            if ($collection->getSize() > 0) {
                throw new LocalizedException(
                    __('The group cannot be deleted because it still contains pages or blocks.')
                );
            }
        }
    }

    /**
     * The built-in group cannot be changed: pages and blocks without a group belong to it.
     *
     * @param Group $group
     *
     * @return void
     * @throws LocalizedException
     */
    private function validateNotSystem(Group $group): void
    {
        if ($group->getOrigData('system') || $group->getData('system')) {
            throw new LocalizedException(__('The built-in group cannot be changed or deleted.'));
        }
    }
}
