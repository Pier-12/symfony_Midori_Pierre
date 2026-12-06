# Billetterie

Plateforme de réservation d'événements (concerts, conférences, spectacles, ateliers) réalisée avec Symfony 8.1 pour l'évaluation Symfony.

## Membres du binôme

- Midori Baskara
- Pierre Peschard

## Prérequis

- PHP 8.4 ou supérieur, avec les extensions `intl`, `fileinfo`, `pdo_mysql` et `mbstring` activées
- Composer
- MySQL 8
- Git
- Symfony CLI, pour la commande `symfony serve`

L'extension `intl` est indispensable pour les messages de pluriel, et `fileinfo` pour la validation du type des affiches. Sans elles, certaines pages affichent une erreur 500.

## Installation

### 1. Récupérer le projet

```bash
git clone https://github.com/Pier-12/symfony_Midori_Pierre.git
cd symfony_Midori_Pierre
composer install
```

### 2. Configurer l'environnement local

Créer un fichier `.env.local` à la racine, à partir de `.env`. Il n'est pas versionné.

```dotenv
DATABASE_URL="mysql://root:@127.0.0.1:3306/billetterie?serverVersion=8.0&charset=utf8mb4"
APP_SECRET=une_valeur_aleatoire
```

Adapter l'utilisateur, le mot de passe et le port MySQL à votre poste. Pour générer un `APP_SECRET` :

```bash
php -r "echo bin2hex(random_bytes(16));"
```

### 3. Créer la base de données

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

### 4. Lancer le site

```bash
symfony serve
```

Ouvrir ensuite `https://localhost:8000`.

Utiliser `localhost` et non `127.0.0.1`. Les deux adresses ont des cookies séparés, ce qui provoque une erreur de jeton CSRF à la connexion.

Le dossier `public/uploads/affiches` reçoit les affiches envoyées. Il est créé automatiquement au premier envoi, et il n'est pas versionné.

## Comptes et rôles

L'inscription se fait sur `/register`. Chaque nouveau compte reçoit le rôle `ROLE_USER`.

Pour donner un rôle d'administration à un compte, après son inscription :

```bash
php bin/console dbal:run-sql "UPDATE utilisateur SET roles = JSON_ARRAY('ROLE_ADMIN') WHERE email = 'email@exemple.fr'"
php bin/console dbal:run-sql "UPDATE utilisateur SET roles = JSON_ARRAY('ROLE_SUPER_ADMIN') WHERE email = 'email@exemple.fr'"
```

Se déconnecter puis se reconnecter pour que le rôle soit pris en compte.

| Rôle               | Droits                                                                                                        |
| ------------------ | ------------------------------------------------------------------------------------------------------------- |
| `ROLE_USER`        | Consulter les événements, réserver, annuler ses réservations, modifier son compte                             |
| `ROLE_ADMIN`       | Droits de `ROLE_USER`, plus l'ajout, la modification et la suppression des événements et des catégories       |
| `ROLE_SUPER_ADMIN` | Droits de `ROLE_ADMIN`, plus les événements complets, les réservations d'un événement et les inscrits du jour |

La hiérarchie `ROLE_SUPER_ADMIN` puis `ROLE_ADMIN` puis `ROLE_USER` est définie dans `config/packages/security.yaml`.

## Fonctionnalités

- Accueil : événements à venir du plus proche au plus lointain, avec filtre par catégorie
- Fiche d'un événement : détail, nombre de places restantes, réservation pour un utilisateur connecté
- Mes réservations : liste avec montant, date et état, annulation protégée par un jeton CSRF
- Mon compte : modification du nom, du prénom et de l'email
- Administration : gestion des événements, avec upload de l'affiche, et des catégories
- Super admin : liste des événements complets, réservations d'un événement, utilisateurs inscrits aujourd'hui
- Deux langues, français et anglais, avec les liens FR et EN de la barre de navigation
- Pages d'erreur 403, 404 et 500 personnalisées
- Messages flash de succès et d'échec, validation des formulaires, menus adaptés au rôle

## Pages principales

| Page                                | Adresse                                    |
| ----------------------------------- | ------------------------------------------ |
| Accueil                             | `/`                                        |
| Fiche d'un événement                | `/evenement/{id}`                          |
| Réservation                         | `/evenement/{id}/reservation`              |
| Mes réservations                    | `/mes-reservations`                        |
| Mon compte                          | `/mon-compte`                              |
| Connexion, inscription, déconnexion | `/login`, `/register`, `/logout`           |
| Administration des événements       | `/admin/evenement`                         |
| Administration des catégories       | `/admin/categorie`                         |
| Événements complets                 | `/super-admin/evenements-complets`         |
| Réservations d'un événement         | `/super-admin/evenement/{id}/reservations` |
| Inscrits du jour                    | `/super-admin/inscrits-aujourdhui`         |

Pour prévisualiser les pages d'erreur en mode développement : `/_error/403`, `/_error/404` et `/_error/500`.

## Organisation du travail

Chaque fonctionnalité a été développée sur une branche `feature/...`, puis fusionnée dans `main` par pull request.

| Membre | Parties réalisées                                                                                                                                                 |
| ------ | ----------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Pierre | Entités et migrations, sécurité, administration des événements et des catégories, upload de l'affiche, fonctionnalités du super admin, validation des formulaires |
| Midori | Mise en page, navigation, traductions, accueil et filtre, fiche événement, réservation, mes réservations, mon compte, pages d'erreur                              |

## Technologies

Symfony 8.1, Doctrine ORM, Twig, Bootstrap 5, MySQL.
