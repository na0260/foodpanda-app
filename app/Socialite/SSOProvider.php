<?php
namespace App\Socialite;

use Laravel\Socialite\Two\AbstractProvider;
use Laravel\Socialite\Two\ProviderInterface;
use Laravel\Socialite\Two\User;

class SSOProvider extends AbstractProvider implements ProviderInterface
{
    // The Scopes you want to request
    protected $scopes = ['*'];

    protected function getAuthUrl($state)
    {
        return $this->buildAuthUrlFromBase(config('services.sso.base_url') . '/oauth/authorize', $state);
    }

    protected function getTokenUrl()
    {
        return config('services.sso.base_url') . '/oauth/token';
    }

    protected function getUserByToken($token)
    {
        $response = $this->getHttpClient()->get(config('services.sso.base_url') . '/api/user', [
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
            ],
        ]);

        return json_decode($response->getBody(), true);
    }

    protected function mapUserToObject(array $user)
    {
        return (new User)->setRaw($user)->map([
            'id'    => $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
        ]);
    }
}
