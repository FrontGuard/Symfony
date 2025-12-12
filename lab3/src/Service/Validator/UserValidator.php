<?php

namespace App\Service\Validator;

class UserValidator
{
    public function validateCreate(array $data): array
    {
        $errors = [];

        if (empty($data['username'])) {
            $errors[] = "Username is required.";
        }

        if (empty($data['email'])) {
            $errors[] = "Email is required.";
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Email format is invalid.";
        }

        if (empty($data['password'])) {
            $errors[] = "Password is required.";
        } elseif (strlen($data['password']) < 6) {
            $errors[] = "Password must be at least 6 characters.";
        }

        return $errors;
    }
}
