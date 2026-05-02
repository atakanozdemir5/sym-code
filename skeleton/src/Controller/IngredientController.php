<?php

namespace App\Controller;

use App\Entity\Ingredient;
use App\Repository\IngredientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/ingredient')]
final class IngredientController extends AbstractController
{
    #[Route('', name: 'app_ingredient')]
    public function index(IngredientRepository $ingredientRepository): Response
    {
        $ingredients = $ingredientRepository->findAll();
        
        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $ingredients,
        ]);
    }

    #[Route('/create', name: 'app_ingredient_create', methods: ['GET', 'POST'])]
    public function create(Request $request, EntityManagerInterface $entityManager): Response
    {
        $ingredient = new Ingredient();

        if ($request->isMethod('POST')) {
            $name = $request->request->get('name');
            $description = $request->request->get('description');

            $ingredient->setName($name);
            $ingredient->setDescription($description);

            $entityManager->persist($ingredient);
            $entityManager->flush();

            $this->addFlash('success', 'Ingredient added successfully!');

            return $this->redirectToRoute('app_ingredient');
        }

        return $this->render('ingredient/create.html.twig', [
            'ingredient' => $ingredient,
        ]);
    }

    #[Route('/{id}', name: 'app_ingredient_show', methods: ['GET'])]
    public function show(Ingredient $ingredient): Response
    {
        return $this->render('ingredient/show.html.twig', [
            'ingredient' => $ingredient,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_ingredient_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Ingredient $ingredient, EntityManagerInterface $entityManager): Response
    {
        if ($request->isMethod('POST')) {
            $name = $request->request->get('name');
            $description = $request->request->get('description');

            $ingredient->setName($name);
            $ingredient->setDescription($description);

            $entityManager->flush();

            $this->addFlash('success', 'Ingredient updated successfully!');

            return $this->redirectToRoute('app_ingredient');
        }

        return $this->render('ingredient/edit.html.twig', [
            'ingredient' => $ingredient,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_ingredient_delete', methods: ['POST', 'DELETE'])]
    public function delete(Request $request, Ingredient $ingredient, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($ingredient);
        $entityManager->flush();

        $this->addFlash('success', 'Ingredient deleted successfully!');

        return $this->redirectToRoute('app_ingredient');
    }
}
