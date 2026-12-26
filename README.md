# MediRendez-vous — Prise de rendez-vous médical
Projet Prise de rendez-vous médical
Rahma Chmarkh
Zineb Ait Oubela

Application pédagogique réalisée en **PHP procédural**, **MySQL**, **HTML** et **CSS**, sans framework.

## Fonctionnalités
- Inscription et connexion des patients.
- Affichage et recherche des médecins par nom, ville ou spécialité.
- Prise de rendez-vous avec vérification du créneau.
- Consultation et annulation des rendez-vous du patient.
- Espace administrateur : gestion des médecins et mise à jour du statut des rendez-vous.
- Requêtes PDO préparées, mots de passe hachés, sessions et jeton CSRF.

## Installation avec XAMPP / MAMP
1. Décompressez le dossier `prise-rendez-vous-medical` dans le dossier web (`htdocs` pour XAMPP ou `htdocs`/`Sites` selon votre configuration MAMP).
2. Démarrez Apache et MySQL.
3. Ouvrez phpMyAdmin et importez `database/medical.sql`.
4. Vérifiez les paramètres dans `includes/config.php` (hôte, nom de base, utilisateur et mot de passe MySQL).
5. Ouvrez `http://localhost/prise-rendez-vous-medical/`.

## Compte administrateur de démonstration
- Email : `admin@medirendezvous.ma`
- Mot de passe : `Admin123!`

Le mot de passe est enregistré sous forme de hash avec `password_hash()`.
Compte administrateur supplémentaire :
- Email : `admin@gmail.com`
- Mot de passe : `Admin123!`

## Structure
- `includes/` : configuration, connexion PDO, sessions et fonctions communes.
- `database/medical.sql` : création de la base et données de démonstration.
- `css/style.css` : styles de l'application.
- Pages PHP : inscription, connexion, médecins, rendez-vous et administration.

## Notes
Les horaires proposés sont des créneaux de démonstration fixes (09h–12h et 14h–17h). Pour un vrai service médical, il faudrait ajouter un calendrier de disponibilités configurable, des notifications, une politique de confidentialité et une validation métier plus complète.


