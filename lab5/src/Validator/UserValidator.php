<?php

namespace App\Validator;

class UserValidator
{
    public function validateCreate(array $data): array
    {
        $errors = [];

        if (empty($data['email'])) {
            $errors[] = 'email is required';
        }

        if (empty($data['password'])) {
            $errors[] = 'password is required';
        }

        return $errors;
    }

    public function validateUpdate(array $data): array
    {
        return [];
    }
}
