<?php
namespace Webdock\Api;
use Webdock\BaseApi;

class Profile extends BaseApi
{
    protected $endpoint = 'profiles';
    public function list(string $locationId, ?string $profileSlug = null)
    {
         $query = ['locationId' => $locationId];
        
        if ($profileSlug !== null) {
            $query['profileSlug'] = $profileSlug;
        }

        $params = ['query' => $query];

        return $this->execute($this->endpoint, 'GET', $params);
    }
}
