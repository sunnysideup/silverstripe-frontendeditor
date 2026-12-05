# Silverstripe frontendeditor module
[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-frontendeditor.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-frontendeditor)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-frontendeditor/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-frontendeditor/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-frontendeditor/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-frontendeditor?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/frontendeditor/version)](https://packagist.org/packages/sunnysideup/frontendeditor)
[![License](https://poser.pugx.org/sunnysideup/frontendeditor/license)](https://packagist.org/packages/sunnysideup/frontendeditor)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/frontendeditor/d/monthly)](https://packagist.org/packages/sunnysideup/frontendeditor)


## TL;DR

### How to use

The aim of this libuary is allow you to easily add a edit page for data in the database.

#### Create a dataObject

This needs to implement FrontEndEditable.

This is an interface that contains all the methods that you will need to fill out in
order to create forms for the dataTable

#### Adjust config.yml

You will need to add

```
{DataClassName}:
  extensions:
    - FrontEndDataExtension
```

This will give you more functionality such as being able to see the forms

### Other info

The Types by default are made from the type of field that is in the database.

To include a drop down of options for a Model that is not front end editable you need to
add the name of the relationship to the FrontEndCustomRelationFields methods return value.

#### Outstanding issues (Silverstripe 6 review)

- composer.json: `i-lateral/silverstripe-trumbowyg-htmleditor: *` is unconstrained and SS6 compatibility is unverified (minor).
- src/Forms/FrontEndEditForm.php: jQuery path `silverstripe/admin: thirdparty/jquery/jquery.js` may not exist in SS6 admin; verify (minor).
- src/Forms/FrontEndEditForm.php, src/Model/FrontEndDataExtension.php: `DataObjectOneFieldUpdateController` and `setRightTitle` unverified against SS6 / dataobjectsorter (minor).
- src/FrontEndEditorPageController.php: removed requirements for non-existent `RecentlyEdited.js` and themed CSS `FrontEndEditForm`; supply them in the project if needed (minor).


## Requirements



See [composer.json](composer.json) for details


### Suggested Modules



See [composer.json](composer.json) for details


## Installation


```
composer require sunnysideup/frontendeditor
```

### Configuration



In the `_config` folder you will find the `frontendeditor.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

  1. copy these `frontendeditor.yml.example` files into your
`app/_config` folder (where available - otherwise search for `private static $` in the module to see what can be configured)
  2. remove the .example extension,
  3. delete the lines you do not care about, and
  4. adjust the configurations that you would like to use.


## Contributing



We welcome any contributions. See [CONTRIBUTING.md](CONTRIBUTING.md) for more details.

## Paid assistance



You can pay us to create an improved / adapted version of this module for your own projects.  Please contact us if you like to find out more: [www.sunnysideup.co.nz](http://www.sunnysideup.co.nz).  For exmaple, we can write tests for this module.  

## Author



Sunny Side Up Ltd.


## Care to see more modules?

To find other modules, please visit [ssmods.com](http://ssmods.com/).
