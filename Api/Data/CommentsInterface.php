<?php
/**
 * Copyright © Freddy Ahumada 2025 All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Freddev\Blog\Api\Data;

interface CommentsInterface
{

    const AUTHOR = 'author';
    const UPDATED_AT = 'updated_at';
    const COMMENTS_ID = 'comments_id';
    const CREATED_AT = 'created_at';
    const CONTENT = 'content';
    const APPROVED = 'approved';

    /**
     * Get comments_id
     * @return string|null
     */
    public function getCommentsId();

    /**
     * Set comments_id
     * @param string $commentsId
     * @return \Freddev\Blog\Comments\Api\Data\CommentsInterface
     */
    public function setCommentsId($commentsId);

    /**
     * Get author
     * @return string|null
     */
    public function getAuthor();

    /**
     * Set author
     * @param string $author
     * @return \Freddev\Blog\Comments\Api\Data\CommentsInterface
     */
    public function setAuthor($author);

    /**
     * Get content
     * @return string|null
     */
    public function getContent();

    /**
     * Set content
     * @param string $content
     * @return \Freddev\Blog\Comments\Api\Data\CommentsInterface
     */
    public function setContent($content);

    /**
     * Get approved
     * @return string|null
     */
    public function getApproved();

    /**
     * Set approved
     * @param string $approved
     * @return \Freddev\Blog\Comments\Api\Data\CommentsInterface
     */
    public function setApproved($approved);

    /**
     * Get created_at
     * @return string|null
     */
    public function getCreatedAt();

    /**
     * Set created_at
     * @param string $createdAt
     * @return \Freddev\Blog\Comments\Api\Data\CommentsInterface
     */
    public function setCreatedAt($createdAt);

    /**
     * Get updated_at
     * @return string|null
     */
    public function getUpdatedAt();

    /**
     * Set updated_at
     * @param string $updatedAt
     * @return \Freddev\Blog\Comments\Api\Data\CommentsInterface
     */
    public function setUpdatedAt($updatedAt);
}

