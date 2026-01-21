<?php

namespace App\Repository;

use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Book>
 */
class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    /**
     * Trouve les livres avec pagination et filtres
     *
     * @param int $page Numéro de page (commence à 1)
     * @param int $limit Nombre d'éléments par page
     * @param string|null $status Filtrer par statut
     * @param int|null $categoryId Filtrer par catégorie
     * @return array{data: Book[], pagination: array}
     */
    public function findPaginated(
        int $page = 1,
        int $limit = 10,
        ?string $status = null,
        ?int $categoryId = null
    ): array {
        $qb = $this->createQueryBuilder('b')
            ->leftJoin('b.categories', 'c')
            ->orderBy('b.createdAt', 'DESC');

        if ($status !== null) {
            $qb->andWhere('b.status = :status')
                ->setParameter('status', $status);
        }

        if ($categoryId !== null) {
            $qb->andWhere('c.id = :categoryId')
                ->setParameter('categoryId', $categoryId);
        }

        $qb->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit);

        $paginator = new Paginator($qb, true);
        $totalItems = count($paginator);
        $totalPages = (int) ceil($totalItems / $limit);

        $books = [];
        foreach ($paginator as $book) {
            $books[] = $book;
        }

        return [
            'data' => $books,
            'pagination' => [
                'currentPage' => $page,
                'totalPages' => $totalPages,
                'totalItems' => $totalItems,
                'itemsPerPage' => $limit,
            ],
        ];
    }

    /**
     * Trouve un livre par son ISBN
     */
    public function findByIsbn(string $isbn): ?Book
    {
        return $this->createQueryBuilder('b')
            ->andWhere('b.isbn = :isbn')
            ->setParameter('isbn', $isbn)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Trouve les livres d'une catégorie
     *
     * @return Book[]
     */
    public function findByCategory(int $categoryId): array
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('b.categories', 'c')
            ->andWhere('c.id = :categoryId')
            ->setParameter('categoryId', $categoryId)
            ->orderBy('b.title', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve les livres par statut
     *
     * @return Book[]
     */
    public function findByStatus(string $status): array
    {
        return $this->createQueryBuilder('b')
            ->andWhere('b.status = :status')
            ->setParameter('status', $status)
            ->orderBy('b.title', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
