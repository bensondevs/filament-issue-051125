<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Vinkla\Hashids\Facades\Hashids;

trait HasHashId
{
    public function getHashKey(): string
    {
        return $this->getHashIdAttribute();
    }

    public function getHashIdAttribute(): ?string
    {
        return Hashids::encode($this->getKey());
    }

    public function resolveRouteBinding($value, $field = null): ?Model
    {
        if ($value instanceof Model && $field === 'hash_id') {
            $value = $value->hash_id;
        }

        if ($field === 'hash_id') {
            $field = null;
            $value = Hashids::decode($value)[0] ?? $value;
        }

        return parent::resolveRouteBinding($value, $field);
    }

    public function resolveChildRouteBinding($childType, $value, $field): ?Model
    {
        if ($value instanceof Model && $field === 'hash_id') {
            $value = $value->hash_id;
        }

        if ($field === 'hash_id') {
            $field = null;
            $value = Hashids::decode($value)[0] ?? $value;
        }

        return parent::resolveChildRouteBinding($childType, $value, $field);
    }

    public static function findByHashId(string $hashId): ?Model
    {
        $id = Hashids::decode($hashId)[0] ?? null;

        return self::query()->find($id);
    }
}
