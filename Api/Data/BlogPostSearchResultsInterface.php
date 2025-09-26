<?php
/**
 * Copyright © Freddy Ahumada 2025 All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Freddev\Blog\Api\Data;

interface BlogPostSearchResultsInterface extends \Magento\Framework\Api\SearchResultsInterface
{

    /**
     * Get blog_post list.
     * @return \Freddev\Blog\Api\Data\BlogPostInterface[]
     */
    public function getItems(): \Freddev\Blog\Api\Data\BlogPostInterface[];

    /**
     * Set title list.
     * @param \Freddev\Blog\Api\Data\BlogPostInterface[] $items
     * @return $this
     */
    public function setItems(array $items): self;
}

