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
