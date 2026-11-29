## Fixed
- src/Forms/FrontEndEditForm.php: jQuery and FrontEndEditForm.js Requirements paths were malformed/outdated; now `silverstripe/admin: thirdparty/jquery/jquery.js` and `client/javascript/FrontEndEditForm.js`.
- src/Control/FrontEndFieldsWithAjaxValidation.php: removed `Convert::raw2sql` (removed in SS6, ORM parameterises anyway); restricted ClassName param to DataObject subclasses (prevented arbitrary class instantiation); null check before `canEdit()`.

## 🚨 Security issues needing a human
- src/Control/FrontEndFieldsWithAjaxValidation.php: `checkForDuplicates` returns unescaped record titles as HTML via `die()`.
- src/Forms/FrontEndEditForm.php: `$_GET['reusedata']` read directly; sibling `where` is built from internal IDs only (low risk) but passed to a third-party popup_link.

## ⚠️ Upgrade work still to do
- src/FrontEndEditorPageController.php: requires missing `app/javascript/RecentlyEdited.js` and themed CSS `FrontEndEditForm` (no such files in module).
- composer.json: `sunnysideup/dataobjectsorter: dev-main` and `i-lateral/silverstripe-trumbowyg-htmleditor: *` need verifying for SS6 compatibility.
- src/Model/FrontEndDataExtension.php: config lookups use legacy class name "FrontEndEditorPage_Controller".
- Uses `DataObjectOneFieldUpdateController` and `setRightTitle`; verify against SS6 / dataobjectsorter.
- upgrade_notes file still contains replacement markers (informational only).
