<?php

return [
    [
        'name' => 'Categoryproducts',
        'flag' => 'categoryproduct.index',
    ],
    [
        'name' => 'Create',
        'flag' => 'categoryproduct.create',
        'parent_flag' => 'categoryproduct.index',
    ],
    [
        'name' => 'Edit',
        'flag' => 'categoryproduct.edit',
        'parent_flag' => 'categoryproduct.index',
    ],
    [
        'name' => 'Delete',
        'flag' => 'categoryproduct.destroy',
        'parent_flag' => 'categoryproduct.index',
    ],
];
