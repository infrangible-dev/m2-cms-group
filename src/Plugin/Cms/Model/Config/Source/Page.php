<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsGroup\Plugin\Cms\Model\Config\Source;

use Infrangible\CmsGroup\Model\GroupedOptions;
use Magento\Cms\Model\Config\Source\Page as Subject;

/**
 * Arranges the CMS pages in the configuration by group.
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
    public function aroundToOptionArray(Subject $subject): array
    {
        return $this->groupedOptions->getPages();
    }
}
