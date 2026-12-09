<?php

namespace App\Controller;

use App\Repository\CategorieRepository;
use App\Repository\MaterielRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/materiels')]
final class MaterielController extends AbstractController
{
    #[Route('', name: 'app_materiel', methods: ['GET'])]
    public function index(Request $request, MaterielRepository $materielRepository): Response
    {
        $recherche = $request->query->getString('q');
        $materiels = $materielRepository->findAvecCategorie($recherche !== '' ? $recherche : null);

        return $this->render('materiel/index.html.twig', [
            'materiels' => $materiels,
            'recherche' => $recherche,
        ]);
    }

    #[Route('/categorie/{id}', name: 'app_materiel_categorie', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function categorie(int $id, CategorieRepository $categorieRepository): Response
    {
        $categorie = $categorieRepository->find($id);
        if (!$categorie) {
            throw $this->createNotFoundException();
        }

        return $this->render('materiel/categorie.html.twig', [
            'categorie' => $categorie,
        ]);
    }

    #[Route('/{id}', name: 'app_materiel_detail', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function detail(int $id, MaterielRepository $materielRepository): Response
    {
        $materiel = $materielRepository->find($id);
        if (!$materiel) {
            throw $this->createNotFoundException();
        }

        return $this->render('materiel/detail.html.twig', [
            'materiel' => $materiel,
        ]);
    }
}