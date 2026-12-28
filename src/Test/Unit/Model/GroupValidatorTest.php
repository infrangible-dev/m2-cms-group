<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsGroup\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\CmsGroup\Model\Group;
use Infrangible\CmsGroup\Model\GroupValidator;
use Infrangible\CmsGroup\Model\ResourceModel\Group\Collection;
use Infrangible\CmsGroup\Model\ResourceModel\Group\CollectionFactory;
use Infrangible\Core\Helper\Cms;
use Magento\Cms\Model\ResourceModel\Block\Collection as BlockCollection;
use Magento\Cms\Model\ResourceModel\Page\Collection as PageCollection;
use Magento\Framework\Exception\LocalizedException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests the checks of groups.
 */
class GroupValidatorTest extends TestCase
{
    /**
     * Valid names are saved without spaces around them.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testValidateSave(): void
    {
        $group = $this->createMock(Group::class);
        $group->method('getData')->willReturnMap([['name', null, ' Footer ']]);
        $group->expects($this->once())->method('setData')->with('name', 'Footer');

        $this->createValidator()->validateSave($group);
    }

    /**
     * Invalid groups are rejected with a message.
     *
     * @dataProvider getInvalidGroups
     *
     * @param string $name
     * @param string|null $system
     * @param int $sameNames
     * @param string $message
     *
     * @return void
     * @throws LocalizedException
     */
    #[DataProvider('getInvalidGroups')]
    public function testValidateSaveInvalid(string $name, ?string $system, int $sameNames, string $message): void
    {
        $this->expectException(LocalizedException::class);
        $this->expectExceptionMessage($message);

        $this->createValidator($sameNames)->validateSave($this->createGroup($name, $system));
    }

    /**
     * Returns names, the system flag, the number of other groups with the name, and the messages.
     *
     * @return array<string, array{string, string|null, int, string}>
     */
    public static function getInvalidGroups(): array
    {
        return [
            'empty'     => ['  ', null, 0, 'Please enter a name.'],
            'long'      => [str_repeat('é', 256), null, 0, 'The name can have at most'],
            'duplicate' => ['Footer', '0', 1, 'A group with this name already exists.'],
            'built-in'  => ['Footer', '1', 0, 'The built-in group cannot be changed or deleted.']
        ];
    }

    /**
     * Groups that are not used can be deleted.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testValidateDelete(): void
    {
        $this->expectNotToPerformAssertions();

        $this->createValidator()->validateDelete($this->createGroup('Footer', '0'));
    }

    /**
     * Groups with blocks cannot be deleted.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testValidateDeleteUsed(): void
    {
        $this->expectException(LocalizedException::class);
        $this->expectExceptionMessage('it still contains pages or blocks');

        $this->createValidator(0, 1)->validateDelete($this->createGroup('Footer', '0'));
    }

    /**
     * The built-in group cannot be deleted.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testValidateDeleteSystem(): void
    {
        $this->expectException(LocalizedException::class);
        $this->expectExceptionMessage('The built-in group cannot be changed or deleted.');

        $this->createValidator()->validateDelete($this->createGroup('None', '1'));
    }

    /**
     * Creates a group.
     *
     * @param string $name
     * @param string|null $system
     *
     * @return Group
     */
    private function createGroup(string $name, ?string $system): Group
    {
        $group = $this->createStub(Group::class);
        $group->method('getId')->willReturn('5');
        $group->method('getData')->willReturnMap([['name', null, $name], ['system', null, $system]]);

        return $group;
    }

    /**
     * Creates the tested object.
     *
     * @param int $sameNames
     * @param int $blocks
     *
     * @return GroupValidator
     */
    private function createValidator(int $sameNames = 0, int $blocks = 0): GroupValidator
    {
        $collection = $this->createStub(Collection::class);
        $collection->method('getSize')->willReturn($sameNames);

        $collectionFactory = $this->createStub(CollectionFactory::class);
        $collectionFactory->method('create')->willReturn($collection);

        $pageCollection = $this->createStub(PageCollection::class);
        $pageCollection->method('getSize')->willReturn(0);

        $blockCollection = $this->createStub(BlockCollection::class);
        $blockCollection->method('getSize')->willReturn($blocks);

        $cmsHelper = $this->createStub(Cms::class);
        $cmsHelper->method('getCmsPageCollection')->willReturn($pageCollection);
        $cmsHelper->method('getCmsBlockCollection')->willReturn($blockCollection);

        return new GroupValidator($collectionFactory, $cmsHelper, new Variables());
    }
}
