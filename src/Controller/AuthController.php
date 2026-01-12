<?php
namespace App\Controller;

use Hybridauth\Hybridauth;
use Hybridauth\Exception\Exception;

class AuthController extends BaseController
{
    public function login($providerName)
    {
        try {
            // 1. 설정 로드 (경로는 본인의 프로젝트 구조에 맞게!)
            $config = require __DIR__ . '/../../config/hybridauth.php';

            // 2. 콜백 URL을 현재 provider에 맞게 동적 생성
            $config['callback'] = "http://localhost:8080/auth/login/{$providerName}";

            // 3. Hybridauth 실행
            $hybridauth = new Hybridauth($config);
            // $adapter = $hybridauth->authenticate($providerName);

            // print_r($hybridauth);

            // 34. 사용자 프로필 가져오기
            // $userProfile = $adapter->getUserProfile();
            $userProfile = [];

            // 4. 성공 시 뷰에 데이터 전달
            $this->render('login_success', [
                'provider' => $providerName,
                'user' => $userProfile,
                'debug' => $hybridauth,
            ]);
        } catch (Exception $e) {
            // 에러 발생 시 처리 (예: 사용자가 취소를 눌렀을 때 등)
            echo "인증 중 에러가 발생했습니다: " . $e->getMessage();
        }
    }
}
