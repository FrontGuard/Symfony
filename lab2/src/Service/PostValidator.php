<?php

namespace App\Service;

class PostValidator
{
    public function validate(array $data): array
    {
        $errors = [];

        if (empty($data['title'])) {
            $errors[] = "Title is required";
        }

        if (empty($data['content'])) {
            $errors[] = "Content is required";
        }

        if (isset($data['image']) && strlen($data['image']) > 255) {
            $errors[] = "Image URL is too long (max 255 chars)";
        }

        return $errors;
    }
}
