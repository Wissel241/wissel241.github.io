# EduPlatform - Plateforme E-Learning

Plateforme complète de cours en ligne développée en PHP 8+ avec architecture MVC.

## Stack technologique

- **Backend** : PHP 8+, Architecture MVC, PDO/MySQL, POO
- **Frontend** : HTML5, CSS3, JavaScript ES6, AJAX
- **Base de données** : MySQL
- **Serveur** : Apache

## Installation

### 1. Prérequis
- PHP 8.0+
- MySQL 5.7+ ou MariaDB
- Apache avec `mod_rewrite` activé

### 2. Cloner / Décompresser le projet
```bash
# Placer le dossier dans votre répertoire web
# Apache: /var/www/html/elearning
# XAMPP: C:/xampp/htdocs/elearning
```

### 3. Base de données
```sql
-- Dans phpMyAdmin ou MySQL CLI :
SOURCE /chemin/vers/database/elearning.sql
```

### 4. Configuration
Éditez `config/database.php` :
```php
return [
    'host'     => 'localhost',
    'dbname'   => 'elearning',
    'username' => 'root',       // votre user MySQL
    'password' => '',           // votre mot de passe MySQL
];
```

### 5. Configuration Apache (Virtual Host recommandé)
```apache
<VirtualHost *:80>
    ServerName elearning.local
    DocumentRoot /var/www/html/elearning/public
    <Directory /var/www/html/elearning/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Ou pointez simplement votre DocumentRoot vers le dossier `/public`.

### 6. Permissions
```bash
chmod -R 755 public/assets/uploads/
```

## Connexion par défaut (Admin)
- **Email** : admin@elearning.com
- **Mot de passe** : password

⚠️ **Changez ce mot de passe immédiatement en production !**

## Structure du projet

```
elearning/
├── app/
│   ├── Controllers/     # HomeController, AuthController, StudentController, TeacherController, AdminController
│   ├── Models/          # User, Course, Quiz
│   ├── Views/           # Vues PHP (layouts, home, auth, student, teacher, admin)
│   └── Core/            # Router, Controller, Model, Database, Session, Auth
├── config/
│   └── database.php
├── database/
│   └── elearning.sql    # Schéma complet + données initiales
├── public/
│   ├── index.php        # Point d'entrée unique
│   ├── .htaccess
│   └── assets/
│       ├── css/main.css
│       ├── js/main.js
│       └── uploads/
└── routes/
    └── web.php
```

## Rôles utilisateurs

| Rôle | Accès |
|------|-------|
| **Admin** | `/admin` - Gestion complète |
| **Formateur** | `/teacher` - Création de cours |
| **Étudiant** | `/student` - Apprentissage |

## Fonctionnalités

### ✅ Implémentées
- Authentification complète (login/register/logout/forgot password)
- 3 rôles : Admin, Formateur, Étudiant
- Catalogue de cours avec filtres et pagination
- Inscription aux cours gratuits
- Lecteur de cours avec progression
- Système de quiz (QCM avec correction automatique)
- Certificats automatiques à la complétion
- Dashboard Admin complet
- Gestion utilisateurs (activer/suspendre/supprimer)
- Validation des cours par l'admin
- Système de notifications
- Mode sombre
- Design responsive

### 🔧 Extensions possibles
- Envoi d'emails (PHPMailer)
- Upload vidéo (stockage local ou cloud)
- API REST complète
- Chat temps réel (WebSockets)
- Système de messagerie interne

## Paiement Stripe

Les cours payants utilisent **Stripe Checkout** (page de paiement hébergée par Stripe,
appelée via l'API HTTPS — aucune dépendance Composer requise).

### Configuration
1. Crée un compte gratuit sur https://dashboard.stripe.com
2. Récupère tes **clés de test** : https://dashboard.stripe.com/test/apikeys
3. Colle-les dans `config/stripe.php` (`secret_key` = `sk_test_...`, `publishable_key` = `pk_test_...`)

### Test
- Inscris-toi comme étudiant, ouvre un cours payant, clique **« Payer X € »**
- Carte de test Stripe : `4242 4242 4242 4242`, date future quelconque, CVC quelconque
- À la réussite, le paiement est vérifié **côté serveur** auprès de Stripe puis l'inscription est créée

### Fichiers concernés
- `config/stripe.php` — clés API
- `app/Core/Stripe.php` — client API (cURL)
- `app/Controllers/PaymentController.php` — checkout / vérification / annulation
- `app/Models/Payment.php` — accès table `payments`
- Routes : `/student/checkout/{courseId}`, `/student/payment/success`, `/student/payment/cancel`

> En production : configurer un webhook Stripe (`checkout.session.completed`) pour une fiabilité maximale.

## Sécurité

- Protection CSRF sur tous les formulaires POST
- Requêtes PDO préparées (anti SQL injection)
- Échappement XSS (`htmlspecialchars`)
- Hashage bcrypt des mots de passe
- Contrôle d'accès par rôle sur chaque route
- Headers de sécurité HTTP
- Cookies HttpOnly et SameSite
