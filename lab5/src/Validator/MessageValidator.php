<?php

namespace App\Validator;

class MessageValidator
{
    public function validateSend(array $data): array
    {
        $errors = [];

        if (empty($data['receiverId'])) {
            $errors[] = 'receiverId is required';
        }

        if (empty($data['content'])) {
            $errors[] = 'content is required';
        }

        return $errors;
    }
}
