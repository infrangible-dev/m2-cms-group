<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsGroup\Controller\Adminhtml\Group;

use Infrangible\BackendWidget\Model\Backend\Session;
use Infrangible\CmsGroup\Model\Group as GroupModel;
use Infrangible\CmsGroup\Model\GroupValidator;
use Infrangible\CmsGroup\Traits\Group;
use Infrangible\Core\Helper\Instances;
use Infrangible\Core\Helper\Registry;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;
use Psr\Log\LoggerInterface;

/**
 * Deletes a group that is not used.
 */
class Delete extends \Infrangible\BackendWidget\Controller\Backend\Object\Delete
{
    use Group;

    /**
     * @param Registry $registryHelper
     * @param Context $context
     * @param Instances $instanceHelper
     * @param LoggerInterface $logging
     * @param Session $session
     * @param GroupValidator $groupValidator
     */
    public function __construct(
        Registry $registryHelper,
        Context $context,
        Instances $instanceHelper,
        LoggerInterface $logging,
        Session $session,
        protected GroupValidator $groupValidator
    ) {
        parent::__construct($registryHelper, $context, $instanceHelper, $logging, $session);
    }

    /**
     * Checks the group; an exception is shown as message.
     *
     * @param AbstractModel $object
     *
     * @return void
     * @throws LocalizedException
     */
    protected function beforeDelete(AbstractModel $object): void
    {
        if ($object instanceof GroupModel) {
            $this->groupValidator->validateDelete($object);
        }
    }

    /**
     * Returns the message after deleting.
     *
     * @return string
     */
    protected function getObjectDeletedMessage(): string
    {
        return (string)__('The group has been deleted.');
    }
}
