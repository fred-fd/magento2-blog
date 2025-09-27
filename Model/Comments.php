<?php
/**
 * Copyright © Freddy Ahumada 2025 All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Freddev\Blog\Model;

use Freddev\Blog\Api\Data\CommentsInterface;
use Magento\Framework\Model\AbstractModel;

class Comments extends AbstractModel implements CommentsInterface
{

    /**
     * @inheritDoc
     */
    public function _construct()
    {
        $this->_init(\Freddev\Blog\Model\ResourceModel\Comments::class);
    }

    /**
     * @inheritDoc
     */
    public function getCommentsId()
    {
        return $this->getData(self::COMMENTS_ID);
    }

    /**
     * @inheritDoc
     */
    public function setCommentsId($commentsId)
    {
        return $this->setData(self::COMMENTS_ID, $commentsId);
    }

    /**
     * @inheritDoc
     */
    public function getAuthor()
    {
        return $this->getData(self::AUTHOR);
    }

    /**
     * @inheritDoc
     */
    public function setAuthor($author)
    {
        return $this->setData(self::AUTHOR, $author);
    }

    /**
     * @inheritDoc
     */
    public function getContent()
    {
        return $this->getData(self::CONTENT);
    }

    /**
     * @inheritDoc
     */
    public function setContent($content)
    {
        return $this->setData(self::CONTENT, $content);
    }

    /**
     * @inheritDoc
     */
    public function getApproved()
    {
        return $this->getData(self::APPROVED);
    }

    /**
     * @inheritDoc
     */
    public function setApproved($approved)
    {
        return $this->setData(self::APPROVED, $approved);
    }

    /**
     * @inheritDoc
     */
    public function getCreatedAt()
    {
        return $this->getData(self::CREATED_AT);
    }

    /**
     * @inheritDoc
     */
    public function setCreatedAt($createdAt)
    {
        return $this->setData(self::CREATED_AT, $createdAt);
    }

    /**
     * @inheritDoc
     */
    public function getUpdatedAt()
    {
        return $this->getData(self::UPDATED_AT);
    }

    /**
     * @inheritDoc
     */
    public function setUpdatedAt($updatedAt)
    {
        return $this->setData(self::UPDATED_AT, $updatedAt);
    }
}

