<?php
return [
    [
        'icon' => 'nav-icon fas fa-tachometer-alt',
        'route' => 'dashboard',
        'title' => 'Dashboard',
        'active' => 'dashboard',
    ],
    [
        'icon' => 'far fa-tag nav-icon',
        'route' => 'dashboard.categories.index',
        'title' => 'Categories',
        'badge' => 'New',
        'active' => 'dashboard.categories.*',
        'ability' => 'categories.view',
    ],
    [
        'icon' => 'far fa-box nav-icon',
        'route' => 'dashboard.products.index',
        'title' => 'products',
        'active' => 'dashboard.products.*',
        'ability' => 'products.view',
    ],
    [
        'icon' => 'far fa-receipt nav-icon',
        'route' => 'dashboard.orders.index',
        'title' => 'Orders',
        'active' => 'dashboard.order.*',
        'ability' => 'orders.view',
    ],

       [
        'icon' => 'far fa-shield nav-icon',
        'route' => 'dashboard.roles.index',
        'title' => 'Roles',
        'active' => 'dashboard.order.*',
        'ability' => 'Roles.view',
    ],

    
];
































