<?php
// config/hybridauth.php

return [
    'callback' => 'http://localhost:8080/callback.php',
    'providers' => [
        'Naver' => [
            'enabled' => true,
            'keys' => [
                'id' => $_ENV['NAVER_CLIENT_ID'] ?? '',
                'secret' => $_ENV['NAVER_CLIENT_SECRET'] ?? '',
            ],
            'wrapper' => 'App\ThirdParty\Hybridauth\Provider\Naver',
        ],
        'Kakao' => [
            'enabled' => true,
            'keys' => [
                'id' => $_ENV['KAKAO_REST_API_KEY'] ?? '',
            ],
            'wrapper' => 'App\ThirdParty\Hybridauth\Provider\Kakao',
        ],
    ],
];
