<?php

namespace App\Http\Requests\Concerns;

trait HasEmailInput
{
    protected function forceLowercaseEmail(): void
    {
        if (! $this->has('email')) {
            return;
        }

        $email = $this->str('email')
            ->lower()
            ->toString();

        $this->merge(['email' => $email]);
    }

    public function emailValidationRules(): array
    {
        return ['required', 'email:rfc,dns', 'max:255'];
    }
}
