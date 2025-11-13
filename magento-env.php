<?php
return [
    'backend' => ['frontName' => 'admin'],
    'cache' => ['frontend' => ['default' => ['id_prefix' => 'abc_']]],
    'db' => [
        'table_prefix' => '',
        'connection' => [
            'default' => [
                'host' => 'localhost',
                'dbname' => 'magento2',
                'username' => 'magento_user',
                'password' => 'secure_password123',
                'model' => 'mysql4',
                'engine' => 'innodb',
                'initStatements' => 'SET NAMES utf8;',
                'active' => '1'
            ]
        ]
    ],
    'resource' => ['default_setup' => ['connection' => 'default']],
    'x-frame-options' => 'SAMEORIGIN',
    'MAGE_MODE' => 'developer',
    'session' => ['save' => 'files'],
    'lock' => ['provider' => 'db'],
    'directories' => ['document_root_is_pub' => true],
    'downloadable_domains' => ['test.mgt.com'],
    'install' => ['date' => '2024-11-13 12:00:00']
];
