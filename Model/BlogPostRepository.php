<?php
/**
 * Copyright © Freddy Ahumada 2025 All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Freddev\Blog\Model;

use Freddev\Blog\Api\BlogPostRepositoryInterface;
use Freddev\Blog\Api\Data\BlogPostInterface;
use Freddev\Blog\Api\Data\BlogPostInterfaceFactory;
use Freddev\Blog\Api\Data\BlogPostSearchResultsInterfaceFactory;
use Freddev\Blog\Model\ResourceModel\BlogPost as ResourceBlogPost;
use Freddev\Blog\Model\ResourceModel\BlogPost\CollectionFactory as BlogPostCollectionFactory;
use Magento\Framework\Api\DataObjectHelper;
use Magento\Framework\Api\ExtensibleDataObjectConverter;
use Magento\Framework\Api\ExtensionAttribute\JoinProcessorInterface;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Reflection\DataObjectProcessor;
use Magento\Store\Model\StoreManagerInterface;

class BlogPostRepository implements BlogPostRepositoryInterface
{

    /**
     * @param ResourceBlogPost $resource
     * @param BlogPostFactory $blogPostFactory
     * @param BlogPostInterfaceFactory $dataBlogPostFactory
     * @param BlogPostCollectionFactory $blogPostCollectionFactory
     * @param BlogPostSearchResultsInterfaceFactory $searchResultsFactory
     * @param DataObjectHelper $dataObjectHelper
     * @param DataObjectProcessor $dataObjectProcessor
     * @param StoreManagerInterface $storeManager
     * @param CollectionProcessorInterface $collectionProcessor
     * @param JoinProcessorInterface $extensionAttributesJoinProcessor
     * @param ExtensibleDataObjectConverter $extensibleDataObjectConverter
     */
    public function __construct(
        protected ResourceBlogPost $resource,
        protected BlogPostFactory $blogPostFactory,
        protected BlogPostInterfaceFactory $dataBlogPostFactory,
        protected BlogPostCollectionFactory $blogPostCollectionFactory,
        protected BlogPostSearchResultsInterfaceFactory $searchResultsFactory,
        protected DataObjectHelper $dataObjectHelper,
        protected DataObjectProcessor $dataObjectProcessor,
        private StoreManagerInterface $storeManager,
        private CollectionProcessorInterface $collectionProcessor,
        protected JoinProcessorInterface $extensionAttributesJoinProcessor,
        protected ExtensibleDataObjectConverter $extensibleDataObjectConverter
    ) {
        
    }

    /**
     * @inheritdoc
     */
    public function save(BlogPostInterface $blogPost): BlogPostInterface
    {
        /* if (empty($blogPost->getStoreId())) {
            $storeId = $this->storeManager->getStore()->getId();
            $blogPost->setStoreId($storeId);
        } */
        
        $blogPostData = $this->extensibleDataObjectConverter->toNestedArray(
            $blogPost,
            [],
            BlogPostInterface::class
        );
        
        $blogPostModel = $this->blogPostFactory->create()->setData($blogPostData);
        
        try {
            $this->resource->save($blogPostModel);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(__(
                'Could not save the blogPost: %1',
                $exception->getMessage()
            ));
        }
        return $blogPostModel->getDataModel();
    }

    /**
     * @inheritdoc
     */
    public function get($blogPostId): BlogPostInterface
    {
        $blogPost = $this->blogPostFactory->create();
        $this->resource->load($blogPost, $blogPostId);
        if (!$blogPost->getId()) {
            throw new NoSuchEntityException(__('blog_post with id "%1" does not exist.', $blogPostId));
        }
        return $blogPost->getDataModel();
    }

    /**
     * @inheritdoc
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $criteria
    ) {
        $collection = $this->blogPostCollectionFactory->create();
        
        $this->extensionAttributesJoinProcessor->process(
            $collection,
            BlogPostInterface::class
        );
        
        $this->collectionProcessor->process($criteria, $collection);
        
        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($criteria);
        
        $items = [];
        foreach ($collection as $model) {
            $items[] = $model->getDataModel();
        }
        
        $searchResults->setItems($items);
        $searchResults->setTotalCount($collection->getSize());
        return $searchResults;
    }

    /**
     * @inheritdoc
     */
    public function delete(BlogPostInterface $blogPost): bool
    {
        try {
            $blogPostModel = $this->blogPostFactory->create();
            $this->resource->load($blogPostModel, $blogPost->getEntityId());
            $this->resource->delete($blogPostModel);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(__(
                'Could not delete the blog_post: %1',
                $exception->getMessage()
            ));
        }
        return true;
    }

    /**
     * @inheritdoc
     */
    public function deleteById($blogPostId): bool
    {
        return $this->delete($this->get($blogPostId));
    }
}

