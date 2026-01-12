<?php
namespace App\Controller;

use Symfony\Component\HttpFoundation\Session\Session;

abstract class BaseController
{
    protected $session;

    public function __construct()
    {
        // 세션 인스턴스 생성 및 시작
        $this->session = new Session();
        if (!$this->session->isStarted()) {
            $this->session->start();
        }
    }

    // 모든 컨트롤러에서 공통으로 쓸 데이터나 기능을 여기에 정의합니다.
    protected function render($view, $data = [])
    {
        // 뷰에 항상 세션 정보를 포함시켜서 보냄
        $data['user'] = $this->session->get('user');

        // 간단한 뷰 렌더링 로직 (나중에 확장 가능)
        extract($data);
        include __DIR__ . "/../../views/{$view}.php";
    }

    protected function handleSuccess($profile)
    {
        // 세션에 저장
        $this->session->set('user', [
            'name' => $profile->displayName,
            'email' => $profile->email,
        ]);
        
        // 플래시 메시지 (일회용 알림)
        $this->session->getFlashBag()->add('notice', '로그인에 성공했습니다!');

        header("Location: /");
        exit;
    }
}
