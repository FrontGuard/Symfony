<?php

namespace App\Controller;

use App\Entity\Media;
use App\Repository\MediaRepository;
use App\Service\MediaService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/media')]
class MediaController extends AbstractController
{
    public function __construct(
        private MediaService $service,
        private MediaRepository $repo
    ) {}

    #[Route('', methods: ['GET'])]
    public function index(Request $request): Response
    {
        $filters = $request->query->all();

        $result = $this->repo->getAllByFilter($filters);

        return $this->json([
            'status' => 'success',
            'data' => $result['items'],
            'pagination' => $result['pagination']
        ]);
    }

    #[Route('/upload', methods: ['POST'])]
    public function upload(Request $req): Response
    {
        $file = $req->files->get('file');

        $media = $this->service->upload($file, $this->getUser());

        return $this->json([
            'status' => 'success',
            'data' => $media
        ], 201);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(Media $media): Response
    {
        return $this->json([
            'status' => 'success',
            'data' => $media
        ]);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(Media $media): Response
    {
        $this->service->delete($media);

        return $this->json(['status' => 'success']);
    }
}
