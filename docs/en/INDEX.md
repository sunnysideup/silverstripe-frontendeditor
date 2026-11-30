# How to use

   The aim of this libuary is allow you to easily add a edit page for data in the database.

## Create a dataObject

    This needs to implement FrontEndEditable.

    This is an interface that contains all the methods that you will need to fill out in
    order to create forms for the dataTable

## Adjust config.yml

    You will need to add

    ```
    {DataClassName}:
      extensions:
        - FrontEndDataExtension
    ```

    This will give you more functionality such as being able to see the forms

# Other info

    The Types by default are made from the type of field that is in the database.

    To include a drop down of options for a Model that is not front end editable you need to
    add the name of the relationship to the FrontEndCustomRelationFields methods return value.

## Outstanding issues (Silverstripe 6 review)

- composer.json: `i-lateral/silverstripe-trumbowyg-htmleditor: *` is unconstrained and SS6 compatibility is unverified (minor).
- src/Forms/FrontEndEditForm.php: jQuery path `silverstripe/admin: thirdparty/jquery/jquery.js` may not exist in SS6 admin; verify (minor).
- src/Forms/FrontEndEditForm.php, src/Model/FrontEndDataExtension.php: `DataObjectOneFieldUpdateController` and `setRightTitle` unverified against SS6 / dataobjectsorter (minor).
- src/FrontEndEditorPageController.php: removed requirements for non-existent `RecentlyEdited.js` and themed CSS `FrontEndEditForm`; supply them in the project if needed (minor).
