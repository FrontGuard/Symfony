<?php

namespace App\Service\Validator;

class MessageValidator
{
    public function validateCreate(array $data): array
    {
        $errors = [];

        if (empty($data['content'])) {
            $errors[] = "Message content is required.";
        } elseif (strlen($data['content']) < 2) {
            $errors[] = "Message must be at least 2 characters.";
        }

        if (empty($data['sender_id'])) {
            $errors[] = "Sender ID is required.";
        }

        if (empty($data['receiver_id'])) {
            $errors[] = "Receiver ID is required.";
        }

        if (!empty($data['receiver_id']) && !empty($data['sender_id']) &&
            $data['receiver_id'] === $data['sender_id'])
        {
            $errors[] = "Sender and receiver cannot be the same user.";
        }

        return $errors;
    }
}
