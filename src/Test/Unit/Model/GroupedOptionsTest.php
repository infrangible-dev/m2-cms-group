<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsGroup\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\CmsGroup\Model\GroupedOptions;
use Infrangible\CmsGroup\Model\Groups;
use Magento\Cms\Model\ResourceModel\Block\CollectionFactory as BlockCollectionFactory;
use Magento\Cms\Model\ResourceModel\Page\Collection as PageCollection;
use Magento\Cms\Model\ResourceModel\Page\CollectionFactory as PageCollectionFactory;
use PHPUnit\Framework\TestCase;

/**
 * Tests the selection lists of pages and blocks.
 */
class GroupedOptionsTest extends TestCase
{
    /**
     * Further pages with the same URL key have their ID in the value, like in Magento, regardless of the order.
     *
     * @return void
     */
    public function testGetPages(): void
    {
        $collection = $this->createStub(PageCollection::class);
        $collection->method('getData')->willReturn([
            ['page_id' => '8', 'identifier' => 'about', 'title' => 'A second', 'group_id' => null],
            ['page_id' => '9', 'identifier' => 'home', 'title' => 'Home', 'group_id' => '3'],
            ['page_id' => '7', 'identifier' => 'about', 'title' => 'The first', 'group_id' => '3']
        ]);

        $pageCollectionFactory = $this->createStub(PageCollectionFactory::class);
        $pageCollectionFactory->method('create')->willReturn($collection);

        $groups = $this->createMock(Groups::class);
        $groups->expects($this->once())->method('arrange')->with(
            [
                ['value' => 'about|8', 'label' => 'A second'],
                ['value' => 'home', 'label' => 'Home'],
                ['value' => 'about', 'label' => 'The first']
            ],
            [0, 3, 3]
        )->willReturn([]);

        $groupedOptions = new GroupedOptions(
            $groups,
            $this->createStub(BlockCollectionFactory::class),
            $pageCollectionFactory,
            new Variables()
        );

        $groupedOptions->getPages();
    }
}
