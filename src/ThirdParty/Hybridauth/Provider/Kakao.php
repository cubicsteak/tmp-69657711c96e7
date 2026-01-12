<?php
namespace App\ThirdParty\Hybridauth\Provider;

use Hybridauth\Adapter\OAuth2;
use Hybridauth\Exception\UnexpectedApiResponseException;
use Hybridauth\Data;
use Hybridauth\User;

class Kakao extends OAuth2
{
    /**
     * 카카오 인증용 URL 설정
     */
    protected $apiBaseUrl = 'https://kapi.kakao.com/v2/user/me';
    protected $authorizeUrl = 'https://kauth.kakao.com/oauth/authorize';
    protected $accessTokenUrl = 'https://kauth.kakao.com/oauth/token';

    /**
     * 사용자 프로필 정보 가져오기
     */
    public function getUserProfile()
    {
        // 1. 카카오 API 호출
        $response = $this->apiRequest($this->apiBaseUrl);
        $data = new Data\Collection($response);

        if (! $data->exists('id')) {
            throw new UnexpectedApiResponseException('Provider API returned an unexpected response.');
        }

        $userProfile = new User\Profile();

        // 2. 기본 식별자 및 속성 가져오기
        $userProfile->identifier = $data->get('id');
        
        // 카카오는 유저 정보를 'kakao_account' 키 안에 담아서 보냅니다.
        $kakaoAccount = new Data\Collection($data->get('kakao_account'));
        $properties   = new Data\Collection($data->get('properties'));

        // 3. 필드 매핑 (카카오 설정에서 허용된 항목만 가져올 수 있습니다)
        $userProfile->email       = $kakaoAccount->get('email');
        $userProfile->displayName = $properties->get('nickname');
        $userProfile->photoURL    = $properties->get('profile_image');
        
        // 추가 정보가 필요할 경우
        $userProfile->gender      = $kakaoAccount->get('gender');

        return $userProfile;
    }
}
