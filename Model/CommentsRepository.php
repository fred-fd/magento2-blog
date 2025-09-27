<?php
/**
 * Copyright © Freddy Ahumada 2025 All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Freddev\Blog\Model;

use Freddev\Blog\Api\CommentsRepositoryInterface;
use Freddev\Blog\Api\Data\CommentsInterface;
use Freddev\Blog\Api\Data\CommentsInterfaceFactory;
use Freddev\Blog\Api\Data\CommentsSearchResultsInterfaceFactory;
use Freddev\Blog\Model\ResourceModel\Comments as ResourceComments;
use Freddev\Blog\Model\ResourceModel\Comments\CollectionFactory as CommentsCollectionFactory;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

class CommentsRepository implements CommentsRepositoryInterface
{

    /**
     * @var ResourceComments
     */
    protected $resource;

    /**
     * @var CommentsCollectionFactory
     */
    protected $commentsCollectionFactory;

    /**
     * @var Comments
     */
    protected $searchResultsFactory;

    /**
     * @var CollectionProcessorInterface
     */
    protected $collectionProcessor;

    /**
     * @var CommentsInterfaceFactory
     */
    protected $commentsFactory;


    /**
     * @param ResourceComments $resource
     * @param CommentsInterfaceFactory $commentsFactory
     * @param CommentsCollectionFactory $commentsCollectionFactory
     * @param CommentsSearchResultsInterfaceFactory $searchResultsFactory
     * @param CollectionProcessorInterface $collectionProcessor
     */
    public function __construct(
        ResourceComments $resource,
        CommentsInterfaceFactory $commentsFactory,
        CommentsCollectionFactory $commentsCollectionFactory,
        CommentsSearchResultsInterfaceFactory $searchResultsFactory,
        CollectionProcessorInterface $collectionProcessor
    ) {
        $this->resource = $resource;
        $this->commentsFactory = $commentsFactory;
        $this->commentsCollectionFactory = $commentsCollectionFactory;
        $this->searchResultsFactory = $searchResultsFactory;
        $this->collectionProcessor = $collectionProcessor;
    }

    /**
     * @inheritDoc
     */
    public function save(CommentsInterface $comments)
    {
        try {
            $this->resource->save($comments);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(__(
                'Could not save the comments: %1',
                $exception->getMessage()
            ));
        }
        return $comments;
    }

    /**
     * @inheritDoc
     */
    public function get($commentsId)
    {
        $comments = $this->commentsFactory->create();
        $this->resource->load($comments, $commentsId);
        if (!$comments->getId()) {
            throw new NoSuchEntityException(__('comments with id "%1" does not exist.', $commentsId));
        }
        return $comments;
    }

    /**
     * @inheritDoc
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $criteria
    ) {
        $collection = $this->commentsCollectionFactory->create();
        
        $this->collectionProcessor->process($criteria, $collection);
        
        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($criteria);
        
        $items = [];
        foreach ($collection as $model) {
            $items[] = $model;
        }
        
        $searchResults->setItems($items);
        $searchResults->setTotalCount($collection->getSize());
        return $searchResults;
    }

    /**
     * @inheritDoc
     */
    public function delete(CommentsInterface $comments)
    {
        try {
            $commentsModel = $this->commentsFactory->create();
            $this->resource->load($commentsModel, $comments->getCommentsId());
            $this->resource->delete($commentsModel);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(__(
                'Could not delete the comments: %1',
                $exception->getMessage()
            ));
        }
        return true;
    }

    /**
     * @inheritDoc
     */
    public function deleteById($commentsId)
    {
        return $this->delete($this->get($commentsId));
    }
}

