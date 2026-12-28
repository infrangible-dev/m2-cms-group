<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsGroup\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\CmsGroup\Model\Groups;
use Infrangible\CmsGroup\Model\ResourceModel\Group\Collection;
use Infrangible\CmsGroup\Model\ResourceModel\Group\CollectionFactory;
use PHPUnit\Framework\TestCase;

/**
 * Tests the arrangement of selection lists by group.
 */
class GroupsTest extends TestCase
{
    /**
     * Groups without options are left out, groups with the same name stay separate.
     *
     * @return void
     */
    public function testArrange(): void
    {
        $first = ['value' => '1', 'label' => 'First'];
        $second = ['value' => '2', 'label' => 'Second'];
        $third = ['value' => '3', 'label' => 'Third'];

        $this->assertSame(
            [
                ['value' => [$second], 'label' => 'Footer'],
                ['value' => [$first, $third], 'label' => 'Footer']
            ],
            $this->createGroups()->arrange([$first, $second, $third], [5, 4, 5])
        );
    }

    /**
     * Options without a group, or with one that no longer exists, are part of the built-in group.
     *
     * @return void
     */
    public function testArrangeWithoutGroup(): void
    {
        $first = ['value' => '1', 'label' => 'First'];
        $second = ['value' => '2', 'label' => 'Second'];

        $this->assertSame(
            [['value' => [$first, $second], 'label' => 'None']],
            $this->createGroups()->arrange([$first, $second], [0, 99])
        );
    }

    /**
     * Creates the tested object with three groups.
     *
     * @return Groups
     */
    private function createGroups(): Groups
    {
        $collection = $this->createStub(Collection::class);
        $collection->method('getData')->willReturn([
            ['group_id' => '1', 'name' => 'None', 'system' => '1'],
            ['group_id' => '4', 'name' => 'Footer', 'system' => '0'],
            ['group_id' => '5', 'name' => 'Footer', 'system' => '0'],
            ['group_id' => '6', 'name' => 'Unused', 'system' => '0']
        ]);

        $collectionFactory = $this->createStub(CollectionFactory::class);
        $collectionFactory->method('create')->willReturn($collection);

        return new Groups($collectionFactory, new Variables());
    }
}
