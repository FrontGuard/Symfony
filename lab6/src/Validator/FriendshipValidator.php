<?php

namespace App\Validator;

class FriendshipValidator
{
    public function validateSend(array $data): array
    {
        $errors = [];

        if (empty($data['targetUserId'])) {
            $errors[] = 'targetUserId is required';
        }

        return $errors;
    }
}
