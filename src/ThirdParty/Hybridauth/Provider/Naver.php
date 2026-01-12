<?php
namespace App\ThirdParty\Hybridauth\Provider;

use Hybridauth\Adapter\OAuth2;
use Hybridauth\Exception\UnexpectedApiResponseException;
use Hybridauth\Data;
use Hybridauth\User;

class Naver extends OAuth2
{
    /**
     * 네이버 인증용 베이스 URL
     */
    protected $apiBaseUrl = 'https://openapi.naver.com/v1/nid/me';
    protected $authorizeUrl = 'https://nid.naver.com/oauth2.0/authorize';
    protected $accessTokenUrl = 'https://nid.naver.com/oauth2.0/token';

    /**
     * 사용자 프로필 정보 가져오기
     */
    public function getUserProfile()
    {
        // 1. API 호출
        $response = $this->apiRequest($this->apiBaseUrl);
        $data = new Data\Collection($response);

        // 2. 네이버는 데이터가 'response' 키 안에 한 번 더 감싸져 있음 (중요!)
        if (! $data->exists('response')) {
            throw new UnexpectedApiResponseException('Provider API returned an unexpected response.');
        }

        $userProfile = new User\Profile();
        $userResponse = new Data\Collection($data->get('response'));

        // 3. 표준 프로필 필드 매핑
        $userProfile->identifier = $userResponse->get('id');
        $userProfile->email      = $userResponse->get('email');
        $userProfile->photoURL   = $userResponse->get('profile_image');
        $userProfile->displayName = $userResponse->get('name');
        $userProfile->nickname    = $userResponse->get('nickname');

        return $userProfile;
    }
}
