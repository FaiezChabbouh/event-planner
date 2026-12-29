# Event Planner
Application web Laravel de gestion d’événements et d’inscriptions (MySQL, Blade).

## Fonctionnalités
Authentification, rôles Admin/Utilisateur, CRUD événements et catégories, liste publique, inscription/désinscription (sans doublon, capacité limitée), page « Mes inscriptions ».

## Modèles
`User` hasMany `Event` ; `Event` belongsTo `User`, `Category` ; `User` belongsToMany `Event` via `registrations`.

## Prérequis
PHP 8.2+, Composer, MySQL (XAMPP convient), Git.

## Ouvrir le projet
1. Démarrer MySQL et créer la base `event_planner` (phpMyAdmin).
2. Dans le dossier du projet : `composer install`
3. `copy .env.example .env` (Linux/Mac : `cp`)
4. Dans `.env` :
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=event_planner
DB_USERNAME=root
DB_PASSWORD=
```
5. `php artisan key:generate`
6. `php artisan migrate --seed`
7. `php artisan serve` puis ouvrir http://127.0.0.1:8000

## Comptes de démonstration (local uniquement)
| Rôle | E-mail | Mot de passe |
|---|---|---|
| Admin | admin@example.com | password |
| Utilisateur | user@example.com | password |

## Tests
`php artisan test`
