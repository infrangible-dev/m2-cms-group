<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsGroup\Model\ResourceModel\Group;

use Infrangible\CmsGroup\Model\Group;
use Infrangible\CmsGroup\Model\ResourceModel\Group as GroupResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

/**
 * Collection of the groups.
 */
class Collection extends AbstractCollection
{
    /**
     * Sets the model and its resource model.
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init(Group::class, GroupResource::class);
    }
}
