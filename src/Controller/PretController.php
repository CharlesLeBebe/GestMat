<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\PretRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class PretController extends AbstractController
{
    #[Route('/mes-prets', name: 'app_mes_prets', methods: ['GET'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function mesPrets(PretRepository $pretRepository): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        $prets = $pretRepository->findByEmprunteur($user);

        return $this->render('pret/mes_prets.html.twig', [
            'prets' => $prets,
        ]);
    }
}