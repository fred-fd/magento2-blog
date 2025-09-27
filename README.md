# Mage2 Module Freddev Blog

    ``freddev/module-blog``

- [Mage2 Module Freddev Blog](#mage2-module-freddev-blog)
  - [Main Functionalities](#main-functionalities)
  - [Installation](#installation)
    - [Type 1: Zip file](#type-1-zip-file)
  - [Configuration](#configuration)
  - [Specifications](#specifications)
  - [Attributes](#attributes)


## Main Functionalities
Magento 2 Blog module

## Installation
\* = in production please use the `--keep-generated` option

### Type 1: Zip file

 - Unzip the zip file in `app/code/Freddev`
 - Enable the module by running `php bin/magento module:enable Freddev_Blog`
 - Apply database updates by running `php bin/magento setup:upgrade`\*
 - Flush the cache by running `php bin/magento cache:flush`


## Configuration

 - Enable (blog/general/enable)

 - Approve Comments (blog/general/approve_comment)


## Specifications

 - Eav Entity
	- blog_post


## Attributes



