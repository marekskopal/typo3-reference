<?php

declare(strict_types=1);

use MarekSkopal\MsReference\Domain\Model\Reference;

return [
    Reference::class => [
        'properties' => [
            // The categories of a reference are stored in the "category" column (MM relation).
            'categories' => [
                'fieldName' => 'category',
            ],
        ],
    ],
];
