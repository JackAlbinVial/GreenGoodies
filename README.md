# GreenGoodies

Site e-commerce de la boutique **GreenGoodies** (Lyon), spécialisée dans les produits durables et éthiques. Le site permet de consulter les produits, de créer un compte, de passer commande et d'accéder au catalogue via une API sécurisée par JWT.

Projet réalisé avec **Symfony**, dans le respect de bonnes pratiques de **green code**.

---

## Sommaire

- [Fonctionnalités](#fonctionnalités)
- [Technologies](#technologies)
- [Prérequis](#prérequis)
- [Installation](#installation)
- [Compte de test](#compte-de-test)
- [API](#api)

---

## Fonctionnalités

### Accessible à tous

- Page d'accueil avec la liste des produits (photo, nom, prix, description courte)
- Page détaillée de chaque produit (description longue)
- Inscription (validation des champs, email unique, connexion automatique)
- Connexion

### Réservé aux utilisateurs connectés

- Ajout d'un produit au panier, mise à jour de la quantité (0 = retrait)
- Panier : liste des produits, prix unitaire, prix total, vidage, validation de la commande
- Mon compte : historique des commandes (numéro, date, total)
- Activation / désactivation de l'accès API
- Suppression du compte et de toutes les commandes associées

### API

- Authentification par token JWT (uniquement si l'accès API est activé)
- Récupération de la liste des produits

---

## Technologies

- **PHP** 8.2+
- **Symfony** 7 (Twig, Doctrine, Security, Form, Validator, Serializer)
- **AssetMapper** + **Stimulus** (sans Node.js)
- **LexikJWTAuthenticationBundle** pour l'API
- **SensioLabs Minify Bundle** pour la minification CSS/JS
- **MySQL** ou **PostgreSQL**

---

## Prérequis

- PHP 8.2 ou supérieur, avec les extensions `pdo_mysql` (ou `pdo_pgsql`), `openssl`, `intl` et `zip`
- [Composer](https://getcomposer.org/)
- [Symfony CLI](https://symfony.com/download) (recommandé)
- Un serveur MySQL ou PostgreSQL

Vérifier l'environnement :

```bash
symfony check:requirements
```

> L'extension `zip` est nécessaire au bundle de minification. Si elle est absente, décommenter la ligne `extension=zip` dans le fichier `php.ini` (son emplacement est donné par `php --ini`).

---

## Installation

### 1. Cloner le dépôt

```bash
git clone https://github.com/JackAlbinVial/GreenGoodies.git
cd GreenGoodies
```

### 2. Installer les dépendances

```bash
composer install
```

### 3. Configurer l'environnement

Créer un fichier `.env.local` à la racine du projet (il n'est pas versionné) et y renseigner la connexion à la base de données :

```dotenv
# MySQL
DATABASE_URL="mysql://utilisateur:motdepasse@127.0.0.1:3306/greengoodies?serverVersion=8.0&charset=utf8mb4"

# ou PostgreSQL
DATABASE_URL="postgresql://utilisateur:motdepasse@127.0.0.1:5432/greengoodies?serverVersion=16&charset=utf8"

# Passphrase des clés JWT (choisir une valeur personnelle)
JWT_PASSPHRASE=votre_passphrase_secrete
```

### 4. Créer la base de données

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

### 5. Charger les données de démonstration

```bash
php bin/console doctrine:fixtures:load
```

Cette commande crée les 9 produits de la boutique et un utilisateur de test.

### 6. Générer les clés JWT

```bash
php bin/console lexik:jwt:generate-keypair
```

Les clés sont créées dans `config/jwt/` et ne sont pas versionnées.

### 7. Lancer le serveur

```bash
symfony server:start
```

Le site est accessible sur [http://localhost:8000](http://localhost:8000).

---

## Compte de test

| Email                  | Mot de passe  |
| ---------------------- | ------------- |
| `test@greengoodies.fr` | `password123` |

L'accès API de ce compte est **désactivé** par défaut : il s'active depuis la page **Mon compte**.

---

## API

L'API renvoie des données au format JSON. Elle est **stateless** : chaque requête est authentifiée par un token JWT.

Un utilisateur ne peut utiliser l'API que s'il a **activé son accès** depuis la page Mon compte. Cette vérification est faite à la connexion **et à chaque requête** : si l'accès est désactivé, les tokens déjà délivrés sont refusés immédiatement.

### Obtenir un token

`POST /api/login`

Corps de la requête :

```json
{
    "username": "test@greengoodies.fr",
    "password": "password123"
}
```

| Cas                     | Statut | Corps de la réponse                                                                         |
| ----------------------- | ------ | ------------------------------------------------------------------------------------------- |
| Identifiants corrects   | `200`  | `{ "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9..." }`                                    |
| Identifiants incorrects | `401`  | `{ "code": 401, "message": "Identifiants incorrects." }`                                    |
| Accès API non activé    | `403`  | `{ "code": 403, "message": "Accès API non activé. Activez-le depuis la page Mon compte." }` |

### Liste des produits

`GET /api/products`

En-tête requis :

```
Authorization: Bearer <token>
```

Réponse `200` :

```json
[
    {
        "id": 1,
        "name": "Kit d'hygiène recyclable",
        "shortDescription": "Pour une salle de bain éco-friendly",
        "fullDescription": "Un kit complet d'hygiène personnelle...",
        "price": 24.99,
        "picture": "kit.webp"
    }
]
```

Réponse d'erreur :

- `401` : token absent, invalide ou expiré, ou accès API désactivé
