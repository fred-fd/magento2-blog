<?php
/**
 * Copyright © Freddy Ahumada 2025 All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Freddev\Blog\Api;

use Magento\Framework\Api\SearchCriteriaInterface;

interface BlogPostRepositoryInterface
{

    /**
     * Save blog_post
     * @param \Freddev\Blog\Api\Data\BlogPostInterface $blogPost
     * @return \Freddev\Blog\Api\Data\BlogPostInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function save(
        \Freddev\Blog\Api\Data\BlogPostInterface $blogPost
    ): \Freddev\Blog\Api\Data\BlogPostSearchResultsInterface;

    /**
     * Retrieve blog_post
     * @param string $entityId
     * @return \Freddev\Blog\Api\Data\BlogPostInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function get($entityId): \Freddev\Blog\Api\Data\BlogPostSearchResultsInterface;

    /**
     * Retrieve blog_post matching the specified criteria.
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \Freddev\Blog\Api\Data\BlogPostSearchResultsInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
    ): \Freddev\Blog\Api\Data\BlogPostSearchResultsInterface;

    /**
     * Delete blog_post
     * @param \Freddev\Blog\Api\Data\BlogPostInterface $blogPost
     * @return bool true on success
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function delete(
        \Freddev\Blog\Api\Data\BlogPostInterface $blogPost
    ): bool;

    /**
     * Delete blog_post by ID
     * @param string $entityId
     * @return bool true on success
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function deleteById($entityId): bool;
}

