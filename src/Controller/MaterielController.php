<?php

namespace App\Controller;

use App\Entity\Materiel;
use App\Entity\Pret;
use App\Form\MaterielType;
use App\Form\PretType;
use App\Repository\CategorieRepository;
use App\Repository\MaterielRepository;
use App\Repository\PretRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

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

    #[Route('/nouveau', name: 'app_materiel_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $materiel = new Materiel();
        $form = $this->createForm(MaterielType::class, $materiel);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($materiel);
            $entityManager->flush();

            $this->addFlash('success', 'Le matériel a bien été ajouté.');

            return $this->redirectToRoute('app_materiel');
        }

        return $this->render('materiel/new.html.twig', [
            'materiel' => $materiel,
            'form' => $form,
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

    #[Route('/{id}/preter', name: 'app_materiel_preter', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE')]
    public function preter(
        int $id,
        MaterielRepository $materielRepository,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $materiel = $materielRepository->find($id);
        if (!$materiel) {
            throw $this->createNotFoundException();
        }

        if (!$materiel->estDisponible()) {
            $this->addFlash('danger', 'Ce matériel est déjà emprunté et ne peut pas être prêté.');

            return $this->redirectToRoute('app_materiel_detail', [
                'id' => $materiel->getId(),
            ]);
        }

        $pret = new Pret();
        $pret->setMateriel($materiel);
        $pret->setDateDebut(new \DateTimeImmutable('today'));

        $form = $this->createForm(PretType::class, $pret);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($pret);
            $entityManager->flush();

            $this->addFlash('success', 'Le prêt a bien été enregistré.');

            return $this->redirectToRoute('app_materiel_detail', [
                'id' => $materiel->getId(),
            ]);
        }

        return $this->render('materiel/preter.html.twig', [
            'materiel' => $materiel,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/retour/{pretId}', name: 'app_materiel_retour', requirements: ['id' => '\d+', 'pretId' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE')]
    public function retour(
        int $id,
        int $pretId,
        MaterielRepository $materielRepository,
        PretRepository $pretRepository,
        EntityManagerInterface $entityManager,
        Request $request
    ): Response {
        $materiel = $materielRepository->find($id);
        if (!$materiel) {
            throw $this->createNotFoundException();
        }

        $pret = $pretRepository->find($pretId);
        if (!$pret || $pret->getMateriel()?->getId() !== $materiel->getId()) {
            throw $this->createNotFoundException();
        }

        if ($this->isCsrfTokenValid('retour' . $pret->getId(), $request->request->getString('_token'))) {
            if ($pret->getDateRetour() === null) {
                $pret->setDateRetour(new \DateTimeImmutable('today'));
                $entityManager->flush();

                $this->addFlash('success', 'Le retour du matériel a bien été enregistré.');
            }
        }

        return $this->redirectToRoute('app_materiel_detail', [
            'id' => $materiel->getId(),
        ]);
    }

    #[Route('/{id}/modifier', name: 'app_materiel_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE')]
    public function edit(Request $request, Materiel $materiel, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(MaterielType::class, $materiel);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Le matériel a bien été modifié.');

            return $this->redirectToRoute('app_materiel');
        }

        return $this->render('materiel/edit.html.twig', [
            'materiel' => $materiel,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'app_materiel_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE')]
    public function delete(Request $request, Materiel $materiel, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $materiel->getId(), $request->request->getString('_token'))) {
            $entityManager->remove($materiel);
            $entityManager->flush();

            $this->addFlash('success', 'Le matériel a bien été supprimé.');
        }

        return $this->redirectToRoute('app_materiel');
    }
}