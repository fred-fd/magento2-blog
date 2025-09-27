<?php
/**
 * Copyright © Freddy Ahumada 2025 All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Freddev\Blog\Setup\Patch\Data;

use Freddev\Blog\Setup\BlogPostSetup;
use Freddev\Blog\Setup\BlogPostSetupFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

class DefaultBlogPostEntity implements DataPatchInterface
{

    /**
     * @var BlogPostSetup
     */
    private $blogPostSetupFactory;

    /**
     * Constructor
     *
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param BlogPostSetupFactory $blogPostSetupFactory
     */
    public function __construct(
        protected ModuleDataSetupInterface $moduleDataSetup,
        protected BlogPostSetupFactory $blogPostSetupFactory
    ) {
        
    }

    /**
     * {@inheritdoc}
     */
    public function apply(): void
    {
        $this->moduleDataSetup->getConnection()->startSetup();
        /** @var BlogPostSetup $customerSetup */
        $blogPostSetup = $this->blogPostSetupFactory->create(['setup' => $this->moduleDataSetup]);
        $blogPostSetup->installEntities();
        

        $this->moduleDataSetup->getConnection()->endSetup();
    }

    /**
     * {@inheritdoc}
     */
    public function getAliases(): array
    {
        return [];
    }

    /**
     * {@inheritdoc}
     */
    public static function getDependencies(): array
    {
        return [
        
        ];
    }
}

