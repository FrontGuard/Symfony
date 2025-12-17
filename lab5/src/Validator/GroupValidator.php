<?php

namespace App\Validator;

class GroupValidator
{
    public function validateCreate(array $data): array
    {
        $errors = [];

        if (empty($data['name'])) {
            $errors[] = 'name is required';
        }

        return $errors;
    }
}
