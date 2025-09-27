<?php
/**
 * Copyright © Freddy Ahumada 2025 All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Freddev\Blog\Api;

use Magento\Framework\Api\SearchCriteriaInterface;

interface CommentsRepositoryInterface
{

    /**
     * Save comments
     * @param \Freddev\Blog\Api\Data\CommentsInterface $comments
     * @return \Freddev\Blog\Api\Data\CommentsInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function save(
        \Freddev\Blog\Api\Data\CommentsInterface $comments
    );

    /**
     * Retrieve comments
     * @param string $commentsId
     * @return \Freddev\Blog\Api\Data\CommentsInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function get($commentsId);

    /**
     * Retrieve comments matching the specified criteria.
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \Freddev\Blog\Api\Data\CommentsSearchResultsInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
    );

    /**
     * Delete comments
     * @param \Freddev\Blog\Api\Data\CommentsInterface $comments
     * @return bool true on success
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function delete(
        \Freddev\Blog\Api\Data\CommentsInterface $comments
    );

    /**
     * Delete comments by ID
     * @param string $commentsId
     * @return bool true on success
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function deleteById($commentsId);
}

