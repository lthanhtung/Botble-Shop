<?php

return [
    [
        'name' => 'Productspefications',
        'flag' => 'productspefication.index',
    ],
    [
        'name' => 'Create',
        'flag' => 'productspefication.create',
        'parent_flag' => 'productspefication.index',
    ],
    [
        'name' => 'Edit',
        'flag' => 'productspefication.edit',
        'parent_flag' => 'productspefication.index',
    ],
    [
        'name' => 'Delete',
        'flag' => 'productspefication.destroy',
        'parent_flag' => 'productspefication.index',
    ],

    [
        'name' => 'Specification groups',
        'flag' => 'specification_groups.index',
    ],
    [
        'name' => 'Create',
        'flag' => 'specification_groups.create',
        'parent_flag' => 'specification_groups.index',
    ],
    [
        'name' => 'Edit',
        'flag' => 'specification_groups.edit',
        'parent_flag' => 'specification_groups.index',
    ],
    [
        'name' => 'Delete',
        'flag' => 'specification_groups.destroy',
        'parent_flag' => 'specification_groups.index',
    ],

    [
        'name' => 'Specification attributes',
        'flag' => 'specification_attributes.index',
    ],
    [
        'name' => 'Create',
        'flag' => 'specification_attributes.create',
        'parent_flag' => 'specification_attributes.index',
    ],
    [
        'name' => 'Edit',
        'flag' => 'specification_attributes.edit',
        'parent_flag' => 'specification_attributes.index',
    ],
    [
        'name' => 'Delete',
        'flag' => 'specification_attributes.destroy',
        'parent_flag' => 'specification_attributes.index',
    ],

];
