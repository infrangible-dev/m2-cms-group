<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsGroup\Plugin\Catalog\Category\Attribute\Source;

use Infrangible\CmsGroup\Model\GroupedOptions;
use Magento\Catalog\Model\Category\Attribute\Source\Page as Subject;

/**
 * Arranges the CMS blocks in the category form by group.
 */
class Page
{
    /**
     * @param GroupedOptions $groupedOptions
     */
    public function __construct(protected GroupedOptions $groupedOptions)
    {
    }

    /**
     * Replaces the list by the one with groups.
     *
     * @param Subject $subject
     *
     * @return array
     * @phpstan-return array<int, array<string, mixed>>
     *
     * @noinspection PhpUnusedParameterInspection
     */
    public function aroundGetAllOptions(Subject $subject): array
    {
        return [
            ['value' => '', 'label' => __('Please select a static block.')],
            ...$this->groupedOptions->getBlocks()
        ];
    }
}
