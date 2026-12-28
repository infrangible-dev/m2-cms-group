<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsGroup\Test\Unit\Observer;

use FeWeDev\Base\Variables;
use Infrangible\CmsGroup\Model\Groups;
use Infrangible\CmsGroup\Observer\CmsEntitySaveBefore;
use Infrangible\Core\Helper\Database;
use Magento\Cms\Model\Block;
use Magento\Framework\Event\Observer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests which group pages and blocks are saved with.
 */
class CmsEntitySaveBeforeTest extends TestCase
{
    /**
     * Only missing groups are set: the saved one if the field is missing, or else the built-in one.
     *
     * @dataProvider getBlocks
     *
     * @param string|null $id
     * @param bool $hasGroup
     * @param string|null $groupId
     * @param string|null $savedGroupId
     * @param int|null $expectedGroupId
     *
     * @return void
     */
    #[DataProvider('getBlocks')]
    public function testExecute(
        ?string $id,
        bool $hasGroup,
        ?string $groupId,
        ?string $savedGroupId,
        ?int $expectedGroupId
    ): void {
        $block = $this->createMock(Block::class);
        $block->method('getId')->willReturn($id);
        $block->method('hasData')->willReturn($hasGroup);
        $block->method('getData')->willReturn($groupId);
        $block->expects($expectedGroupId === null ? $this->never() : $this->once())
            ->method('setData')
            ->with('group_id', $expectedGroupId);

        $groups = $this->createStub(Groups::class);
        $groups->method('getNoneId')->willReturn(1);

        $databaseHelper = $this->createStub(Database::class);
        $databaseHelper->method('fetchOne')->willReturn($savedGroupId);

        (new CmsEntitySaveBefore($groups, $databaseHelper, new Variables()))
            ->execute(new Observer(['object' => $block]));
    }

    /**
     * Returns the ID, whether the field is set, its value, the saved group and the group that is expected to be set.
     *
     * @return array<string, array{string|null, bool, string|null, string|null, int|null}>
     */
    public static function getBlocks(): array
    {
        return [
            'new without group'      => [null, false, null, null, 1],
            'new with group'         => [null, true, '3', null, null],
            'existing, empty group'  => ['5', true, '', '3', 1],
            'existing, not sent'     => ['5', false, null, '3', 3],
            'existing without group' => ['5', false, null, null, 1]
        ];
    }
}
