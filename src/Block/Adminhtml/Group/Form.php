<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsGroup\Block\Adminhtml\Group;

use Magento\Framework\Data\Form as DataForm;

/**
 * Form of a group.
 */
class Form extends \Infrangible\BackendWidget\Block\Form
{
    /**
     * Adds the fields.
     *
     * @param DataForm $form
     *
     * @return void
     */
    protected function prepareFields(DataForm $form): void
    {
        $fieldSet = $form->addFieldset('General', ['legend' => __('General')]);

        $this->addTextField($fieldSet, 'name', (string)__('Name'), true);
    }
}
