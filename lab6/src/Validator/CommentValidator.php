<?php

namespace App\Validator;

class CommentValidator
{
    public function validateCreate(array $data): array
    {
        $errors = [];

        if (empty($data['postId'])) {
            $errors[] = 'postId is required';
        }

        if (empty($data['text'])) {
            $errors[] = 'text is required';
        }

        return $errors;
    }

    public function validateUpdate(array $data): array
    {
        $errors = [];

        if (empty($data['text'])) {
            $errors[] = 'text is required';
        }

        return $errors;
    }
}
