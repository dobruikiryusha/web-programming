<?php

namespace App\Http\Requests\Api;

final class UpdateProductRequest extends ProductRequest
{
    public function rules(): array
    {
        return array_map(static fn (array $rules): array => array_map(
            static fn ($rule) => $rule === 'required' ? 'sometimes' : $rule,
            $rules,
        ), parent::rules());
    }
}
