<?php

namespace App\Repository;

use App\Entity\Media;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

class MediaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Media::class);
    }

    public function getAllMediaByFilter(array $filters, int $itemsPerPage, int $page): array
    {
        $qb = $this->createQueryBuilder('m');

        if (!empty($filters['type'])) {
            $qb->andWhere('m.type = :type')
                ->setParameter('type', $filters['type']);
        }

        if (!empty($filters['url'])) {
            $qb->andWhere('m.url LIKE :url')
                ->setParameter('url', '%' . $filters['url'] . '%');
        }

        if (!empty($filters['user'])) {
            $qb->andWhere('m.user = :user')
                ->setParameter('user', $filters['user']);
        }

        if (!empty($filters['post'])) {
            $qb->andWhere('m.post = :post')
                ->setParameter('post', $filters['post']);
        }

        $qb->orderBy('m.uploadedAt', 'DESC');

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
