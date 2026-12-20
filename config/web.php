<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'basic',
    'name' => 'Shering API',
    'language' => 'ru-RU',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            'cookieValidationKey' => 'SheringSecretKey12345',
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ],
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => true,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => [
            'class' => \yii\symfonymailer\Mailer::class,
            'viewPath' => '@app/mail',
            'useFileTransport' => true,
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => $db,
        
        'urlManager' => [
            'enablePrettyUrl' => true,
            'enableStrictParsing' => true,
            'showScriptName' => false,
            'rules' => [
                'gii' => 'gii',
                'POST register' => 'user/register',
                'POST login' => 'user/login',
                'GET users' => 'user/index',
                'PATCH users/<id:\d+>' => 'user/update',
                'DELETE users/<id:\d+>' => 'user/delete',
                'GET items' => 'item/index',
                'GET items/<id:\d+>' => 'item/view',
                'POST items' => 'item/create',
                'PUT,PATCH items/<id:\d+>' => 'item/update',
                'DELETE items/<id:\d+>' => 'item/delete',
                'POST item/upload' => 'item/upload',
                'GET categories' => 'category/index',
                'POST categories' => 'category/create',
                'GET rentals' => 'rental/index',
                'GET rentals/<id:\d+>' => 'rental/view',
                'POST rentals' => 'rental/create',
                'PUT,PATCH rentals/<id:\d+>' => 'rental/update',
                'DELETE rentals/<id:\d+>' => 'rental/delete',
                'GET admin/rentals' => 'admin-rental/index',
                'PATCH admin/rentals/<id:\d+>' => 'admin-rental/update-status',
            ],
        ],
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        'allowedIPs' => ['127.0.0.1', '::1', '*'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        'allowedIPs' => ['127.0.0.1', '::1', '*'],
    ];
}

return $config;
