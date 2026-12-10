<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Materiel;
use App\Entity\Pret;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        $categoriesData = [
            'Implants pour élèves',
            'Calculatrices',
            'Outillage de jardin',
            'Matériel prof',
            'Papeterie'
        ];

        $categories = [];
        foreach ($categoriesData as $nom) {
            $categorie = new Categorie();
            $categorie->setNom($nom);
            $manager->persist($categorie);
            $categories[] = $categorie;
        }

        $materielsData = [
            ['Puce Neuralink N1', 'MAT-0001', 'Micro-implant intracortical connecté sans fil posé sur l’élève pour booster sa concentration et sa réactivité en cours', new \DateTimeImmutable('2025-01-14'), 0],
            ['Casio fx-92+ Spécial Collège', 'MAT-0002', 'Calculatrice scientifique avec affichage naturel et mode examen', new \DateTimeImmutable('2023-09-05'), 1],
            ['Texas Instruments TI-82 Advanced', 'MAT-0003', null, null, 1],
            ['NumWorks Graphique', 'MAT-0004', 'Calculatrice graphique programmable avec éditeur Python intégré', new \DateTimeImmutable('2024-09-18'), 1],
            ['HP Prime G2', 'MAT-0005', 'Calculatrice graphique couleur avec écran tactile et calcul formel', new \DateTimeImmutable('2024-10-02'), 1],
            ['Tronçonneuse thermique Stihl MS 251', 'MAT-0006', 'Tronçonneuse à chaîne avec guide de 45 cm et frein de chaîne inertiel', new \DateTimeImmutable('2024-03-22'), 2],
            ['Taille-haie thermique Stihl HS 82 R', 'MAT-0007', null, null, 2],
            ['Débroussailleuse Husqvarna 525RX', 'MAT-0008', 'Débroussailleuse à harnais avec tête fil et lame métal', new \DateTimeImmutable('2024-06-11'), 2],
            ['Règle en bois de hêtre 100 cm', 'MAT-0009', 'Grande règle rigide en bois massif utilisée pour frapper les élèves dissipés', new \DateTimeImmutable('2022-10-10'), 3],
            ['Lot de copies de CEJM', 'MAT-0010', 'Ramettes de sujets et corrigés de CEJM conçues pour faire plonger les élèves en dépression', new \DateTimeImmutable('2024-11-15'), 3],
            ['Transat de salle des profs', 'MAT-0011', 'Chaise longue inclinable installée en salle des profs pour s’allonger discrètement tout en faisant croire aux élèves qu’on part faire des photocopies', new \DateTimeImmutable('2024-02-07'), 3],
            ['Portfolio imprimé de Robin – Édition limitée', 'MAT-0012', 'Support regroupant les compétences, expériences et réalisations de Robin. Apperçu : https://robinpruvot.fr/', new \DateTimeImmutable('2026-12-09'), 4],
        ];

        $materiels = [];
        foreach ($materielsData as [$nom, $reference, $description, $dateAchat, $catIndex]) {
            $materiel = new Materiel();
            $materiel->setNom($nom);
            $materiel->setReference($reference);
            $materiel->setDescription($description);
            $materiel->setDateAchat($dateAchat);
            $materiel->setCategorie($categories[$catIndex]);
            $manager->persist($materiel);
            $materiels[] = $materiel;
        }

        $usersData = [
            ['admin@gestmat.fr', ['ROLE_ADMIN']],
            ['gestion@gestmat.fr', ['ROLE_GESTIONNAIRE']],
            ['eleve@gestmat.fr', []],
            ['eleve2@gestmat.fr', []],
        ];

        $users = [];
        foreach ($usersData as [$email, $roles]) {
            $user = new User();
            $user->setEmail($email);
            $user->setRoles($roles);
            $user->setPassword($this->passwordHasher->hashPassword($user, 'motdepasse'));
            $manager->persist($user);
            $users[$email] = $user;
        }

        // 1. Prêt en cours pour eleve@gestmat.fr -> MAT-0002 apparaît "Emprunté"
        $pret1 = new Pret();
        $pret1->setMateriel($materiels[1]);
        $pret1->setEmprunteur($users['eleve@gestmat.fr']);
        $pret1->setDateDebut(new \DateTimeImmutable('-2 days'));
        $pret1->setDateRetourPrevue(new \DateTimeImmutable('+7 days'));
        $pret1->setDateRetour(null);
        $manager->persist($pret1);

        // 2. Prêt clôturé pour eleve@gestmat.fr -> MAT-0003 reste "Disponible"
        $pret2 = new Pret();
        $pret2->setMateriel($materiels[2]);
        $pret2->setEmprunteur($users['eleve@gestmat.fr']);
        $pret2->setDateDebut(new \DateTimeImmutable('-15 days'));
        $pret2->setDateRetourPrevue(new \DateTimeImmutable('-5 days'));
        $pret2->setDateRetour(new \DateTimeImmutable('-6 days'));
        $manager->persist($pret2);

        // 3. Prêt en cours pour eleve2@gestmat.fr -> MAT-0004 apparaît "Emprunté"
        $pret3 = new Pret();
        $pret3->setMateriel($materiels[3]);
        $pret3->setEmprunteur($users['eleve2@gestmat.fr']);
        $pret3->setDateDebut(new \DateTimeImmutable('-1 day'));
        $pret3->setDateRetourPrevue(new \DateTimeImmutable('+5 days'));
        $pret3->setDateRetour(null);
        $manager->persist($pret3);

        $manager->flush();
    }
}
