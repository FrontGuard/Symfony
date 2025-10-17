<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class BookController extends AbstractController
{
    private array $books = [
        1 => ['title' => 'Book A', 'author' => 'Author A'],
        2 => ['title' => 'Book B', 'author' => 'Author B'],
    ];

    // =====================  READ ALL =====================
    #[Route('/book', name: 'book_index', methods: ['GET'])]
    public function index(): Response
    {
        // Повертає всі книги
        return $this->json($this->books);
    }

    // =====================  CREATE =====================
    #[Route('/book', name: 'book_create', methods: ['POST'])]
    public function create(Request $request): Response
    {
        // Отримуємо дані з JSON
        $data = json_decode($request->getContent(), true);

        $title = $data['title'] ?? 'Untitled';
        $author = $data['author'] ?? 'Unknown';
        $id = max(array_keys($this->books)) + 1;

        $this->books[$id] = ['title' => $title, 'author' => $author];

        return $this->json([
            'message' => ' Book created',
            'book' => ['id' => $id] + $this->books[$id]
        ]);
    }

    // =====================  READ ONE =====================
    #[Route('/book/{id}', name: 'book_show', methods: ['GET'])]
    public function show(int $id): Response
    {
        if (!isset($this->books[$id])) {
            return $this->json(['error' => ' Book not found'], 404);
        }

        return $this->json(['id' => $id] + $this->books[$id]);
    }

    // =====================  UPDATE =====================
    #[Route('/book/{id}', name: 'book_update', methods: ['PUT', 'PATCH'])]
    public function update(Request $request, int $id): Response
    {
        if (!isset($this->books[$id])) {
            return $this->json(['error' => ' Book not found'], 404);
        }

        $data = json_decode($request->getContent(), true);
        $this->books[$id]['title']  = $data['title']  ?? $this->books[$id]['title'];
        $this->books[$id]['author'] = $data['author'] ?? $this->books[$id]['author'];

        return $this->json([
            'message' => ' Book updated',
            'book' => ['id' => $id] + $this->books[$id]
        ]);
    }

    // =====================  DELETE =====================
    #[Route('/book/{id}', name: 'book_delete', methods: ['DELETE'])]
    public function delete(int $id): Response
    {
        if (!isset($this->books[$id])) {
            return $this->json(['error' => ' Book not found'], 404);
        }

        unset($this->books[$id]);

        return $this->json(['message' => " Book $id deleted"]);
    }
}
