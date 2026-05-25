# 🛒 Projet E-Commerce – TP Symfony

Projet pédagogique réalisé dans le cadre d'un cours PHP/Symfony.  
L'objectif est de construire une boutique en ligne simple avec PHP 8, Symfony 7, Doctrine ORM et MySQL, le tout conteneurisé avec Docker.

---

## 1. Présentation du projet

Ce projet est un **TP e-commerce** qui couvre les bases d'une application web professionnelle avec Symfony.

Le projet permet à un visiteur de :
- Parcourir des produits et des catégories
- Ajouter des produits à un panier (stocké en session)
- Se connecter / se déconnecter
- Valider une commande (si connecté)
- Consulter son profil et l'historique de ses commandes

Il n'y a pas de paiement réel. C'est un projet d'apprentissage.

**Technologies utilisées :**

| Technologie | Rôle |
|---|---|
| PHP 8.2 | Langage de programmation |
| Symfony 7.4 | Framework PHP |
| Doctrine ORM | Gestion de la base de données |
| MySQL 8.0 | Base de données |
| Twig | Moteur de templates |
| Docker | Conteneurisation |
| Nginx | Serveur web |
| Bootstrap 5 | CSS / Interface |

---

## 2. Stack technique

- **PHP >= 8.2** — Typage strict, attributs PHP 8, classes modernes
- **Symfony 7.4** — Framework MVC, routing, services, sécurité
- **Doctrine ORM** — Mapping objet-relationnel, entités, migrations
- **MySQL 8.0** — Base de données relationnelle
- **Twig** — Moteur de templates HTML
- **Sessions Symfony** — Stockage du panier côté serveur
- **Docker + Docker Compose** — Environnement de développement reproductible
- **Nginx** — Reverse proxy vers PHP-FPM

---

## 3. Architecture du projet

```
E-Commerce/
│
├── docker-compose.yml        → Définit les 3 conteneurs : app, nginx, mysql
│
├── nginx/
│   ├── Dockerfile            → Image nginx:alpine
│   └── default.conf          → Configuration du virtual host Symfony
│
└── app/                      → Application Symfony
    ├── Dockerfile            → Image PHP 8.2-fpm + extensions
    ├── composer.json         → Dépendances PHP
    │
    ├── src/                  → Code source PHP (contrôleurs, entités, services…)
    │   ├── Controller/       → Les contrôleurs MVC
    │   ├── Entity/           → Les entités Doctrine (tables en base)
    │   ├── Repository/       → Les classes de requêtes Doctrine
    │   ├── Service/          → La logique métier (panier, commandes…)
    │   ├── Security/         → L'authentification (AppAuthenticator)
    │   └── DataFixtures/     → Les données de test
    │
    ├── templates/            → Les vues Twig (.html.twig)
    │   ├── base.html.twig    → Le template parent (navbar, footer…)
    │   ├── home/             → Page d'accueil
    │   ├── category/         → Liste et détail catégories
    │   ├── product/          → Détail produit
    │   ├── cart/             → Panier
    │   ├── auth/             → Login
    │   └── profile/          → Profil utilisateur + commandes
    │
    ├── config/               → Configuration Symfony (doctrine, security, services…)
    ├── migrations/           → Fichiers SQL générés par Doctrine
    └── public/               → Point d'entrée web (index.php)
```

---

## 4. Fonctionnalités du projet

### 🏠 Accueil (`/`)

- Affiche les **6 derniers produits** récupérés en base de données
- Chaque produit affiche : image, nom, catégorie, prix
- Boutons "Voir le détail" et "Ajouter au panier"

### 📂 Catégories (`/categories` et `/categorie/{slug}`)

- Liste de toutes les catégories disponibles
- Clic sur une catégorie → affiche uniquement les produits de cette catégorie
- La catégorie est récupérée automatiquement grâce au **ParamConverter** de Symfony (par `slug`)

### 📦 Détail produit (`/produit/{id}`)

- Affiche le nom, la description, le prix et l'image du produit
- Lien vers la catégorie du produit
- Bouton "Ajouter au panier"

### 🛒 Panier (`/panier/`)

- Affiche tous les produits ajoutés au panier avec leur quantité et leur prix total
- Boutons `+` et `–` pour modifier les quantités
- Bouton "Supprimer" pour retirer un article
- Bouton "Vider le panier"
- Si l'utilisateur est connecté : bouton "Valider la commande"
- Si non connecté : bouton "Se connecter pour valider"
- **Le panier est stocké entièrement en session Symfony**

### 🔐 Authentification (`/login` et `/logout`)

- Formulaire de connexion avec email + mot de passe
- Protection CSRF intégrée via Symfony Security
- Redirection automatique vers l'accueil après connexion
- Si déjà connecté, redirection directe sans passer par le formulaire

### 👤 Profil utilisateur (`/profil`)

- Accessible uniquement aux utilisateurs connectés (`#[IsGranted('ROLE_USER')]`)
- Affiche les informations personnelles (nom, prénom, email)
- Affiche l'historique de toutes les commandes avec le détail des articles, prix et statuts

### ✅ Validation de commande (`/commande/valider`)

- Crée une commande en base de données à partir du panier en session
- Vide le panier après validation
- Redirige vers le profil avec un message flash de confirmation

---

## 5. Comptes de test

Ces comptes sont créés automatiquement par les **fixtures** (données de test).

**Utilisateur 1 — Administrateur :**
- Email : `admin@ecommerce.test`
- Mot de passe : `admin123`
- Rôle : `ROLE_ADMIN`

**Utilisateur 2 — Étudiant :**
- Email : `etudiant@ecommerce.test`
- Mot de passe : `etudiant123`
- Rôle : `ROLE_USER`

---

## 6. Notions du cours utilisées dans le projet

### 📨 Objet `Request`

L'objet `Request` de Symfony représente la requête HTTP envoyée par le navigateur.

Dans ce projet, il est utilisé dans l'`AppAuthenticator` pour récupérer les données du formulaire de login :

```php
// AppAuthenticator.php
$email    = $request->request->get('email', '');
$password = $request->request->get('password', '');
$token    = $request->request->get('_csrf_token');

// Accès à la session depuis la Request
$request->getSession()->set(SecurityRequestAttributes::LAST_USERNAME, $email);
```

**Méthodes utilisées :**
- `$request->request->get()` — lire un champ POST (formulaire)
- `$request->getSession()` — accéder à la session depuis la requête

---

### 📤 Objet `Response`

L'objet `Response` représente la réponse HTTP renvoyée au navigateur (HTML, redirection…).

Dans ce projet, les contrôleurs retournent systématiquement une `Response`.

**Méthodes utilisées :**
- `$this->render('template.html.twig', [...])` — retourne une page HTML
- `$this->redirectToRoute('nom_route')` — redirige vers une autre route
- `new RedirectResponse($url)` — redirection directe dans AppAuthenticator

```php
// ProfileController.php
return $this->render('profile/index.html.twig', ['orders' => $orders]);
return $this->redirectToRoute('app_profile');

// AppAuthenticator.php
return new RedirectResponse($this->urlGenerator->generate('app_home'));
```

---

### 🗄️ Sessions Symfony

Les sessions sont utilisées pour stocker le **panier de l'utilisateur** entre les requêtes.

L'accès à la session se fait via `RequestStack` dans le `CartService` :

```php
// CartService.php
private function getSession()
{
    return $this->requestStack->getSession();
}
```

**Méthodes utilisées :**

| Méthode | Utilisée dans | Rôle |
|---|---|---|
| `$session->get('panier', [])` | CartService | Lire le panier |
| `$session->set('panier', $panier)` | CartService | Sauvegarder le panier |
| `$session->remove('panier')` | CartService | Vider le panier |

Les sessions sont aussi utilisées dans les templates Twig via la variable globale `app.session` :

```twig
{# base.html.twig — affichage du nombre d'articles dans la navbar #}
{% set panier = app.session.get('panier', []) %}
{% if panier|length > 0 %}
    <span class="badge bg-danger">{{ panier|length }}</span>
{% endif %}
```

---

### 🖼️ Twig — Moteur de templates

Twig est le moteur de templates de Symfony. Il génère le HTML à partir de fichiers `.html.twig`.

#### Héritage de templates

Tous les templates **héritent** de `base.html.twig`. Cela permet de ne définir la navbar, le footer et les CSS **qu'une seule fois**.

```twig
{# Tous les templates commencent par : #}
{% extends 'base.html.twig' %}

{% block title %}Titre de la page{% endblock %}

{% block body %}
    {# Contenu spécifique à la page #}
{% endblock %}
```

`base.html.twig` définit les blocs disponibles : `title`, `stylesheets`, `body`, `javascripts`.

#### Variables et structures de contrôle

```twig
{# Affichage d'une variable #}
{{ product.nom }}
{{ app.user.prenom }}

{# Boucle for #}
{% for product in products %}
    <p>{{ product.nom }}</p>
{% else %}
    <p>Aucun produit.</p>
{% endfor %}

{# Condition if #}
{% if app.user %}
    Bonjour {{ app.user.prenom }}
{% else %}
    <a href="{{ path('app_login') }}">Connexion</a>
{% endif %}
```

#### Génération de liens avec `path()`

```twig
{# Génère l'URL d'une route nommée #}
{{ path('app_home') }}
{{ path('app_product_show', {'id': product.id}) }}
{{ path('app_category_show', {'slug': product.category.slug}) }}
```

#### Variable globale `app`

Symfony injecte automatiquement la variable `app` dans tous les templates Twig.

```twig
app.user          → l'utilisateur connecté (ou null)
app.session       → la session Symfony
app.flashes       → les messages flash
```

---

### 🔧 Filtres Twig

Les filtres Twig transforment des valeurs directement dans les templates.

Filtres utilisés dans le projet :

| Filtre | Exemple | Résultat |
|---|---|---|
| `number_format` | `{{ prix\|number_format(2, ',', ' ') }}` | `19,99 €` |
| `length` | `{{ panier\|length }}` | Nombre d'éléments |
| `date` | `{{ order.createdAt\|date('d/m/Y H:i') }}` | `25/05/2026 18:00` |

```twig
{# cart/index.html.twig #}
{{ item.product.prix|number_format(2, ',', ' ') }} €

{# profile/index.html.twig #}
{{ order.createdAt|date('d/m/Y H:i') }}
{{ order.total|number_format(2, ',', ' ') }} €

{# base.html.twig #}
{% if panier|length > 0 %}
```

---

### 🗃️ Doctrine ORM

Doctrine fait le lien entre les objets PHP et les tables de la base de données.  
On définit des **entités** (classes PHP) et Doctrine génère le SQL automatiquement.

#### Entités du projet

| Entité | Table | Description |
|---|---|---|
| `User` | `user` | Utilisateur (email, mot de passe, nom, prénom, rôles) |
| `Category` | `category` | Catégorie de produit (nom, slug) |
| `Product` | `product` | Produit (nom, description, prix, image, catégorie) |
| `Order` | `order` | Commande (user, total, statut, date) |
| `OrderItem` | `order_item` | Ligne de commande (commande, produit, quantité, prix) |

#### Relations entre entités

```
Category → Product    : OneToMany (une catégorie a plusieurs produits)
Product  → Category   : ManyToOne (un produit appartient à une catégorie)

Order    → OrderItem  : OneToMany (une commande a plusieurs lignes)
OrderItem→ Order      : ManyToOne
OrderItem→ Product    : ManyToOne

User     → Order      : ManyToOne (une commande appartient à un user)
```

#### Annotations / Attributs PHP 8

```php
// Entity/Product.php
#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'products')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Category $category = null;
}
```

#### Repositories

Les repositories permettent de faire des requêtes en base de données.

```php
// CategoryController.php
$categoryRepository->findAll();          // toutes les catégories

// ProfileController.php
$orderRepository->findBy(
    ['user' => $user],                   // filtre : commandes de l'utilisateur
    ['createdAt' => 'DESC']             // trié par date décroissante
);

// HomeController.php
$productRepository->findBy([], ['id' => 'DESC'], 6);  // 6 derniers produits
```

#### EntityManager

L'`EntityManager` est utilisé dans `OrderService` pour persister et sauvegarder les commandes :

```php
// OrderService.php
$this->entityManager->persist($order);
$this->entityManager->persist($orderItem);
$this->entityManager->flush();   // Envoi réel en base de données
```

#### Migrations

Les migrations sont des fichiers SQL générés automatiquement par Doctrine.  
Ils permettent de créer ou modifier les tables sans toucher à la base manuellement.

```bash
# Créer une migration après modification d'une entité
docker compose exec app php bin/console make:migration

# Appliquer les migrations
docker compose exec app php bin/console doctrine:migrations:migrate
```

---

### 🎮 Contrôleurs Symfony

Les contrôleurs reçoivent les requêtes HTTP et retournent des réponses.

Tous les contrôleurs du projet étendent `AbstractController` :

```php
class CartController extends AbstractController
{
    // Injection du service via le constructeur
    public function __construct(private CartServiceInterface $cartService) {}

    #[Route('/panier/', name: 'app_cart_index')]
    public function index(): Response
    {
        return $this->render('cart/index.html.twig', [
            'cart'  => $this->cartService->getFullCart(),
            'total' => $this->cartService->getTotal(),
        ]);
    }
}
```

**Méthodes héritées d'`AbstractController` utilisées dans le projet :**

| Méthode | Rôle |
|---|---|
| `$this->render()` | Retourne une vue Twig |
| `$this->redirectToRoute()` | Redirige vers une route nommée |
| `$this->getUser()` | Retourne l'utilisateur connecté |
| `$this->addFlash()` | Ajoute un message flash |

#### ParamConverter — résolution automatique des entités

Symfony peut résoudre automatiquement une entité à partir d'un paramètre de route.

```php
// CategoryController.php
#[Route('/categorie/{slug}', name: 'app_category_show')]
public function show(Category $category): Response
// Symfony récupère automatiquement la Category dont le slug correspond à l'URL
```

#### Sécurité avec `#[IsGranted]`

```php
// ProfileController.php
#[IsGranted('ROLE_USER')]
class ProfileController extends AbstractController
// Toutes les routes de ce contrôleur nécessitent d'être connecté
```

---

### 🐳 Docker

Docker permet de faire tourner le projet dans des **conteneurs isolés**, sans rien installer sur la machine hôte (hormis Docker).

#### Les 3 services définis dans `docker-compose.yml`

| Service | Image | Rôle | Port |
|---|---|---|---|
| `app` | PHP 8.2-fpm (custom) | Exécute le code PHP | 9000 (interne) |
| `nginx` | nginx:alpine (custom) | Sert les requêtes web | 80 |
| `mysql` | mysql:8.0 | Base de données | 3306 |


