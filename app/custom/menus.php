<?php
return [

    "dashboard" => [
        "menu" => [
            "Website" => [
                "svg" => true,
                'active' => true,
                'shade' => 'bg-green-600',
                'text' => 'text-white hover:!text-white',
                'can' => 'access school management dashboard',
                'icon' => 'school2',
                'summary' => 'Manage school information and operations',
                'url' => '/admin/website/',
                "Home" => [
                    'shade' => 'bg-green-600',
                    'text' => 'text-green-600 hover:text-green-600 hover:underline',
                    'summary' => 'Manage student information and tasks',
                    'svg' => true, 'active' => true,
                    'can' => 'manage students',
                    "icon" => "users",
                    "url" => "/admin/website/home",
                ],

            ],
        ]
    ]
];
