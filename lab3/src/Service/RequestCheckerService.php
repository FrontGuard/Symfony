<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Symfony\Component\Validator\Constraints\Collection;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Symfony\Component\HttpFoundation\Response;

class RequestCheckerService
{
    public function __construct(
        private ValidatorInterface $validator
    ) {}

    public function check(array $content, array $fields): bool
    {
        if (!isset($content)) {
            throw new BadRequestException('Empty content', Response::HTTP_BAD_REQUEST);
        }

        $missing = [];
        foreach ($fields as $field) {
            if (!isset($content[$field])) {
                $missing[] = $field;
            }
        }

        if ($missing) {
            throw new BadRequestException(
                'Required fields are missed: ' . implode(', ', $missing),
                Response::HTTP_BAD_REQUEST
            );
        }

        return true;
    }

    public function validateRequestDataByConstraints(array|object $data, ?array $constraints = null): void
    {
        $errors = $this->validator->validate(
            $data,
            $constraints ? new Collection($constraints) : null
        );

        if (count($errors) === 0) {
            return;
        }

        $result = [];
        foreach ($errors as $error) {
            $result[$error->getPropertyPath()] = $error->getMessage();
        }

        throw new UnprocessableEntityHttpException(json_encode($result));
    }
}
