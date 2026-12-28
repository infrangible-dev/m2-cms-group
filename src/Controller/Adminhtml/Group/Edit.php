<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsGroup\Controller\Adminhtml\Group;

use Infrangible\CmsGroup\Traits\Group;

/**
 * Shows the form of a group.
 */
class Edit extends \Infrangible\BackendWidget\Controller\Backend\Object\Edit
{
    use Group;
}
