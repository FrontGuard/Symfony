<?php

namespace App\Action\User;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;

class ChangeUserRoleAction
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private Security $security
    ) {}

    public function __invoke(User $user, Request $request): User
    {
        if (!$this->security->isGranted('ROLE_ADMIN')) {
            throw new \RuntimeException('Access denied.');
        }

        $data = json_decode($request->getContent(), true);

        if (!isset($data['role'])) {
            throw new \InvalidArgumentException('Role is required.');
        }

        $user->setRoles([$data['role']]);

        $this->entityManager->flush();

        return $user;
    }
}
