# GestMat

Application Symfony qui recense le matériel et enregistre les prêts et les retours 

## Fonctionnalités

* **Catalogue de matériel** : consultation de la liste du matériel, catégories, références et de la disponibilité (Disponible/Emprunté).
* **Fiche détail & historique** : affichage des informations détaillées d'un matériel et de l'historique complet de ses prêts (en cours et rendus).
* **Gestion des prêts** :
  * Création d'un prêt sur un matériel disponible avec sélection de l'emprunteur et des dates.
  * Enregistrement du retour d'un matériel avec protection CSRF, mise à jour de `dateRetour` et remise automatique du statut à disponible.
* **Espace personnel « Mes prêts »** : réservé aux utilisateurs connectés, affichant leurs prêts en cours et passés.
* **Gestion des catégories** : administration des catégories de matériel.

## Comptes de démonstration

Tous les comptes de fixtures utilisent le mot de passe : `motdepasse`

| Rôle | Adresse e-mail | Droits et accès |
| :--- | :--- | :--- |
| Administrateur | `admin@gestmat.fr` | Accès complet, gestion des catégories et droits de gestionnaire par héritage |
| Gestionnaire | `gestion@gestmat.fr` | Ajout, modification et suppression du matériel, création des prêts et enregistrement des retours |
| Élève | `eleve@gestmat.fr` | Consultation du catalogue et accès à la page Mes prêts |
| Élève | `eleve2@gestmat.fr` | Consultation du catalogue et accès à la page Mes prêts |

La hiérarchie des rôles de Symfony est configurée pour que le rôle administrateur hérite automatiquement des droits du rôle gestionnaire.

## Comment ai-je géré le projet
Le développement a été structuré en six étapes progressives, chacune validée par des commits réguliers sur Git afin de garder un historique. L'application a ainsi été bâtie couche par couche : mise en place technique, modèle de données, catalogue public, administration, gestion des droits et enfin cycle complet des prêts.
## Partie 1 — Mise en place

* Configuration de Git et création du projet Symfony
* Configuration et création de la base de données
* Création de la page d'accueil et du gabarit de base avec Bootstrap
* Ajout de la barre de navigation et du pied de page avec l'année en cours
* Activation du thème Bootstrap pour les formulaires et passage de l'application en français

## Partie 2 — Modèle de données

* Création des entités Catégorie et Matériel avec leurs relations
* Définition des propriétés et contraintes de format
* Installation des fixtures pour générer plusieurs catégories et matériels de test
* Chargement des données initiales en base

## Partie 3 — Catalogue

* Regroupement des pages publiques du matériel dans un contrôleur dédié
* Affichage du nombre total de matériels sur la page d'accueil
* Création du catalogue trié par nom avec optimisation des requêtes SQL
* Ajout de la recherche par nom sécurisée contre les injections SQL et affichage du nombre de résultats
* Création de la fiche détail (gestion des champs vides et erreur 404) et du filtrage par catégorie

## Partie 4 — Gestion du matériel

* Création du formulaire d'ajout et de modification avec libellés en français
* Développement des actions d'ajout, de modification et de suppression sécurisées par jeton CSRF
* Factorisation du formulaire et ajout des messages flash de confirmation
* Mise en place des règles de validation sur les champs
* Génération et traduction en français de la gestion complète des catégories

## Partie 5 — Sécurité

* Création de l'entité Utilisateur avec connexion par adresse e-mail
* Ajout des comptes de test (administrateur, gestionnaire, élèves) dans les fixtures
* Mise en place de la connexion et de la déconnexion avec affichage dynamique dans le menu
* Configuration de l'héritage des droits entre administrateur et gestionnaire
* Protection des routes sensibles côté serveur et masquage des boutons selon les droits

## Partie 6 — Prêts

* Création de l'entité Prêt reliant un matériel et un emprunteur
* Gestion de la disponibilité du matériel et affichage des badges Disponible ou Emprunté dans le catalogue
* Création de la page de prêt réservée aux gestionnaires avec blocage si le matériel est déjà emprunté
* Affichage de l'historique des prêts sur la fiche détail et enregistrement des retours avec protection CSRF
* Création de la page Mes prêts pour l'utilisateur connecté et ajout des jeux de test dans les fixtures


## Difficultés rencontrées

- **Mise en place du projet** : La configuration initiale est une étape qui me prend toujours un peu de temps avant de lancer le développement.
- **Styles et Bootstrap en cours de route** : j'ai mis en place Bootstrap au début, puis j'ai oublié comment il fonctionnait et j'ai ajouté des règles ou classes CSS qui ne collaient pas avec bootstrap.
- **Création et liaison des relations** : bien relier les entités entre elles et vérifier que les associations fonctionnent dans les deux était la **principale** difficulté pendant mon projet. 
- **Formulaire partagé entre ajout et modification** : réutiliser le même formulaire pour créer et modifier tout en gardant un comportement propre selon le cas.
