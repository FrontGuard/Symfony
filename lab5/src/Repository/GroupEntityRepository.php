<?php

namespace App\Repository;

use App\Entity\GroupEntity;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

class GroupEntityRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, GroupEntity::class);
    }

    public function getAllGroupsByFilter(array $filters, int $itemsPerPage, int $page): array
    {
        $qb = $this->createQueryBuilder('g');

        if (!empty($filters['name'])) {
            $qb->andWhere('g.name LIKE :name')
                ->setParameter('name', '%' . $filters['name'] . '%');
        }

        if (!empty($filters['description'])) {
            $qb->andWhere('g.description LIKE :description')
                ->setParameter('description', '%' . $filters['description'] . '%');
        }

        if (!empty($filters['owner'])) {
            $qb->andWhere('g.owner = :owner')
                ->setParameter('owner', $filters['owner']);
        }

        $qb->orderBy('g.createdAt', 'DESC');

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
