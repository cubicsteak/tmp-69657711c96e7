<?php
namespace App\Controller;

class IndexController extends BaseController
{
    public function index()
    {
        // 메인 페이지 데이터 준비
        $payload = [
            'title' => '홈페이지',
            'message' => '소셜 로그인을 시작해보세요!'
        ];

        // 뷰 파일 호출 (아직 안 만들었지만 구조상 존재한다고 가정)
        $this->render('home', $payload);
    }
}
