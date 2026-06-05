# 🎓 EduPlatform — Support de soutenance

> Contenu prêt à copier dans Canva, slide par slide.
> Projet : plateforme e-learning développée en PHP 8 (architecture MVC).

---

## SLIDE 1 — Page de garde

**EduPlatform**
*Plateforme de formation en ligne*

- Nom & prénom : Trésor Otogo
- Formation / École : *(à compléter)*
- Encadrant : *(à compléter)*
- Date : Mai 2026

---

## SLIDE 2 — Introduction

> Le e-learning représente aujourd'hui un marché mondial de plus de 250 milliards $, accéléré par la digitalisation de la formation depuis 2020.

**Contexte**
L'accès au savoir se fait de plus en plus en ligne. Les apprenants veulent se former à leur rythme, depuis n'importe quel appareil.

**Problématique**
Comment concevoir une plateforme e-learning complète, sécurisée et accessible, permettant à des formateurs de publier des cours et à des étudiants d'apprendre et d'être certifiés ?

**Objectif du projet**
Développer **EduPlatform**, une application web full-stack permettant :
- la gestion de cours (texte, vidéo, documents, quiz) ;
- le suivi de progression et la délivrance de certificats ;
- la vente de cours payants via Stripe ;
- l'administration complète de la plateforme.

---

## SLIDE 3 — Plan de la présentation

1. Introduction
2. QQOQCCP
3. Cahier des charges
   - Planification (diagramme de GANTT)
   - Benchmark
   - Persona
   - Charte graphique
   - Arborescence
4. Diagramme de cas d'utilisation (Use Case)
5. Modélisation des données (MCD / MLD)
6. Conception technique (Zoning, Wireframe, Maquettes desktop & mobile)
7. Méthode de gestion de projet
8. Démonstration & Conclusion

---

## SLIDE 4 — QQOQCCP

La méthode QQOQCCP cadre le projet en 7 questions :

| Question | Réponse |
|----------|---------|
| **Quoi ?** | Une plateforme e-learning web (catalogue de cours, apprentissage, quiz, certificats, paiement). |
| **Qui ?** | 3 profils : l'Administrateur, le Formateur, l'Étudiant. Concepteur/développeur : Trésor Otogo. |
| **Où ?** | Application web accessible depuis un navigateur (desktop & mobile), hébergée sur un serveur Apache/MySQL. |
| **Quand ?** | Projet réalisé sur ~6 semaines (mars → mai 2026). |
| **Comment ?** | Développement en PHP 8 (POO, architecture MVC), MySQL, HTML/CSS/JS, paiement via Stripe Checkout. |
| **Combien ?** | Coût de développement (temps étudiant) ; coûts d'exploitation : hébergement + commission Stripe (~1,5 % + 0,25 €/transaction). |
| **Pourquoi ?** | Démocratiser l'accès à la formation et offrir aux formateurs un canal de diffusion et de monétisation de leur savoir. |

---

## SLIDE 5 — Cahier des charges : Planification (GANTT)

**Découpage en 6 grandes phases (≈ 6 semaines)**

| Phase | Tâches | S1 | S2 | S3 | S4 | S5 | S6 |
|-------|--------|----|----|----|----|----|----|
| 1. Cadrage | QQOQCCP, cahier des charges, benchmark | ██ | | | | | |
| 2. Conception | Personas, arborescence, MCD/MLD, use case | ░█ | ██ | | | | |
| 3. Design (UX/UI) | Zoning, wireframes, charte graphique, maquettes | | ░█ | ██ | | | |
| 4. Développement back | Base de données, MVC, auth, rôles | | | ░█ | ██ | █░ | |
| 5. Développement front | Vues, responsive, quiz, paiement Stripe | | | | ░█ | ██ | █░ |
| 6. Tests & livraison | Tests, corrections, documentation, soutenance | | | | | ░█ | ██ |

> Astuce Canva : reproduire ce tableau sous forme de barres horizontales colorées (une couleur par phase) sur une frise de 6 semaines.

---

## SLIDE 6 — Cahier des charges : Benchmark

Analyse comparative des plateformes existantes :

| Plateforme | Points forts | Limites | Ce qu'on retient |
|------------|--------------|---------|------------------|
| **Udemy** | Catalogue immense, achat à l'unité | Qualité inégale, pas d'abonnement | Achat de cours à l'unité (Stripe) |
| **Coursera** | Certifications reconnues, partenariats universités | Cher, orienté diplôme | Système de certificats |
| **OpenClassrooms** | Parcours structurés, en français | Modèle abonnement coûteux | Parcours par chapitres/leçons |
| **YouTube** | Gratuit, vidéo facile | Pas de suivi ni de certificat | Lecteur vidéo + progression |

**Positionnement d'EduPlatform**
Une plateforme **simple, en français**, combinant le meilleur : achat à l'unité, contenu structuré (chapitres → leçons), quiz auto-corrigés, suivi de progression et certificat automatique.

---

## SLIDE 7 — Cahier des charges : Personas

**👨‍🎓 Persona 1 — L'Étudiant : « Lucas, 22 ans »**
- Étudiant en informatique, veut monter en compétences.
- Besoin : apprendre à son rythme, sur mobile, suivre sa progression, obtenir un certificat.
- Frustration : cours trop chers ou mal structurés.

**👩‍🏫 Persona 2 — Le Formateur : « Sophie, 35 ans »**
- Développeuse expérimentée, veut transmettre et générer un revenu.
- Besoin : publier facilement ses cours (chapitres, vidéos, quiz), être payée.
- Frustration : plateformes qui prennent de grosses commissions.

**🛠️ Persona 3 — L'Administrateur : « Karim, 40 ans »**
- Gère la plateforme.
- Besoin : valider les cours, gérer les utilisateurs et catégories, suivre les statistiques.
- Frustration : manque d'outils de modération centralisés.

---

## SLIDE 8 — Cahier des charges : Charte graphique

**🎨 Couleurs**
| Rôle | Couleur | Code |
|------|---------|------|
| Primaire (bleu) | 🔵 | `#2563EB` |
| Secondaire (violet) | 🟣 | `#7C3AED` |
| Accent (cyan) | 🟦 | `#06B6D4` |
| Succès (vert) | 🟢 | `#10B981` |
| Alerte (orange) | 🟠 | `#F59E0B` |
| Erreur (rouge) | 🔴 | `#EF4444` |
| Texte | ⚫ | `#1E293B` |
| Fond clair | ⚪ | `#F8FAFC` |

**🔤 Typographie**
- Titres & texte : **Plus Jakarta Sans** (sans-serif moderne)
- Code / mono : **JetBrains Mono**

**🧩 Composants & UI**
- Coins arrondis (rayon 12 px), ombres douces.
- **Mode clair / mode sombre** intégré.
- Design responsive (mobile-first).

---

## SLIDE 9 — Cahier des charges : Arborescence

```
EduPlatform
│
├── Accueil (/)
├── Catalogue des cours (/courses)
│   └── Détail d'un cours (/courses/{slug})
│
├── Authentification
│   ├── Connexion
│   ├── Inscription
│   └── Mot de passe oublié
│
├── Espace Étudiant (/student)
│   ├── Tableau de bord
│   ├── Mes cours
│   ├── Lecteur de cours (progression)
│   ├── Quiz
│   ├── Paiement (Stripe)
│   └── Mes certificats
│
├── Espace Formateur (/teacher)
│   ├── Tableau de bord
│   ├── Créer / éditer un cours
│   └── Gérer chapitres & leçons
│
└── Espace Admin (/admin)
    ├── Tableau de bord (statistiques)
    ├── Gestion des utilisateurs
    ├── Gestion des cours (validation + CRUD complet)
    └── Gestion des catégories
```

---

## SLIDE 10 — Diagramme de cas d'utilisation (Use Case)

**Acteurs : Visiteur, Étudiant, Formateur, Administrateur**

**👤 Visiteur**
- Consulter le catalogue / le détail d'un cours
- S'inscrire / se connecter

**🎓 Étudiant** *(hérite du Visiteur)*
- S'inscrire à un cours (gratuit) / Payer un cours (Stripe)
- Suivre une leçon & marquer sa progression
- Passer un quiz
- Obtenir un certificat
- Consulter ses cours / certificats

**👩‍🏫 Formateur**
- Créer / modifier un cours
- Ajouter chapitres, leçons, vidéos, documents, quiz
- Suivre ses statistiques

**🛠️ Administrateur**
- Gérer les utilisateurs (activer / suspendre / supprimer)
- Valider / refuser les cours
- Gérer les catégories
- Consulter les statistiques globales

> Sur Canva : un grand cadre « Système EduPlatform » contenant les ellipses (cas d'usage), les acteurs en stickman autour, reliés par des traits. Relations `<<include>>` : « Payer un cours » include « Se connecter ».

---

## SLIDE 11 — MCD (Modèle Conceptuel de Données)

**Entités principales et leurs relations :**

- **ROLE** (1) ──< possède >── (N) **UTILISATEUR**
- **UTILISATEUR** *(formateur)* (1) ──< crée >── (N) **COURS**
- **CATEGORIE** (1) ──< classe >── (N) **COURS**
- **COURS** (1) ──< contient >── (N) **CHAPITRE**
- **CHAPITRE** (1) ──< contient >── (N) **LEÇON**
- **LEÇON** (1) ──< possède >── (0,1) **VIDEO**
- **LEÇON** (1) ──< possède >── (N) **DOCUMENT**
- **LEÇON** (1) ──< est >── (0,1) **QUIZ**
- **QUIZ** (1) ──< comporte >── (N) **QUESTION** (1) ──< propose >── (N) **REPONSE**
- **UTILISATEUR** *(étudiant)* (N) ──< INSCRIPTION >── (N) **COURS**
- **INSCRIPTION** (1) ──< suit >── (N) **PROGRESSION_LEÇON**
- **UTILISATEUR** (N) ──< PASSE / quiz_results >── (N) **QUIZ**
- **UTILISATEUR** (N) ──< OBTIENT / certificat >── (N) **COURS**
- **UTILISATEUR** (N) ──< PAIE / payment >── (N) **COURS**
- **UTILISATEUR** (N) ──< NOTE / rating >── (N) **COURS**
- **UTILISATEUR** (1) ──< reçoit >── (N) **NOTIFICATION**
- **UTILISATEUR** (1) ──< envoie/reçoit >── (N) **MESSAGE**

**Entité centrale : UTILISATEUR** (clé de voûte reliée à presque toutes les autres via son rôle).

---

## SLIDE 12 — MLD (Modèle Logique de Données)

> Clés primaires soulignées (**PK**), clés étrangères en italique (**FK**). 15 tables.

```
roles (id, name, description, created_at)

users (id, #role_id, first_name, last_name, email, password,
       avatar, bio, phone, is_active, is_verified, last_login, ...)

categories (id, name, slug, description, icon, color, #parent_id, sort_order)

courses (id, #teacher_id, #category_id, title, slug, description,
         price, discount_price, level, status, rating_avg, ...)

chapters (id, #course_id, title, description, sort_order, is_free)

lessons (id, #chapter_id, title, content, type, duration_minutes, sort_order)

videos (id, #lesson_id, file_path, url, duration_seconds, thumbnail)

documents (id, #lesson_id, title, file_path, file_size, file_type)

enrollments (id, #student_id, #course_id, progress_percent, completed_at, #last_lesson_id)

lesson_progress (id, #enrollment_id, #lesson_id, is_completed, watch_time_seconds)

quizzes (id, #lesson_id, title, time_limit_minutes, passing_score, attempts_allowed)

questions (id, #quiz_id, question_text, question_type, points, explanation)

answers (id, #question_id, answer_text, is_correct, sort_order)

quiz_results (id, #student_id, #quiz_id, score, earned_points, passed, answers_data)

certificates (id, #student_id, #course_id, certificate_number, issued_at)

payments (id, #student_id, #course_id, amount, currency, status, transaction_id, paid_at)

ratings (id, #student_id, #course_id, rating, review)

notifications (id, #user_id, title, message, type, is_read, link)

messages (id, #sender_id, #receiver_id, subject, body, is_read, #parent_id)
```

`#` = clé étrangère. Toutes les relations utilisent `ON DELETE CASCADE` (sauf rôles : `RESTRICT`).

---

## SLIDE 13 — Conception technique : Zoning

**Structure des grandes zones d'une page type (desktop) :**

```
┌─────────────────────────────────────────────┐
│  HEADER : logo | menu | recherche | profil    │  ← navigation
├─────────────────────────────────────────────┤
│                                               │
│   ZONE HÉROS / BANNIÈRE (titre + CTA)         │  ← accroche
│                                               │
├──────────────┬────────────────────────────────┤
│  SIDEBAR /   │   ZONE DE CONTENU PRINCIPAL     │
│  FILTRES     │   (grille de cours / leçon)     │  ← contenu
│              │                                  │
├──────────────┴────────────────────────────────┤
│  FOOTER : liens | réseaux | mentions légales   │  ← pied de page
└─────────────────────────────────────────────┘
```

Le zoning définit **l'emplacement des blocs** avant tout détail graphique.

---

## SLIDE 14 — Conception technique : Wireframe

**Wireframe = maquette fil de fer (en niveaux de gris, sans couleur ni image définitive).**

Pages clés à présenter en wireframe :
- **Accueil** : héros + cours populaires + catégories.
- **Catalogue** : barre de filtres + grille de cartes de cours + pagination.
- **Détail cours** : vidéo de présentation, description, programme (chapitres), prix + bouton « S'inscrire / Payer ».
- **Lecteur de cours** : sommaire latéral (chapitres/leçons) + zone vidéo/texte + barre de progression.
- **Tableau de bord** : cartes de statistiques + listes.

> Sur Canva : utiliser des rectangles gris, des lignes pour le texte (placeholder) et des croix pour les images.

---

## SLIDE 15 — Conception technique : Maquettes (Desktop & Mobile)

**Maquette = wireframe + charte graphique (couleurs, typo, images, composants réels).**

**🖥️ Version Desktop**
- Navigation horizontale complète.
- Grille de cours sur 3-4 colonnes.
- Lecteur de cours : sommaire à gauche + contenu à droite.

**📱 Version Mobile (responsive / mobile-first)**
- Menu « hamburger » repliable.
- Cartes de cours empilées sur 1 colonne.
- Sommaire du cours en accordéon dépliable.
- Boutons et zones tactiles agrandis.

> Présenter une capture desktop et une capture mobile **côte à côte** pour montrer le responsive. Mode clair + mode sombre en bonus.

---

## SLIDE 16 — Méthode de gestion de projet

**Méthode retenue : Agile — Tableau Kanban**

**Pourquoi pas le cycle en cascade (Waterfall) ?**
- Cascade = phases figées et séquentielles, peu de retours en arrière → risqué pour un projet exploratoire et solo.

**Pourquoi Kanban ?**
- Visualisation claire du flux de travail.
- Adaptabilité : on ajuste les priorités au fil de l'eau.
- Limite le travail en cours → on termine avant de commencer autre chose.

**Tableau Kanban du projet**
```
┌──────────────┬──────────────┬──────────────┬──────────────┐
│   À FAIRE    │  EN COURS     │   À TESTER    │   TERMINÉ     │
├──────────────┼──────────────┼──────────────┼──────────────┤
│ Messagerie   │ Paiement     │ Quiz          │ Auth + rôles  │
│ Notifs email │ Stripe       │ Certificats   │ Catalogue     │
│ ...          │ ...          │ ...           │ MCD / MLD     │
└──────────────┴──────────────┴──────────────┴──────────────┘
```
*(Outils possibles : Trello, GitHub Projects, Notion.)*

---

## SLIDE 17 — Stack technique (slide bonus)

- **Back-end** : PHP 8 (POO), architecture **MVC** maison (Router, Controller, Model, Database PDO).
- **Front-end** : HTML5, CSS3 (variables, responsive), JavaScript ES6 + AJAX.
- **Base de données** : MySQL (15 tables, PDO préparées).
- **Paiement** : Stripe Checkout (API HTTPS, vérification serveur).
- **Sécurité** : CSRF, hashage bcrypt, échappement XSS, contrôle d'accès par rôle, cookies HttpOnly/SameSite.
- **Serveur** : Apache (VirtualHost, mod_rewrite).

---

## SLIDE 18 — Programmation Orientée Objet (POO)

**EduPlatform est entièrement construit sur les 4 piliers de la POO.**

---

**1. Encapsulation** — chaque classe cache son fonctionnement interne.
- Les méthodes sensibles sont `private` ou `protected` (ex : `Database::__construct()`, `uploadFile()`, `createSlug()`).
- L'accès à la BDD ne se fait que via `Database::getInstance()` → jamais directement.

**2. Héritage** — évite la répétition de code.
```
Controller (abstract)   ←  AuthController
                        ←  HomeController
                        ←  StudentController
                        ←  TeacherController
                        ←  AdminController

Model (abstract)        ←  User
                        ←  Course
                        ←  Payment
                        ←  Quiz
```
Tous les contrôleurs héritent de `view()`, `json()`, `redirect()`, `uploadFile()`…  
Tous les modèles héritent de `find()`, `create()`, `update()`, `delete()`, `paginate()`…

**3. Abstraction** — les classes abstraites imposent une structure sans s'instancier.
- `abstract class Controller` → on ne crée jamais un `Controller`, seulement ses enfants.
- `abstract class Model` → idem ; chaque sous-classe déclare juste `$table`.

**4. Patron de conception — Singleton**
```php
// Une seule connexion PDO partagée dans toute l'application.
Database::getInstance(); // crée au 1er appel, réutilise ensuite.
```

**Méthodes statiques** (`Auth`, `Session`) — accessibles sans instanciation, comme des utilitaires globaux :
```php
Auth::check()        // l'utilisateur est-il connecté ?
Auth::requireRole('admin')  // bloque si rôle insuffisant
Session::flash('success', 'Cours créé !')
```

---

## SLIDE 19 — Sécurité

**6 niveaux de protection mis en place.**

---

**1. Injection SQL → PDO Requêtes Préparées**
```php
// ✅ Sécurisé : la valeur n'est jamais concaténée dans la requête.
$db->fetch("SELECT * FROM users WHERE email = ?", [$email]);
```
Toutes les requêtes utilisent `?` comme paramètres → aucune injection possible.

**2. XSS (Cross-Site Scripting) → échappement systématique**
```php
htmlspecialchars($valeur)   // dans les vues : neutralise < > " ' &
$this->sanitize($input)     // dans les contrôleurs : nettoie avant stockage
```

**3. CSRF (Cross-Site Request Forgery) → jeton de formulaire**
- Un token aléatoire (`bin2hex(random_bytes(32))`) est généré en session.
- Chaque formulaire `POST` l'envoie dans un champ caché `_csrf`.
- Le serveur vérifie via `hash_equals()` (comparaison en temps constant → anti-timing attack).

**4. Mots de passe → bcrypt**
```php
password_hash($mdp, PASSWORD_BCRYPT, ['cost' => 12])  // stockage
password_verify($mdp, $hash)                           // vérification
```
Jamais stockés en clair. Cost 12 = environ 300 ms → résistant aux attaques brute-force.

**5. Sessions sécurisées**
- Cookie `HttpOnly` (inaccessible au JS) + `SameSite=Strict` (anti-CSRF) + `Secure` (HTTPS).
- `session_regenerate_id(true)` après connexion → anti-fixation de session.

**6. Contrôle d'accès par rôle (RBAC)**
```php
Auth::requireRole('admin');   // en-tête de chaque contrôleur protégé
// role_id 1 = admin, 2 = teacher, 3 = student
// Un étudiant ne peut jamais accéder à /admin ou /teacher.
```

**En-têtes HTTP de sécurité** (envoyés sur chaque page) :
| En-tête | Rôle |
|---------|------|
| `X-Content-Type-Options: nosniff` | Empêche le navigateur de deviner le type des fichiers |
| `X-Frame-Options: SAMEORIGIN` | Bloque l'affichage dans une iframe externe (anti-clickjacking) |
| `X-XSS-Protection: 1; mode=block` | Active le filtre XSS du navigateur |
| `Referrer-Policy: strict-origin-when-cross-origin` | Limite les infos de provenance |

**Upload de fichiers** : extensions en liste blanche (`jpg`, `png`, `mp4`, `pdf`…), noms de fichiers rendus uniques (`uniqid() + time()`), stockage hors racine publique.

**Paiement Stripe** : le statut du paiement est **toujours vérifié côté serveur** (`Stripe::retrieveSession()`) avant d'inscrire l'étudiant — jamais sur la seule parole du navigateur.

---

## SLIDE 20 — Mise en ligne

**Déployer EduPlatform sur un hébergement web.**

---

**Prérequis serveur**
- PHP 8.0+ avec extensions : `pdo_mysql`, `mbstring`, `curl`, `fileinfo`
- MySQL 5.7+ (ou MariaDB 10.4+)
- Apache avec `mod_rewrite` activé (pour les URLs propres)

**Hébergeurs compatibles recommandés**
| Hébergeur | Type | Prix indicatif |
|-----------|------|----------------|
| **OVH** (perso Hosting) | Mutualisé | ~3 €/mois |
| **Infomaniak** | Mutualisé | ~5 €/mois |
| **Hostinger** | Mutualisé | ~2 €/mois |
| **DigitalOcean / Contabo** | VPS | ~5–10 €/mois |

---

**Étapes de déploiement**

**① Transférer les fichiers**
```bash
# Via FTP (FileZilla) ou Git sur le serveur :
git clone https://github.com/mon-repo/elearning.git /var/www/html/elearning
```

**② Créer la base de données**
- Créer une BDD `elearning` dans phpMyAdmin (hébergeur) ou MySQL CLI.
- Importer le fichier `database/elearning.sql`.

**③ Configurer l'application**
```php
// config/database.php
'host'     => 'localhost',
'dbname'   => 'elearning',   // nom de la BDD sur l'hébergeur
'username' => 'user_prod',   // identifiant MySQL fourni par l'hébergeur
'password' => 'MotDePasseFort!',
```

```php
// config/stripe.php — remplacer les clés de TEST par les clés de PRODUCTION
'secret_key'      => 'sk_live_...',
'publishable_key' => 'pk_live_...',
```

**④ Configurer Apache (VirtualHost)**
```apache
<VirtualHost *:80>
    ServerName eduplatform.com
    DocumentRoot /var/www/html/elearning/public
    <Directory /var/www/html/elearning/public>
        AllowOverride All   <!-- active le .htaccess et mod_rewrite -->
    </Directory>
</VirtualHost>
```
> Le `DocumentRoot` pointe sur `/public` : tout le code PHP reste inaccessible de l'extérieur.

**⑤ SSL / HTTPS (gratuit avec Let's Encrypt)**
```bash
sudo certbot --apache -d eduplatform.com
```
Le certificat est renouvelé automatiquement tous les 90 jours.

**⑥ Droits sur le dossier uploads**
```bash
chmod -R 755 public/assets/uploads/
chown -R www-data:www-data public/assets/uploads/
```

---

**Checklist avant mise en production**
- [ ] Désactiver l'affichage des erreurs PHP (`display_errors = Off` dans php.ini)
- [ ] HTTPS activé (certificat SSL)
- [ ] Clés Stripe de production renseignées
- [ ] Mot de passe MySQL fort (pas `root` / vide)
- [ ] Sauvegardes automatiques de la BDD configurées

---

## SLIDE 21 — Démonstration & Conclusion

**🎬 Démonstration live**
1. Parcours visiteur → inscription étudiant.
2. Achat d'un cours payant (carte de test Stripe `4242 4242 4242 4242`).
3. Suivi d'une leçon + quiz + certificat.
4. Côté formateur : création d'un cours.
5. Côté admin : validation du cours + statistiques.

**✅ Bilan**
- Objectifs atteints : plateforme fonctionnelle, sécurisée, responsive.
- Compétences mobilisées : POO, MVC, modélisation BDD, UX/UI, intégration API.

**🚀 Perspectives**
- Envoi d'emails (PHPMailer), upload vidéo cloud, API REST, chat temps réel, application mobile.

**Merci de votre attention — Questions ?**
