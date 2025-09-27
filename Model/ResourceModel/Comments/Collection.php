<?php
/**
 * Copyright © Freddy Ahumada 2025 All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Freddev\Blog\Model\ResourceModel\Comments;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{

    /**
     * @inheritDoc
     */
    protected $_idFieldName = 'comments_id';

    /**
     * @inheritDoc
     */
    protected function _construct()
    {
        $this->_init(
            \Freddev\Blog\Model\Comments::class,
            \Freddev\Blog\Model\ResourceModel\Comments::class
        );
    }
}

