<?php

namespace App\Services\Google\Concerns;

use Google\Exception;
use Google_Client as Client;

trait GoogleApiAuthenticator
{
    /**
     * Authenticate the Google API client.
     *
     * @throws Exception
     */
    public function client(array $scopes = []): Client
    {
        $client = new Client;
        $client->setApplicationName(config('app.name'));
        $client->setScopes($scopes);
        $client->setAuthConfig($this->getAuthConfigFullPath());
        $client->setAccessType('offline');

        return $client;
    }

    /**
     * Get Google API authentication config full path.
     */
    protected function getAuthConfigFullPath(): string
    {
        $directory = config('services.google.service_account.config_directory');
        $filename = config('services.google.service_account.config_filename');

        return base_path($directory . '/' . $filename);
    }
}
