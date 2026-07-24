<?php

return array(
    'connectionString' => sprintf(
        'mysql:host=%s;dbname=%s',
        getenv('DB_HOST') ?: 'db',
        getenv('DB_DATABASE') ?: 'yii_reservas'
    ),
    'emulatePrepare' => true,
    'username' => getenv('DB_USERNAME') ?: 'yii_user',
    'password' => getenv('DB_PASSWORD') ?: '1234',
    'charset' => 'utf8',
    'enableParamLogging' => true,
);