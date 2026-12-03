<?php

namespace App\Controller;

use App\Repository\CategorieRepository;
use App\Repository\MaterielRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MaterielController extends AbstractController
{
    #[Route('/materiel', name: 'app_materiel', methods: ['GET'])]
    public function index(
        Request $request,
        MaterielRepository $materielRepository,
        CategorieRepository $categorieRepository
    ): Response {
        $recherche = $request->query->getString('q');
        $categorieRaw = $request->query->get('categorie');
        $categorieId = ($categorieRaw !== null && $categorieRaw !== '' && (int) $categorieRaw > 0)
            ? (int) $categorieRaw
            : null;

        $materiels = $materielRepository->findAvecCategorie(
            $recherche !== '' ? $recherche : null,
            $categorieId
        );

        $categories = $categorieRepository->findBy([], ['nom' => 'ASC']);

        return $this->render('materiel/index.html.twig', [
            'materiels' => $materiels,
            'categories' => $categories,
            'recherche' => $recherche,
            'categorieActive' => $categorieId,
        ]);
    }
}