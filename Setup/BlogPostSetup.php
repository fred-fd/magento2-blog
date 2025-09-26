<?php
/**
 * Copyright © Freddy Ahumada 2025 All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Freddev\Blog\Setup;

use Magento\Eav\Setup\EavSetup;

class BlogPostSetup extends EavSetup
{

    public function getDefaultEntities(): array
    {
        return [
             \Freddev\Blog\Model\BlogPost::ENTITY => [
                'entity_model' => \Freddev\Blog\Model\ResourceModel\BlogPost::class,
                'table' => 'freddev_blog_post_entity',
                'attributes' => [
                    'title' => [
                        'type' => 'static'
                    ]
                ]
            ]
        ];
    }
}

