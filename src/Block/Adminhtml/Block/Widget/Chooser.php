<?php /** @noinspection PhpDeprecationInspection Magento's chooser is a grid of this kind */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsGroup\Block\Adminhtml\Block\Widget;

use Exception;
use Infrangible\BackendWidget\Helper\Grid;
use Infrangible\CmsGroup\Model\Config\Source\Group;
use Magento\Backend\Block\Template\Context;
use Magento\Backend\Block\Widget\Grid\Extended;
use Magento\Backend\Helper\Data;
use Magento\Cms\Block\Adminhtml\Block\Widget\Chooser as WidgetChooser;
use Magento\Cms\Model\BlockFactory;
use Magento\Cms\Model\ResourceModel\Block\CollectionFactory;

/**
 * Chooser of the widget "CMS Static Block" with a column for the group.
 */
class Chooser extends WidgetChooser
{
    /**
     * @param Context $context
     * @param Data $backendHelper
     * @param BlockFactory $blockFactory
     * @param CollectionFactory $collectionFactory
     * @param Grid $gridHelper
     * @param Group $sourceGroup
     * @param array $data
     *
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Context $context,
        Data $backendHelper,
        BlockFactory $blockFactory,
        CollectionFactory $collectionFactory,
        protected Grid $gridHelper,
        protected Group $sourceGroup,
        array $data = []
    ) {
        parent::__construct($context, $backendHelper, $blockFactory, $collectionFactory, $data);
    }

    /**
     * Adds the column after those of Magento.
     *
     * @return Extended
     * @throws Exception
     */
    protected function _prepareColumns(): Extended
    {
        parent::_prepareColumns();

        $this->gridHelper->addOptionsColumn($this, 'group_id', (string)__('Group'), $this->sourceGroup->toArray());

        $this->sortColumnsByOrder();

        return $this;
    }
}
