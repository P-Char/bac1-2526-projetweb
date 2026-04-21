# MASKED - Projet Web 2025-2026
Site web complet comprenant: une page d'accueil dynamique, une boutique, un système d'authentification,
un devblog, un lore et une section speedrun.

Masked est un site web développé dans le cadre du cours de projet web donné par MAITRE Medol
Il propose:
- une page d'accueil entièrement éditable vie un panneau admin
- une boutique dynamique avec gestion des stocks
- un système de panier
- un système d'authentification avec différents rôles
- un devblog
- une page lore
- une page de speedrun avec upload de vidéos

## Fonctionnalités
- Edition du contenu de la page d'accueil via CKEditor 5
- Gestion des produits (ajout, suppression, images, stock)
- Panier fonctionnel
- Système de rôle (admin / utilisateurs)
- Navigation complète entre les pages
- Design responsive

## Structure du projet
/bac1-2526-projetweb-g9
|-- 0_connection_db/
|-- 1_page_accueil/
|-- 2_page_boutique/
|-- 3_page_devblog/
|-- 4_page_lore/
|-- 5_page_speedrun/
|-- 6_connexion/
|-- 7_fichier_fonction/
|-- css
|-- README.md

## Installation
1. Cloner le projet dans le dossier htdocs de XAMPP
2. Lancer Apache + MySQL
3. Ouvrir http://localhost/phpmyadmin/
3. Copier le ficher 0_connection_db/projet_web.sql dans la partie SQL de localhost/phpMyAdmin
4. Accéder au site via: "http://localhost/bac1-2526-projetweb-g9/1_page_accueil/Accueil.php"

## Technologies utilisée 
- PHP
- MySQL
- HTML/CSS
- CKEditor

## Sécurité
- Vérification des rôles (admin / utilisateurs)
- Protection des pages admin
- Validation des uploads d'images et Vidéos
- Requêtes SQL préparée

## Auteurs
Projet réalisé par l'équipe 9 composée de:
- SMIDTS Matthias
- PEREIRA CORTES Charles
- DANG Jason
- EL SIN Adel
- GUEDOUAR Victor

##Répartition du travail

### Matthias
- Développement de la page d'accueil dynamique (CKEditor, contenu admin)
- Intégration du Trailer Video
- Design Css page:
	- accueil
	- admin_accueil
	- connection
	- nav_bar
- Création de Template générale des pages (function creation_page())
- gestion de l'authentification
- gestion rôle page d'accueil

### Charles
- Développement de la page boutique dynamique (contenu admin)
- Gestion des rôles sur la boutique
- Accès admin :
  - ajout d’article (type, nom, description, image, prix, quantité)
  - suppression d’article
- Design CSS :
  - boutique  
  - détail  
  - panier  
  - paiement  
- Utilisation et intégration des fonctions de fonction_boutique

### Jason
- Développement de la page speedrun dynamique (contenue admin)
- Intégration de la partie récupération de vidéos 
- Accès admin :
  - ajout de vidéos pouvant être visible a tous
  - visonnage des vidéos ajoutés par les utilisateurs connectés
  - suppression de vidéos 
- Utilisation et intégration des fonctions de fonction_SpeedRun
- Développement de la page DevBlog
- Design Css pages: 
  - DevBlog
  - Speedrun
### Adel
- Responsable Partie CRUD:
- creation DB
- creation de 3 comptes:
  - Compte Admin
  - compte dev
  - compte guest qui sera le default account type au moment de l'inscription
- ajoute du code d'insertion dans la page d'inscription avec protection contre injection SQL
- double authentification + check des doublons
- ajout CSS de la page d'inscription

### Victor
- dévellopement de la page Lore:
  - ajout de photo avec un style dégradé pour chaque tribu
  - un bouton "en savoir plus" pour chaque tribu
  - un bouton acceuil en fin de page 
- Utilisation de javascript pour les toggle "en savoir plus"
- rédaction du Lore sur la page web
- Design Css de la page Lore
