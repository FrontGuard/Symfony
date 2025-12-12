<?php

namespace App\Controller;

use App\Entity\GroupMember;
use App\Repository\GroupMemberRepository;
use App\Service\GroupMemberService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/group-members')]
class GroupMemberController extends AbstractController
{
    public function __construct(
        private GroupMemberService $service,
        private GroupMemberRepository $repo
    ) {}

    #[Route('', methods: ['GET'])]
    public function index(): Response
    {
        return $this->json([
            'status' => 'success',
            'data' => $this->repo->findAll()
        ]);
    }

    #[Route('/add', methods: ['POST'])]
    public function add(Request $req): Response
    {
        $data = json_decode($req->getContent(), true);

        $member = $this->service->addMember(
            $data['groupId'],
            $data['userId']
        );

        return $this->json(['status' => 'success', 'data' => $member]);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(GroupMember $member): Response
    {
        $this->service->delete($member);

        return $this->json(['status' => 'success']);
    }
}
