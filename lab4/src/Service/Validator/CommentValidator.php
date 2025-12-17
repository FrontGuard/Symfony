<?php

namespace App\Service\Validator;

class CommentValidator
{
    public function validateCreate(array $data): array
    {
        $errors = [];

        if (empty($data['content'])) {
            $errors[] = "Comment content is required.";
        } elseif (strlen($data['content']) < 3) {
            $errors[] = "Comment must be at least 3 characters.";
        }

        if (empty($data['author_id'])) {
            $errors[] = "Author ID is required.";
        }

        if (empty($data['post_id'])) {
            $errors[] = "Post ID is required.";
        }

        return $errors;
    }
}
