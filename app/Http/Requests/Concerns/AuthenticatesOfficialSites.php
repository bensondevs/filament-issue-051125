<?php

namespace App\Http\Requests\Concerns;

trait AuthenticatesOfficialSites
{
    public function isComingFromOfficialSites(): bool
    {
        if (! app()->isProduction()) {
            return true;
        }

        $host = $this->getRequestOriginHost();

        if (blank($host)) {
            return false;
        }

        return match (true) {
            $host === 'localhost',
            str($host)->startsWith('localhost:'),
            str($host)->endsWith('.exclolab.com') => true,
            default => false,
        };
    }

    protected function getRequestOriginHost(): ?string
    {
        $origin = $this->headers->get('origin') ?? $this->headers->get('referer');

        if (blank($origin)) {
            return null;
        }

        return parse_url($origin, PHP_URL_HOST);
    }
}
