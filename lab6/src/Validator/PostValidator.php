<?php

namespace App\Validator;

class PostValidator
{
    public function validateCreate(array $data): array
    {
        $errors = [];

        if (empty($data['title'])) {
            $errors[] = 'title is required';
        }

        if (empty($data['content'])) {
            $errors[] = 'content is required';
        }

        return $errors;
    }

    public function validateUpdate(array $data): array
    {
        return [];
    }
}
