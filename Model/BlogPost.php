<?php
/**
 * Copyright © Freddy Ahumada 2025 All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Freddev\Blog\Model;

use Freddev\Blog\Api\Data\BlogPostInterface;
use Freddev\Blog\Api\Data\BlogPostInterfaceFactory;
use Magento\Framework\Api\DataObjectHelper;

class BlogPost extends \Magento\Framework\Model\AbstractModel
{

    const ENTITY = 'freddev_blog_post_entity';
    protected $blog_postDataFactory;

    protected $_eventPrefix = 'freddev_blog_post_entity';

    /**
     * @param \Magento\Framework\Model\Context $context
     * @param \Magento\Framework\Registry $registry
     * @param BlogPostInterfaceFactory $blog_postDataFactory
     * @param DataObjectHelper $dataObjectHelper
     * @param \Freddev\Blog\Model\ResourceModel\BlogPost $resource
     * @param \Freddev\Blog\Model\ResourceModel\BlogPost\Collection $resourceCollection
     * @param array $data
     */
    public function __construct(
        \Magento\Framework\Model\Context $context,
        \Magento\Framework\Registry $registry,
        protected DataObjectHelper $dataObjectHelper,
        \Freddev\Blog\Model\ResourceModel\BlogPost $resource,
        \Freddev\Blog\Model\ResourceModel\BlogPost\Collection $resourceCollection,
        array $data = []
    ) {
        parent::__construct($context, $registry, $resource, $resourceCollection, $data);
    }

    /**
     * Retrieve blog_post model with blog_post data
     * @return BlogPostInterface
     */
    public function getDataModel(): BlogPostInterface
    {
        $blog_postData = $this->getData();
        
        $blog_postDataObject = $this->blog_postDataFactory->create();
        $this->dataObjectHelper->populateWithArray(
            $blog_postDataObject,
            $blog_postData,
            BlogPostInterface::class
        );
        
        return $blog_postDataObject;
    }
}

