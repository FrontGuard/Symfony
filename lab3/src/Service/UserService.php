<?php
namespace App\Service;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class UserService
{
    public function __construct(
        private EntityManagerInterface $em,
        private RequestCheckerService $checker,
        private ValidatorInterface $validator
    ) {}

    public function create(array $data): User
    {
        // 1. Обов’язкові поля
        $this->checker->checkRequired($data, [
            'username',
            'email',
            'password'
        ]);

        // 2. Створюємо User
        $user = new User();
        $user->setUsername($data['username']);
        $user->setEmail($data['email']);
        $user->setPassword($data['password']);
        $user->setCreatedAt(new \DateTimeImmutable());
        $user->setBio($data['bio'] ?? null);
        $user->setAvatar($data['avatar'] ?? null);

        // 3. Валідація Entity через Symfony Validator
        $errors = $this->validator->validate($user);
        if (count($errors) > 0) {
            throw new \RuntimeException($errors->get(0)->getMessage());
        }

        // 4. Зберігаємо в базу
        $this->em->persist($user);
        $this->em->flush();

        return $user;
    }

    public function update(User $user, array $data): User
    {
        // автоматичне оновлення тільки полів, що існують
        foreach ($data as $field => $value) {
            $method = 'set' . ucfirst($field);
            if (method_exists($user, $method)) {
                $user->$method($value);
            }
        }

        // валідація
        $errors = $this->validator->validate($user);
        if (count($errors) > 0) {
            throw new \RuntimeException($errors->get(0)->getMessage());
        }

        $this->em->flush();

        return $user;
    }
}
