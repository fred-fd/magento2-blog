<?php
/**
 * Copyright © Freddy Ahumada 2025 All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Freddev\Blog\Api\Data;

interface CommentsSearchResultsInterface extends \Magento\Framework\Api\SearchResultsInterface
{

    /**
     * Get comments list.
     * @return \Freddev\Blog\Api\Data\CommentsInterface[]
     */
    public function getItems();

    /**
     * Set author list.
     * @param \Freddev\Blog\Api\Data\CommentsInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}

