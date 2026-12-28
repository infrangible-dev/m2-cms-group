<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsGroup\Model\ResourceModel;

use Magento\Framework\Model\AbstractModel;
use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

/**
 * Resource model of the groups.
 */
class Group extends AbstractDb
{
    /**
     * Sets the table and its primary key.
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init('cms_group', 'group_id');
    }

    /**
     * Sets the dates.
     *
     * @param AbstractModel $object
     *
     * @return AbstractDb
     */
    protected function _beforeSave(AbstractModel $object): AbstractDb
    {
        parent::_beforeSave($object);

        $now = gmdate('Y-m-d H:i:s');

        if ($object->isObjectNew()) {
            $object->setData('created_at', $now);
        }

        $object->setData('updated_at', $now);

        return $this;
    }
}
