# Harmony API

## OBJECTIF

Cette API alimente l’application de chat Harmony, avec des endpoints pour la gestion des 
utilisateurs, des messages et des fonctionnalités temps réel et d'avoir de la persistance de données sanns utilisé des
sessisons.

## STACK TECHNIQUE

- PHP 8.2+
- Laravel 12
- MySQL
- Redis
- Laravel Reverb (broadcast)
- Laravel Sanctum (authentification)
- Docker (pour le développement local)

## PRÉREQUIS

- Docker & Docker Compose
- Composer
- Git

## INSTALLATION

1. Cloner le dépôt : https://github.com/Poro007/multiplateforme-harmony-API.git
2. Ouvrir le projet dasn un IDE (ex: VSCode, PHPStorm, ECT)
3. faire un `npm install`
4. Copier le fichier d’environnement et le configurer(.env). (prendre celui dans le env.exemple)
5. Installer les dépendances dans wsl : composer install
6. partir docker.
7. démarrer les conteneurs Docker dans wsl : sail up -d ou ./vendor/bin/sail up -d
8. Lancer les migrations et les seeders dans wsl : docker compose exec app php artisan migrate:fresh --seed


## UTILISATION

- L’API est disponible sur `http://localhost:8000/api`.
- L’authentification se fait via Laravel Sanctum.
- Endpoints principaux :
    - `GET /api/salons` — Liste des salons
    - `PATCH /api/user` — Modifier les préférences utilisateur (langue, mode sombre)
    -  'GET' /api/salons_members/{salons}/notmembers' — Récupérer les utilisateurs non membres d’un salon
    -  'POST' /api/salons_members/salons/members' — Ajouter un utilisateur à un salon
    -  'DELETE' /api/salons_members/salons/members' — Retirer un utilisateur d’un salon

## TESTS
 - les test sont fait avec postman surtout, par la suite ils sont fait directement avec le client

## LIMITATIONS & AMÉLIORATIONS FUTURES

- Certains endpoints sont lents: optimisation prévue.
- La gestion des salons est en cours de développement.
- La partis des messages de salons en live service sera fait plus tard.

## UML
+---------------------------+        HTTP Requests         +------------------------------+
|      FrontEnd App         | <------------------------->  |       BackEnd API            |
| (projet-multiplateforme-  |                             | (multiplateforme-harmony-API)|
|        harmony)           |                             |                              |
+---------------------------+                             +------------------------------+
|                                                           |
|                                                           |
v                                                           v
[User Interface] <----- User Actions -----> [Controllers/API Routes] -----> [Database]
|                                                           |
v                                                           v
[Service/API Client] <------- Data -------> [Models/Business Logic] <------> [Database]


## pour les messages 

+-----------------------------+          WebSocket           +------------------------------+
|      FrontEnd App           | <------------------------->  |       BackEnd API            |
| (multi plateforme harmony)  |                              | (Api harmony)                |
+-----------------------------+                             +------------------------------+
|                                                            |
|                                                            |
|--[HTTP REST]------------------->|                          |
|--[WebSocket: SendMessage]------>|--[Push to Redis]-------->|
|                                |                          |
|<--[WebSocket: NewMessage]------|<--[Subscribe Redis]-------|
|                                |                          |
v                                v                          v
[User Interface]              [Controllers/API Routes]       [Database]
|                                |                          |
v                                v                          v
[WebSocket Client] <----> [Reverb WebSocket Server] <----> [Redis] <----> [Database]



## AUTEURS

- Eddi Rousseau
- Alex Heroux
- Maxime Nobert
- Tommy Desjardins
