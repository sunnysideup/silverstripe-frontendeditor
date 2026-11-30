<?php

namespace SunnySideUp\FrontendEditor;

use Page;



class FrontEndEditorPage extends Page
{
    private static $table_name = 'FrontEndEditorPage';

    private static $cms_icon = "frontendeditor/client/images/treeicons/FrontEndEditorPage";

    private static $class_description = "";

    public function canCreate($member = null, $context = [])
    {
        return !FrontEndEditorPage::get()->count();
    }


    /**
     * @param DataObject $recordBeingEdited
     * @param string $relationName
     * @param int $foreignID
     *
     * @return string
     *
     */
    public function FrontEndRemoveRelationLink($recordBeingEdited, $relationName, $foreignID)
    {
        return $this->Link(
            "frontendremoverelation/".
            $recordBeingEdited->ClassName."/".
            $recordBeingEdited->ID."/".
            "?goingto=".$relationName.",".$foreignID
        );
    }

    /**
     * @param DataObject $recordBeingEdited
     * @param string $relationName
     *
     * @return string
     */
    public function FrontEndAddRelationLink($recordBeingEdited, $relationName)
    {
        return $this->Link(
            "frontendaddrelation/".
            $recordBeingEdited->ClassName."/".
            $recordBeingEdited->ID."/".
            "?goingto=".$relationName
        );
    }

    /**
     * @param DataObject $recordBeingEdited
     *
     * @return string
     */
    public function FrontEndEditLink($recordBeingEdited)
    {
        if ($recordBeingEdited->ID) {
            return $this->FrontEndEditLinkFast(
                $recordBeingEdited->ClassName,
                $recordBeingEdited->ID
            );
        }
    }

    /**
     * Link to edit item.
     * @param string $className
     * @param int $id
     *
     * @return string
     */


    public function FrontEndEditLinkFast($className, $id)
    {
        return $this->Link(
            'edit/'.


            $className.'/'.
            $id
        );
    }
}

