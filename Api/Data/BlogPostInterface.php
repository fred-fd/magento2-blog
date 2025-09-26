<?php
/**
 * Copyright © Freddy Ahumada 2025 All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Freddev\Blog\Api\Data;

interface BlogPostInterface extends \Magento\Framework\Api\ExtensibleDataInterface
{

    const TITLE = 'title';
    const ENTITY_ID = 'entity_id';

    /**
     * Get entity_id
     * @return string|null
     */
    public function getEntityId(): ?string;

    /**
     * Set entity_id
     * @param string $entityId
     * @return \Freddev\Blog\Api\Data\BlogPostInterface
     */
    public function setEntityId($entityId): \Freddev\Blog\Api\Data\BlogPostInterface;

    /**
     * Get title
     * @return string|null
     */
    public function getTitle(): ?string;

    /**
     * Set title
     * @param string $title
     * @return \Freddev\Blog\Api\Data\BlogPostInterface
     */
    public function setTitle($title): \Freddev\Blog\Api\Data\BlogPostInterface;

    /**
     * Retrieve existing extension attributes object or create a new one.
     * @return \Freddev\Blog\Api\Data\BlogPostExtensionInterface|null
     */
    public function getExtensionAttributes(): \Freddev\Blog\Api\Data\BlogPostExtensionInterface|null;

    /**
     * Set an extension attributes object.
     * @param \Freddev\Blog\Api\Data\BlogPostExtensionInterface $extensionAttributes
     * @return $this
     */
    public function setExtensionAttributes(
        \Freddev\Blog\Api\Data\BlogPostExtensionInterface $extensionAttributes
    ): self;
}

