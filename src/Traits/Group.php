<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsGroup\Traits;

/**
 * Settings of the grid and the form of groups for their controllers.
 */
trait Group
{
    /**
     * Returns the ACL resource. Magento's name keeps the permissions of existing user roles.
     *
     * @return string
     */
    protected function getAclResourceName(): string
    {
        return 'Magento_Cms::group';
    }

    /**
     * Returns the key of the ACL resource.
     *
     * @return string
     */
    protected function getResourceKey(): string
    {
        return 'group';
    }

    /**
     * Returns the key of the module.
     *
     * @return string
     */
    protected function getModuleKey(): string
    {
        return 'Infrangible_CmsGroup';
    }

    /**
     * Returns the active menu entry.
     *
     * @return string
     */
    protected function getActiveMenu(): string
    {
        return 'Magento_Backend::content_elements';
    }

    /**
     * Returns the key of the menu entry.
     *
     * @return string
     */
    protected function getMenuKey(): string
    {
        return 'group';
    }

    /**
     * Returns the title of the pages.
     *
     * @return string
     */
    protected function getTitle(): string
    {
        return (string)__('Groups');
    }

    /**
     * Returns the name of the model.
     *
     * @return string
     */
    protected function getObjectName(): string
    {
        return 'Group';
    }

    /**
     * Returns the field with the ID.
     *
     * @return string
     */
    protected function getObjectField(): string
    {
        return 'group_id';
    }

    /**
     * Groups can be added.
     *
     * @return bool
     */
    protected function allowAdd(): bool
    {
        return true;
    }

    /**
     * Groups can be edited.
     *
     * @return bool
     */
    protected function allowEdit(): bool
    {
        return true;
    }

    /**
     * There is no page that only shows a group.
     *
     * @return bool
     */
    protected function allowView(): bool
    {
        return false;
    }

    /**
     * Groups can be deleted.
     *
     * @return bool
     */
    protected function allowDelete(): bool
    {
        return true;
    }

    /**
     * Returns the message for unknown IDs.
     *
     * @return string
     */
    protected function getObjectNotFoundMessage(): string
    {
        return (string)__('Unable to find the group with id: %s!');
    }
}
