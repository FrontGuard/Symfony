<?php

namespace App\Repository;

use App\Entity\Post;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

class PostRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Post::class);
    }

    public function getAllPostsByFilter(array $filters, int $itemsPerPage, int $page): array
    {
        $qb = $this->createQueryBuilder('p');

        if (!empty($filters['title'])) {
            $qb->andWhere('p.title LIKE :title')
                ->setParameter('title', '%' . $filters['title'] . '%');
        }

        if (!empty($filters['content'])) {
            $qb->andWhere('p.content LIKE :content')
                ->setParameter('content', '%' . $filters['content'] . '%');
        }

        if (!empty($filters['author'])) {
            $qb->andWhere('p.author = :author')
                ->setParameter('author', $filters['author']);
        }

        if (array_key_exists('hasImage', $filters)) {
            if ($filters['hasImage']) {
                $qb->andWhere('p.image IS NOT NULL');
            } else {
                $qb->andWhere('p.image IS NULL');
            }
        }

        $qb->orderBy('p.createdAt', 'DESC');

        $paginator = new Paginator($qb);
        $totalItems = count($paginator);
        $totalPages = (int) ceil($totalItems / $itemsPerPage);

        $qb->setFirstResult($itemsPerPage * ($page - 1))
            ->setMaxResults($itemsPerPage);

        return [
            'items' => iterator_to_array($paginator),
            'totalItems' => $totalItems,
            'totalPageCount' => $totalPages,
        ];
    }
}
