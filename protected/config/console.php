<?php

return array(
    'basePath' => dirname(__FILE__).DIRECTORY_SEPARATOR.'..',
    'name' => 'Console Application',
    'preload' => array('log'),

    'import' => array(
        'application.models.*',
        'application.components.*',
    ),

    'components' => array(
        'db' => array(
            'connectionString' => sprintf(
                'mysql:host=%s;dbname=%s',
                getenv('DB_HOST') ?: 'db',
                getenv('DB_DATABASE') ?: 'yii_reservas'
            ),
            'emulatePrepare' => true,
            'username' => getenv('DB_USERNAME') ?: 'yii_user',
            'password' => getenv('DB_PASSWORD') ?: '1234',
            'charset' => 'utf8',
        ),
        'log' => array(
            'class' => 'CLogRouter',
            'routes' => array(
                array(
                    'class' => 'CFileLogRoute',
                    'levels' => 'error, warning',
                ),
            ),
        ),
    ),
    
    // Configuração do comando migrate com caminho absoluto
    'commandMap' => array(
        'migrate' => array(
            'class' => 'system.cli.commands.MigrateCommand',
            'migrationPath' => 'application.migrations',
        ),
    ),
);