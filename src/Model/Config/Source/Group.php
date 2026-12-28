<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsGroup\Model\Config\Source;

use Infrangible\CmsGroup\Model\Groups;
use Magento\Framework\Data\OptionSourceInterface;

/**
 * Options of the groups.
 */
class Group implements OptionSourceInterface
{
    /**
     * @param Groups $groups
     */
    public function __construct(protected Groups $groups)
    {
    }

    /**
     * Returns the options as value => label.
     *
     * @return array<int, string>
     */
    public function toArray(): array
    {
        return $this->groups->getNames();
    }

    /**
     * Returns the options for a select field.
     *
     * @return array
     * @phpstan-return array<int, array{value: string, label: string}>
     */
    public function toOptionArray(): array
    {
        $options = [];

        foreach ($this->groups->getNames() as $groupId => $name) {
            $options[] = ['value' => (string)$groupId, 'label' => $name];
        }

        return $options;
    }
}
