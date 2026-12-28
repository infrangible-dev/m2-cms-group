<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsGroup\Model\Entity\Attribute\Source;

use Infrangible\CmsGroup\Model\GroupedOptions;
use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;

/**
 * Source model for attributes with a CMS block; the blocks are arranged by group.
 */
class CmsBlock extends AbstractSource
{
    /**
     * @param GroupedOptions $groupedOptions
     */
    public function __construct(protected GroupedOptions $groupedOptions)
    {
    }

    /**
     * Returns the blocks after an empty entry.
     *
     * @return array
     * @phpstan-return array<int, array<string, mixed>>
     */
    public function getAllOptions(): array
    {
        if (! $this->_options) {
            $this->_options = [
                ['value' => '', 'label' => __('Please select a static block.')],
                ...$this->groupedOptions->getBlocks()
            ];
        }

        return $this->_options;
    }
}
