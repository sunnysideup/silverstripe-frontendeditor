<?php

namespace SunnySideUp\FrontendEditor\Forms\Fields;



use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\CompositeField;
use SunnySideUp\FrontendEditor\Model\FrontEndDataExtension;
use SilverStripe\Forms\LiteralField;



class FrontEndExtendedHasOneField extends FrontEndExtendedHasOneOrManyField
{

    /**
     *
     * @var string
     */
    protected $hasOneClassName = "";

    /**
     * is there the ability to set the selection back to "NONE"
     * @var boolean
     */
    protected $hasEmptyStringForSelection = true;

    /**
     * @var string
     */
    protected $selectExistingFieldClassName = DropdownField::class;



    /**
     * @param string $name
     */
    public function __construct(protected $hasOneField, $title)
    {
        return parent::__construct($this->hasOneField, $title);
    }

    /**
     *
     * @param string $hasOneClassName [description]
     *
     * @return FrontEndExtendedHasOneField
     */
    public function setHasOneClassName($hasOneClassName)
    {
        $this->hasOneClassName = $hasOneClassName;

        return $this;
    }

    protected function getForeignClassName()
    {
        return $this->hasOneClassName;
    }

    protected function getCalculatedFieldName($withID = false)
    {
        $postFix = "";
        if ($withID) {
            $postFix = "ID";
        }
        return $this->hasOneField.$postFix;
    }

    /**
     * @return bool
     */
    protected function hasEmptyStringForSelection()
    {
        return $this->hasEmptyStringForSelection;
    }



    public function FieldHolder($properties = [])
    {
        if (!$this->fieldHolderIsDone) {
            $this->fieldHolderIsDone = true;
            $fields = CompositeField::create();
            $hasOneField = $this->getCalculatedFieldName();
            $hasOneFieldWithID = $this->getCalculatedFieldName(true);
            $hasOneClassName = $this->getForeignClassName();
            //if object exists:
            $hasOneObject = $this->recordBeingEdited->$hasOneField();
            $existingSelectorField = $this->existingSelectorField();
            if ($existingSelectorField) {
                $this->push($existingSelectorField);
            }
            if ($hasOneObject && $hasOneObject->exists()) {
                if ($hasOneObject->hasExtension(FrontEndDataExtension::class)) {
                    if ($hasOneObject->canEdit()) {
                        $deleteLink = "";
                        $deleteAlternatives = $this->recordBeingEdited->FrontEndDeleteAlternatives();
                        //note the difference between NULL and FALSE
                        $deleteAlternative = $deleteAlternatives[$hasOneField] ?? null;
                        //if object exists:
                        if ($deleteAlternative !== false) {
                            if ($hasOneObject->canDelete()) {
                                $deleteLink = '<a class="frontEndRemoveLink" href="'.$this->recordBeingEdited->FrontEndRemoveRelationLink($hasOneField, $hasOneObject->ID).'">✗</a>';
                            }
                        }
                        $this->push(
                            LiteralField::create(
                                $hasOneFieldWithID."_EDIT",
                                '<h5 class="frontEndEditAndRemoveLinks"  id="EDIT_AND_REMOVE_LINK_HEADING_'.$hasOneObject->ClassName."_".$hasOneObject->ID."\">
                                    ".$deleteLink."
                                    <a class=\"frontEndEditLink\" href=\"".$hasOneObject->FrontEndEditLink().'">'.$hasOneObject->FrontEndEditIcon()." ".$hasOneObject->FrontEndShortTitle()."</a>
                                    <div class=\"extendedDescriptionForRelation\">".$hasOneObject->FrontEndExtendedTitle()."</div>
                                </h5>"
                            )
                        );
                    }
                }
            } else {
                $hasOneObject = $this->getForeignSingleton();
                if ($hasOneObject->canCreate()) {
                    if ($hasOneObject->hasExtension(FrontEndDataExtension::class)) {
                        $this->push(
                            LiteralField::create(
                                $hasOneFieldWithID."_ADD",
                                '<h5 class="frontEndAddLink" id="ADD_LINK_HEADING_'.$hasOneObject->ClassName."\">
                                    <a href=\"".$this->recordBeingEdited->FrontEndAddRelationLink($hasOneField).'"><span>[+]</span> '._t("FrontEndEdtior.ADD", "add")." ".$this->Title()."</a>
                                </h5>"
                            )
                        );
                    }
                }
            }
        }
        return parent::FieldHolder($properties = []);
    }
}

