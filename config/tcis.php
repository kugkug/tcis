<?php
    declare(strict_types=1);

    return [
        'sidebar' => [
            'dashboard' => [
                'type' => 'single',
                'icon' => 'fas fa-tachometer-alt', 
                'route' => 'dashboard',
                'title' => 'Dashboard',
            ],
            'my-applications' => [
                'type' => 'tree',
                'icon' => 'fas fa-file-alt', 
                'route' => 'my-applications' , 
                'title' => 'My Applications',
                'sub-menus' => [
                    'tc-application' => [
                        'icon' => 'fas fa-file-alt', 
                        'type' => 'single',
                        'route' => 'tc-application' , 
                        'title' => 'TC Application'
                    ],
                    'accepted-application' => [
                        'icon' => 'fas fa-check', 
                        'type' => 'single',
                        'route' => 'accepted-application' , 
                        'title' => 'Accepted Application'
                    ],
                    'on-going-application' => [
                        'icon' => 'fas fa-spinner', 
                        'type' => 'single',
                        'route' => 'on-going-application' , 
                        'title' => 'On-Going Application'
                    ],
                    'pending-application' => [
                        'icon' => 'fas fa-clock', 
                        'type' => 'single',
                        'route' => 'pending-application' , 
                        'title' => 'Pending Application'
                    ],
                    'cancelled-application' => [
                        'icon' => 'fas fa-times', 
                        'type' => 'single',
                        'route' => 'cancelled-application' , 
                        'title' => 'Cancelled Application'
                    ],
                ],
            ],
           
        ],
    ];