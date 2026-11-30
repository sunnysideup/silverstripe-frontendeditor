<?php

namespace SunnySideUp\FrontendEditor\Model;
















use SunnySideUp\FrontendEditor\FrontEndEditorPageController;
use SilverStripe\Core\Validation\ValidationResult;
use SilverStripe\Security\Member;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\ReadonlyField;

use SilverStripe\Model\List\ArrayList;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\LiteralField;
use SunnySideUp\FrontendEditor\Model\Explanations\FrontEndEditorClassExplanation;
use SunnySideUp\FrontendEditor\FrontEndEditorPage;
use SilverStripe\ORM\DataObject;
use SunnySideUp\FrontendEditor\Model\Explanations\FrontEndEditorRightTitle;
use SilverStripe\Core\Config\Config;
use SunnySideUp\FrontendEditor\Api\FrontEndEditorSessionManager;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\ORM\DB;

use SilverStripe\Core\Extension;






class FrontEndDataExtension extends Extension
{
    public static $db = [
        "FrontEndRootCanEditObject" => "Varchar(150)"
    ];

    public static $has_one = [
        "FrontEndEditor" => Member::class
    ];

    public static $indexes = [
        "FrontEndRootCanEditObject" => true
    ];

    public function FieldsToRemoveFromFrontEndDefaults()
    {
        return [
            "FrontEndEditor",
            "FrontEndRootCanEditObject",
            "URLSegment",
            "ExtraMeta",
            "ShowInMenus",
            "ShowInSearch",
            "HasBrokenFile",
            "HasBrokenLink",
            "Sort",
            "ReportClass",
            "CanViewType",
            "CanEditType",
            "Version",
            "AlsoShowProducts",
            "BackLinkTracking",
            "LinkTracking",
            "ImageTracking",
            "ViewerGroups",
            "EditorGroups"
        ];
    }

    public function updateCMSFields(FieldList $fields)
    {
        $link = $this->getOwner()->FrontEndEditLink();
        if ($link) {
            $fields->addFieldToTab(
                'Root.FrontEnd',
                $field1 = ReadonlyField::create(
                    "EditOnTheFrontEnd",
                    "Front-End",
                    '<a target="_blank" href="'.$link.'">Open <em>'.$this->getOwner()->getTitle()."</em></a>"
                )
            );

            $field1->dontEscape = true;
        }
        //$fields->removeByName("FrontEndRootCanEditObject");
        $rootParentObject = $this->FrontEndRootParentObject();
        if ($rootParentObject && (! $rootParentObject->FrontEndIsRoot())) {
            $fields->addFieldToTab(
                'Root.FrontEnd',
                $field2 = ReadonlyField::create(
                    "ParentRootCanEdit",
                    "Root",
                    '<a target="_blank" href="'.$rootParentObject->CMSEditLink().'">Open <em>'.$rootParentObject->getTitle()."</em></a>"
                )
            );

            $field2->dontEscape = true;
        }
        $fields->removeFieldFromTab("Root.Main", "FrontEndRootCanEditObject");
    }

    public function updateSettingsFields($fields)
    {
        $fields->addFieldsToTab(
            'Root.FrontEnd',
            [
                GridField::create(
                    "ClassExplanation",
                    _t("FrontEndEditor.CLASS_EXPLANATIONS", "Class Explanations"),
                    ArrayList::create()->push($this->FrontEndEditorClassExplanation()),
                    $config = GridFieldConfig_RecordEditor::create()
                ),
                GridField::create(
                    "RightTitleEditor",
                    _t("FrontEndEditor.FIELD_EXPLANATIONS", "Field Explanations"),
                    $this->getOwner()->FrontEndRightTitleObjects(),
                    $config = GridFieldConfig_RecordEditor::create()
                ),
                LiteralField::create(
                    "FrontEndRootCanEditObjectLink",
                    "
                    <h2>".
                        _t("FrontEndDataExtension.RELATES_TO", "Relates to")."
                        <a href=\"".$this->FrontEndRootParentObject()->FrontEndEditLink().'">'.$this->FrontEndRootParentObject()->FrontEndShortTitle()."</a>
                    </h2>
                    <p>".$this->FrontEndRootParentObject()->FrontEndExtendedTitle()."</p>"
                )
            ]
        );
    }

    public function FrontEndEditorClassExplanation()
    {
        return FrontEndEditorClassExplanation::get()
            ->filter(
              ['ObjectClassName' => ($this->getOwner()->ClassName ? : $this->getOwner()::class)]
            )
            ->first();
    }

    /**
     *
     * @return string | null
     */
    public function FrontEndEditLink()
    {
        $page = FrontEndEditorPage::get()->setUseCache(true)->first();
        if ($page) {
            return $page->Link() . "edit/".$this->getOwner()->ClassName."/".$this->getOwner()->ID."/";
        }
        if ($this->getOwner()->hasMethod("CMSEditLink")) {
            return $this->getOwner()->CMSEditLink();
        }
    }

    /**
     * @return string (HTML)
     */
    public function FrontEndEditIcon($textOnly = false, $short = false)
    {
        $code = '';
        if ($short) {
            $code = '✎';
        } elseif ($this->getOwner()->hasMethod('FrontEndEditIconCode')) {
            $code = '✎'.$this->getOwner()->FrontEndEditIconCode();
        }
        $html = '<span class="frontend-edit-icon" style="background-color: '.$this->getOwner()->FrontEndEditColour().'">'.$code.'</span>';
        if ($textOnly) {
            return strip_tags($html);
        }
        return $html;
    }

    public function FrontEndRightTitleObjects()
    {
        return FrontEndEditorRightTitle::get()->filter(["ObjectClassName" => $this->getOwner()->ClassName]);
    }

    public function onBeforeWrite()
    {
        //debug::log("---".$frontEndRootParentObjectAsString);
        $this->getOwner()->FrontEndRootCanEditObject = $this->FrontEndRootParentObjectAsString();
        //to complete
        // if ($this->owner->ClassName == Config::inst()->get(FrontEndEditorPageController::class, "default_model")) {
        // }
    }

    public function canCreate($member)
    {


        if ($this->getOwner()->ClassName == Config::inst()->get(FrontEndEditorPageController::class, "default_model")) {
            return true;
        }
        return null;
    }

    public function canView($member = null)
    {
        if ($this->getOwner()->FrontEndRootCanEditObject == FrontEndEditorSessionManager::get_root_can_edit_object_string()) {
            return true;
        }
        return null;
    }

    public function canEdit($member = null)
    {
        if ($this->getOwner()->FrontEndRootCanEditObject == FrontEndEditorSessionManager::get_root_can_edit_object_string()) {
            return true;
        }
        return null;
    }

    /**
     * uses MyModel::$required_fields
     * @param ValidationResult
     */
    public function updateValidate(ValidationResult $validationResult)
    {

        $requiredFields = Config::inst()->get($this->getOwner()::class, 'required_fields');
        if ($requiredFields) {
            foreach ($requiredFields as $name) {
                $error = false;
                if ($this->getOwner()->hasMethod($name)) {
                    $object = $this->getOwner()->$name();
                    if (! $object->exists()) {
                        $error = true;
                    }
                } elseif (! $this->getOwner()->$name) {
                    $error = true;
                }
                if ($error) {
                    $label = $this->getOwner()->fieldLabel($name);
                    $errorMessage = _t(
                        'Form.FIELDISREQUIRED',
                        '{name} is required',
                        [
                            'name' => strip_tags(
                                '"' .$label . '"'
                            )
                        ]
                    );
                    $validationResult->addFieldError($errorMessage, $name);
                }
            }
        }
    }

    /**
     *
     * @return ArrayList
     */
    public function FrontEndEditorBreadCrumbs()
    {
        $array = [];
        $al = ArrayList::create();
        $array[$this->getOwner()->ClassName."-".$this->getOwner()->ID] = $this->getOwner();
        if ($this->getOwner()->hasMethod("FrontEndParentObject")) {
            $parent = $this->getOwner()->FrontEndParentObject();
            while ($parent && $parent->exists()) {
                $array[$parent->ClassName."-".$parent->ID] = $parent;
                if ($parent->FrontEndIsRoot()) {
                    $parent = null;
                    break;
                } else {
                    $parent = $parent->FrontEndParentObject();
                }
            }
        }
        $array = array_reverse($array);
        foreach ($array as $object) {
            if ($object->getTitle()) {
                $al->push($object);
            }
        }
        return $al;
    }

    public function FrontEndRemoveRelationLink($relationField, $foreignID)
    {
        return FrontEndEditorPage::get()->setUseCache(true)->first()->FrontEndRemoveRelationLink($this->getOwner(), $relationField, $foreignID);
    }

    public function FrontEndAddRelationLink($relationField)
    {
        return FrontEndEditorPage::get()->setUseCache(true)->first()->FrontEndAddRelationLink($this->getOwner(), $relationField);
    }

    private static $_front_end_root_parent_object = [];

    /**
     *
     * @return DataObject
     */
    public function FrontEndRootParentObject()
    {
        $uid = $this->getOwner()->FrontEndUID();
        if (!isset(self::$_front_end_root_parent_object[$uid])) {
            $returnObject = $this->getOwner();
            if ($this->getOwner()->hasMethod("FrontEndParentObject")) {
                $parent = $this->getOwner()->FrontEndParentObject();
                $x = 0;
                while (
                    $parent &&
                    $x < 99 &&
                    $parent->hasMethod("FrontEndParentObject")

                ) {
                    $x++;
                    if ($uid === $parent->FrontEndUID()) {
                        $parent = null;
                    } else {
                        $returnObject = $parent;
                        $parent = $parent->FrontEndParentObject();
                    }
                    //debug::log($parent->ClassName.$parent->ID."-------asdf-----");
                }
            }
            self::$_front_end_root_parent_object[$uid] = $returnObject;
        }
        return self::$_front_end_root_parent_object[$uid];
    }

    public function FrontEndIsRoot()
    {
        $parent = $this->getOwner()->FrontEndRootParentObject();
        if ($parent) {
            return $parent->FrontEndUID() === $this->getOwner()->FrontEndUID();
        }
        return true;
    }

    /**
     *
     * @return string
     */
    public function FrontEndRootParentObjectAsString() : string
    {
        $obj = $this->getOwner()->FrontEndRootParentObject();
        if ($obj && $obj->ID) {
            return FrontEndEditorSessionManager::object_to_string($obj);
        }

        return "";
    }

    /**
     * Adds a root object
     * @param FrontEndEditable $rootObject any dataobject implementing FrontEndEditable
     * @param bool             $write      write me?
     */
    public function FrontEndAddRootParentObject($rootObject, $write = false)
    {
        $this->getOwner()->FrontEndRootCanEditObject = FrontEndEditorSessionManager::object_to_string($rootObject);
        if ($write) {
            if ($this->getOwner() instanceof SiteTree) {
                $this->getOwner()->writeToStage('Stage');
                $this->getOwner()->publish('Stage', 'Live');
            } else {
                $this->getOwner()->write();
            }
        }
        return $this->getOwner();
    }

    public function FrontEndUID() : string
    {
        return FrontEndEditorSessionManager::object_to_string($this->getOwner());
    }

    public function FrontEndShortAndExtendedTitle()
    {
        return $this->getOwner()->FrontEndShortTitle()." - ".$this->getOwner()->FrontEndExtendedTitle();
    }

    /**
     * records within the same "edit group"
     * in or excluding the current record.
     * @return Datalist
     */
    public function FrontEndDefaultSiblings($rootParent = null, $includeMe = false)
    {


        $className = $this->getOwner()->ClassName;
        if ($rootParent) {
            $myObj = $rootParent;
        } else {
            $myObj = $this->getOwner();
        }
        $rootObjectAsString = $myObj->FrontEndRootParentObjectAsString();


        $list = $className::get()->filter(["FrontEndRootCanEditObject" => $rootObjectAsString]);
        if (! $includeMe) {
            $list = $list->exclude(["ID" => $this->getOwner()->ID]);
        }
        if (! $rootObjectAsString) {
            $list = $list->filter(["ID" => 0]);
        }
        return $list;
    }

    /**
     * returns a datalist of objects of a particular class
     * (e.g. Page will include HomePage)
     * that share a particular root parent.
     * @param string $className [description]
     *
     * @return DataList
     */


    public function FrontEndFindChildObjects($className)
    {


        return $className::get()->filter(['FrontEndRootCanEditObject' => $this->getOwner()->FrontEndRootCanEditObject]);
    }

    public function onRequireDefaultRecords()
    {
        if (isset($_GET['righttitles'])) {
            $fieldLabels = $this->getOwner()->FieldLabels();
            $rightTitles = Config::inst()->get($this->getOwner()->ClassName, "field_labels_right");
            if (!is_array($rightTitles)) {
                $rightTitles = [];
            }
            $rightTitles = array_merge($rightTitles, $this->getOwner()->RightTitlesForFrontEnd());
            $fieldsToRemoveFromFrontEnd = array_merge(
                (array) $this->getOwner()->FieldsToRemoveFromFrontEnd(),
                (array) $this->getOwner()->FieldsToRemoveFromFrontEndDefaults()
            );
            foreach ($fieldLabels as $fieldName => $fieldLabel) {
                if (!in_array($fieldName, $fieldsToRemoveFromFrontEnd)) {
                    DB::alteration_message("Adding right title for ".$this->getOwner()->ClassName.".".$fieldName);
                    $obj = FrontEndEditorRightTitle::add_or_find_field(
                        $this->getOwner()->ClassName,
                        $fieldName,
                        $rightTitles[$fieldName] ?? ""
                    );
                }
            }
        }
    }
}

