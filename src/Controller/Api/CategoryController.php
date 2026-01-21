<?php

namespace App\Controller\Api;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/categories')]
class CategoryController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
        private CategoryRepository $categoryRepository,
        private ValidatorInterface $validator
    ) {
    }

    /**
     * Liste toutes les catégories
     * GET /api/categories
     */
    #[Route('', name: 'api_categories_list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $categories = $this->categoryRepository->findAllSorted();

        $data = array_map(fn(Category $category) => $this->serializeCategory($category), $categories);

        return $this->json(['data' => $data]);
    }

    /**
     * Détail d'une catégorie avec ses livres
     * GET /api/categories/{id}
     */
    #[Route('/{id}', name: 'api_categories_show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $category = $this->categoryRepository->find($id);

        if (!$category) {
            return $this->json([
                'error' => [
                    'code' => 404,
                    'message' => 'Catégorie non trouvée'
                ]
            ], Response::HTTP_NOT_FOUND);
        }

        return $this->json(['data' => $this->serializeCategory($category, true)]);
    }

    /**
     * Créer une catégorie
     * POST /api/categories
     */
    #[Route('', name: 'api_categories_create', methods: ['POST'])]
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

        $category = new Category();
        $category->setName($data['name'] ?? '');

        if (isset($data['description'])) {
            $category->setDescription($data['description']);
        }

        // Validation
        $errors = $this->validator->validate($category);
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

        // Vérifier l'unicité du nom
        $existing = $this->categoryRepository->findByName($category->getName());
        if ($existing) {
            return $this->json([
                'error' => [
                    'code' => 409,
                    'message' => 'Une catégorie avec ce nom existe déjà'
                ]
            ], Response::HTTP_CONFLICT);
        }

        $this->em->persist($category);
        $this->em->flush();

        return $this->json(
            ['data' => $this->serializeCategory($category)],
            Response::HTTP_CREATED
        );
    }

    /**
     * Modifier une catégorie
     * PUT /api/categories/{id}
     */
    #[Route('/{id}', name: 'api_categories_update', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $category = $this->categoryRepository->find($id);

        if (!$category) {
            return $this->json([
                'error' => [
                    'code' => 404,
                    'message' => 'Catégorie non trouvée'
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

        if (isset($data['name'])) {
            // Vérifier l'unicité du nouveau nom
            $existing = $this->categoryRepository->findByName($data['name']);
            if ($existing && $existing->getId() !== $category->getId()) {
                return $this->json([
                    'error' => [
                        'code' => 409,
                        'message' => 'Une catégorie avec ce nom existe déjà'
                    ]
                ], Response::HTTP_CONFLICT);
            }
            $category->setName($data['name']);
        }

        if (array_key_exists('description', $data)) {
            $category->setDescription($data['description']);
        }

        // Validation
        $errors = $this->validator->validate($category);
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

        return $this->json(['data' => $this->serializeCategory($category)]);
    }

    /**
     * Supprimer une catégorie
     * DELETE /api/categories/{id}
     */
    #[Route('/{id}', name: 'api_categories_delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $category = $this->categoryRepository->find($id);

        if (!$category) {
            return $this->json([
                'error' => [
                    'code' => 404,
                    'message' => 'Catégorie non trouvée'
                ]
            ], Response::HTTP_NOT_FOUND);
        }

        $this->em->remove($category);
        $this->em->flush();

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }

    /**
     * Sérialise une catégorie en tableau
     */
    private function serializeCategory(Category $category, bool $includeBooks = false): array
    {
        $data = [
            'id' => $category->getId(),
            'name' => $category->getName(),
            'description' => $category->getDescription(),
        ];

        if ($includeBooks) {
            $data['books'] = array_map(fn($book) => [
                'id' => $book->getId(),
                'title' => $book->getTitle(),
                'author' => $book->getAuthor(),
            ], $category->getBooks()->toArray());
        }

        return $data;
    }
}
