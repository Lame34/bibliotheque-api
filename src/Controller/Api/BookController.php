<?php

namespace App\Controller\Api;

use App\Entity\Book;
use App\Repository\BookRepository;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/books')]
class BookController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
        private BookRepository $bookRepository,
        private CategoryRepository $categoryRepository,
        private ValidatorInterface $validator
    ) {
    }

    /**
     * Liste paginée des livres avec filtres
     * GET /api/books?page=1&limit=10&status=en_cours&category=1
     */
    #[Route('', name: 'api_books_list', methods: ['GET'])]
    public function list(Request $request): JsonResponse
    {
        $page = max(1, $request->query->getInt('page', 1));
        $limit = min(100, max(1, $request->query->getInt('limit', 10)));
        $status = $request->query->get('status');
        $categoryId = $request->query->get('category');

        // Valider le statut si fourni
        if ($status !== null && !in_array($status, Book::STATUSES)) {
            return $this->json([
                'error' => [
                    'code' => 400,
                    'message' => 'Statut invalide. Valeurs acceptées : a_lire, en_cours, termine'
                ]
            ], Response::HTTP_BAD_REQUEST);
        }

        $result = $this->bookRepository->findPaginated(
            $page,
            $limit,
            $status,
            $categoryId ? (int)$categoryId : null
        );

        $data = array_map(
            fn(Book $book) => $this->serializeBook($book),
            $result['data']
        );

        return $this->json([
            'data' => $data,
            'pagination' => $result['pagination']
        ]);
    }

    /**
     * Détail d'un livre
     * GET /api/books/{id}
     */
    #[Route('/{id}', name: 'api_books_show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $book = $this->bookRepository->find($id);

        if (!$book) {
            return $this->json([
                'error' => [
                    'code' => 404,
                    'message' => 'Livre non trouvé'
                ]
            ], Response::HTTP_NOT_FOUND);
        }

        return $this->json(['data' => $this->serializeBook($book, true)]);
    }

    /**
     * Créer un livre
     * POST /api/books
     */
    #[Route('', name: 'api_books_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return $this->json([
                'error' => [
                    'code' => 400,
                    'message' => 'Données JSON invalides'
                ]
            ], Response::HTTP_BAD_REQUEST);
        }

        $book = new Book();
        $book->setTitle($data['title'] ?? '');
        $book->setAuthor($data['author'] ?? '');

        if (isset($data['isbn'])) {
            // Vérifier l'unicité de l'ISBN
            $existing = $this->bookRepository->findByIsbn($data['isbn']);
            if ($existing) {
                return $this->json([
                    'error' => [
                        'code' => 409,
                        'message' => 'Un livre avec cet ISBN existe déjà'
                    ]
                ], Response::HTTP_CONFLICT);
            }
            $book->setIsbn($data['isbn']);
        }

        if (isset($data['publicationDate'])) {
            try {
                $book->setPublicationDate(new \DateTime($data['publicationDate']));
            } catch (\Exception $e) {
                return $this->json([
                    'error' => [
                        'code' => 400,
                        'message' => 'Format de date invalide. Utilisez le format YYYY-MM-DD'
                    ]
                ], Response::HTTP_BAD_REQUEST);
            }
        }

        if (isset($data['description'])) {
            $book->setDescription($data['description']);
        }

        if (isset($data['status'])) {
            if (!in_array($data['status'], Book::STATUSES)) {
                return $this->json([
                    'error' => [
                        'code' => 400,
                        'message' => 'Statut invalide. Valeurs acceptées : a_lire, en_cours, termine'
                    ]
                ], Response::HTTP_BAD_REQUEST);
            }
            $book->setStatus($data['status']);
        }

        if (isset($data['rating'])) {
            $book->setRating($data['rating']);
        }

        if (isset($data['review'])) {
            $book->setReview($data['review']);
        }

        // Gestion des catégories
        if (isset($data['categories']) && is_array($data['categories'])) {
            foreach ($data['categories'] as $categoryId) {
                $category = $this->categoryRepository->find($categoryId);
                if ($category) {
                    $book->addCategory($category);
                }
            }
        }

        // Validation
        $errors = $this->validator->validate($book);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[] = $error->getMessage();
            }
            return $this->json([
                'error' => [
                    'code' => 400,
                    'message' => implode(', ', $errorMessages)
                ]
            ], Response::HTTP_BAD_REQUEST);
        }

        $this->em->persist($book);
        $this->em->flush();

        return $this->json(
            ['data' => $this->serializeBook($book, true)],
            Response::HTTP_CREATED
        );
    }

    /**
     * Modifier un livre
     * PUT /api/books/{id}
     */
    #[Route('/{id}', name: 'api_books_update', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $book = $this->bookRepository->find($id);

        if (!$book) {
            return $this->json([
                'error' => [
                    'code' => 404,
                    'message' => 'Livre non trouvé'
                ]
            ], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return $this->json([
                'error' => [
                    'code' => 400,
                    'message' => 'Données JSON invalides'
                ]
            ], Response::HTTP_BAD_REQUEST);
        }

        if (isset($data['title'])) {
            $book->setTitle($data['title']);
        }

        if (isset($data['author'])) {
            $book->setAuthor($data['author']);
        }

        if (array_key_exists('isbn', $data)) {
            if ($data['isbn'] !== null) {
                // Vérifier l'unicité du nouvel ISBN
                $existing = $this->bookRepository->findByIsbn($data['isbn']);
                if ($existing && $existing->getId() !== $book->getId()) {
                    return $this->json([
                        'error' => [
                            'code' => 409,
                            'message' => 'Un livre avec cet ISBN existe déjà'
                        ]
                    ], Response::HTTP_CONFLICT);
                }
            }
            $book->setIsbn($data['isbn']);
        }

        if (array_key_exists('publicationDate', $data)) {
            if ($data['publicationDate'] !== null) {
                try {
                    $book->setPublicationDate(new \DateTime($data['publicationDate']));
                } catch (\Exception $e) {
                    return $this->json([
                        'error' => [
                            'code' => 400,
                            'message' => 'Format de date invalide. Utilisez le format YYYY-MM-DD'
                        ]
                    ], Response::HTTP_BAD_REQUEST);
                }
            } else {
                $book->setPublicationDate(null);
            }
        }

        if (array_key_exists('description', $data)) {
            $book->setDescription($data['description']);
        }

        if (isset($data['status'])) {
            if (!in_array($data['status'], Book::STATUSES)) {
                return $this->json([
                    'error' => [
                        'code' => 400,
                        'message' => 'Statut invalide. Valeurs acceptées : a_lire, en_cours, termine'
                    ]
                ], Response::HTTP_BAD_REQUEST);
            }
            $book->setStatus($data['status']);
        }

        if (array_key_exists('rating', $data)) {
            $book->setRating($data['rating']);
        }

        if (array_key_exists('review', $data)) {
            $book->setReview($data['review']);
        }

        // Gestion des catégories
        if (isset($data['categories']) && is_array($data['categories'])) {
            // Retirer toutes les catégories existantes
            foreach ($book->getCategories()->toArray() as $category) {
                $book->removeCategory($category);
            }
            // Ajouter les nouvelles catégories
            foreach ($data['categories'] as $categoryId) {
                $category = $this->categoryRepository->find($categoryId);
                if ($category) {
                    $book->addCategory($category);
                }
            }
        }

        // Validation
        $errors = $this->validator->validate($book);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[] = $error->getMessage();
            }
            return $this->json([
                'error' => [
                    'code' => 400,
                    'message' => implode(', ', $errorMessages)
                ]
            ], Response::HTTP_BAD_REQUEST);
        }

        $this->em->flush();

        return $this->json(['data' => $this->serializeBook($book, true)]);
    }

    /**
     * Supprimer un livre
     * DELETE /api/books/{id}
     */
    #[Route('/{id}', name: 'api_books_delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $book = $this->bookRepository->find($id);

        if (!$book) {
            return $this->json([
                'error' => [
                    'code' => 404,
                    'message' => 'Livre non trouvé'
                ]
            ], Response::HTTP_NOT_FOUND);
        }

        $this->em->remove($book);
        $this->em->flush();

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }

    /**
     * Sérialise un livre en tableau
     */
    private function serializeBook(Book $book, bool $detailed = false): array
    {
        $data = [
            'id' => $book->getId(),
            'title' => $book->getTitle(),
            'author' => $book->getAuthor(),
            'isbn' => $book->getIsbn(),
            'publicationDate' => $book->getPublicationDate()?->format('Y-m-d'),
            'status' => $book->getStatus(),
            'rating' => $book->getRating(),
            'categories' => array_map(fn($cat) => [
                'id' => $cat->getId(),
                'name' => $cat->getName(),
            ], $book->getCategories()->toArray()),
        ];

        if ($detailed) {
            $data['description'] = $book->getDescription();
            $data['review'] = $book->getReview();
            $data['createdAt'] = $book->getCreatedAt()?->format('c');
            $data['updatedAt'] = $book->getUpdatedAt()?->format('c');
        }

        return $data;
    }
}
