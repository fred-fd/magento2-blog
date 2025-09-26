<?php
/**
 * Copyright © Freddy Ahumada 2025 All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Freddev\Blog\Model\ResourceModel\BlogPost;

class Collection extends \Magento\Eav\Model\Entity\Collection\AbstractCollection
{

    /**
     * Define resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(
            \Freddev\Blog\Model\BlogPost::class,
            \Freddev\Blog\Model\ResourceModel\BlogPost::class
        );
    }
}

