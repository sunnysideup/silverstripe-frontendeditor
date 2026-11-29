# Upgrading frontendeditor to Silverstripe CMS 6

## 1. Requirements

⚠️ **BREAKING CHANGE:** Silverstripe 4 and 5 are no longer supported.

- `silverstripe/recipe-cms`: `^4.0 || ^5.0` → `^6.0`
- `sunnysideup/dataobjectsorter`: `5.x-dev` → `dev-main`

**🚨 CRITICAL REVIEW REQUIRED: `sunnysideup/dataobjectsorter` is pinned to `dev-main` (an unstable branch). Replace it with a tagged SS6-compatible release before production use.**

**🚨 CRITICAL REVIEW REQUIRED: `i-lateral/silverstripe-trumbowyg-htmleditor: *` is unconstrained and has not been verified for SS6. Confirm it installs and works, or replace it.**

## 2. Extensions

⚠️ **BREAKING CHANGE:** `FrontEndDataExtension` now extends `SilverStripe\Core\Extension` instead of `SilverStripe\ORM\DataExtension`.

- Update any code that relies on `DataExtension`-specific behaviour (for example `updateCMSFields` or `$db` handling) on this class.
- Update any subclasses or custom extensions that extend it.

**🚨 CRITICAL REVIEW REQUIRED: The class still declares `public static $db` and still uses `$this->owner` and `validate(ValidationResult $validationResult)`. In SS6 these should be `private static $db`, `$this->getOwner()`, and the current extension hook names. Verify that `FrontEndRootCanEditObject` is still created by dev/build and that required-field validation still runs.**

**🚨 CRITICAL REVIEW REQUIRED: Config lookups still use the legacy class name `FrontEndEditorPage_Controller`. These will silently return nothing. Update them to the namespaced controller class.**

## 3. Namespace and class moves

⚠️ **BREAKING CHANGE:** Update `use` statements and type hints in your own code and subclasses.

| Old | New |
|---|---|
| `SilverStripe\ORM\ArrayList` | `SilverStripe\Model\List\ArrayList` |
| `SilverStripe\ORM\SS_List` | `SilverStripe\Model\List\SS_List` |
| `SilverStripe\ORM\Map` | `SilverStripe\Model\List\Map` |
| `SilverStripe\View\ArrayData` | `SilverStripe\Model\Data\ArrayData` |
| `SilverStripe\View\ViewableData` | `SilverStripe\Model\ModelData` |
| `SilverStripe\ORM\ValidationResult` | `SilverStripe\ORM\Validation\ValidationResult` |
| `SilverStripe\Forms\RequiredFields` | `SilverStripe\Forms\RequiredFieldsValidator` |

- `FrontEndEditorPreviousAndNextProvider`, `FrontEndEditorPreviousAndNextSequencer` (abstract) and `FrontEndEditorSessionManager` now extend `ModelData`. Subclasses of the sequencer must stay compatible with this.
- `FrontEndEditForm` now builds its default validator with `RequiredFieldsValidator::create()`.

## 4. Configuration

⚠️ **BREAKING CHANGE:** `_config/database.legacy.yml` now targets `SilverStripe\Dev\Command\DbBuild` instead of `SilverStripe\ORM\DatabaseAdmin`. If you override `classname_value_remapping` in your own config, move it to the new class.

## 5. Front-end assets

⚠️ **BREAKING CHANGE:** `FrontEndEditForm` now loads these requirements:

- jQuery: `silverstripe/admin: thirdparty/jquery/jquery.js`
- Form script: `sunnysideup/frontendeditor: client/javascript/FrontEndEditForm.js` (previously `frontendeditor/javascript/…`)

Check that `client/javascript/FrontEndEditForm.js` exists and is exposed (`extra.expose` in `composer.json`), then run `composer vendor-expose`.

**🚨 CRITICAL REVIEW REQUIRED: `FrontEndEditorPageController` still requires `app/javascript/RecentlyEdited.js` and a themed CSS file `FrontEndEditForm`. Neither exists in this module. Supply them in your project or remove the requirements, otherwise the page will have missing assets.**

**🚨 CRITICAL REVIEW REQUIRED: Admin's bundled jQuery (`thirdparty/jquery/jquery.js`) may not exist in SS6 `silverstripe/admin`. Verify the path or load jQuery from your own theme.**

## 6. Removed APIs

- `Convert::raw2sql()` is removed in SS6. `FrontEndFieldsWithAjaxValidation::check()` now casts request params to strings, and the ORM parameterises queries. Remove any `raw2sql` calls from your own code.
- `Session::` static calls were replaced with `Controller::curr()->getRequest()->getSession()` in `FrontEndEditorSessionManager`. This is a behaviour-neutral cleanup, but it requires a current controller and will fail in CLI or tasks with no request.
- Automated "START REPLACEMENT" comment blocks were removed from the source. No action is needed.

## 7. Security and behaviour changes in `FrontEndFieldsWithAjaxValidation`

- `ClassName` is now restricted to `DataObject` subclasses. Previously any class name could be instantiated. Requests with other classes now fail validation.
- A null record no longer causes a fatal error before `canEdit()` is called.

**🚨 CRITICAL REVIEW REQUIRED (security): `checkForDuplicates` returns unescaped record titles as HTML and exits with `die()`. This is an XSS risk. Escape the output and return a proper response.**

**🚨 CRITICAL REVIEW REQUIRED (security): `FrontEndEditForm` reads `$_GET['reusedata']` directly, and builds a sibling `where` clause that is passed to a third-party `popup_link`. The risk is low because the clause uses internal IDs only, but replace the raw superglobal access with `$request->getVar()` and review it.**

## 8. Other follow-up

**🚨 CRITICAL REVIEW REQUIRED: The code still uses `DataObjectOneFieldUpdateController` (dataobjectsorter) and `FormField::setRightTitle()`. Verify both against SS6 and the current dataobjectsorter, as `setRightTitle` is deprecated or removed in newer versions.**

**🚨 CRITICAL REVIEW REQUIRED: `FrontEndEditForm` falls back to `$validator = []` when no required fields are configured. An empty array is not a valid `Validator`. Pass `null` or a `Validator` instance instead.**

- `FrontEndEditorPageController::init()` is now `protected` (already so in SS4+, so no action is needed unless you override it as `public`).
- Re-check that the templates `FrontEndEditorPageAjaxVersion` and `FrontEndEditorPageStartSequence` still resolve through `RenderWith()`.
- `.agents/` is now git-ignored. This is a tooling change only.
