<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsGroup\Plugin\Core\Model\Config\Source;

use Infrangible\CmsGroup\Model\GroupedOptions;
use Infrangible\Core\Model\Config\Source\CmsBlock as Subject;

/**
 * Arranges the CMS blocks in the settings and forms of the Infrangible modules by group.
 */
class CmsBlock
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
    public function aroundToOptionArray(Subject $subject): array
    {
        return [
            ['value' => '', 'label' => __('--Please Select--')],
            ...$this->groupedOptions->getBlocks()
        ];
    }
}
