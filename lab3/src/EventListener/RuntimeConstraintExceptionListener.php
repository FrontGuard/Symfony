<?php

namespace App\EventListener;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\Validator\ConstraintViolationList;
use Throwable;

class RuntimeConstraintExceptionListener
{
    public function onKernelException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();

        $code = $this->getCode($exception);
        $errors = $this->getErrors($exception);

        $event->setResponse(new JsonResponse([
            "data" => [
                "code" => $code,
                "errors" => $errors
            ]
        ], $code));
    }

    private function getCode(Throwable $exception): int
    {
        if (method_exists($exception, "getStatusCode")) {
            return Response::$statusTexts[$exception->getStatusCode()] ?? Response::HTTP_UNPROCESSABLE_ENTITY;
        }

        return Response::$statusTexts[$exception->getCode()] ?? Response::HTTP_UNPROCESSABLE_ENTITY;
    }

    private function getErrors(Throwable $exception): array
    {
        if (method_exists($exception, 'getConstraintViolationList')) {
            return $this->violationListToArray($exception->getConstraintViolationList());
        }

        $msg = json_decode($exception->getMessage(), true);

        if ($msg && isset($msg['data']['errors'])) {
            return $msg['data']['errors'];
        }

        return [ $exception->getMessage() ];
    }

    private function violationListToArray(ConstraintViolationList $list): array
    {
        $errors = [];

        foreach ($list as $error) {
            $errors[$error->getPropertyPath()] = $error->getMessage();
        }

        return $errors;
    }
}
