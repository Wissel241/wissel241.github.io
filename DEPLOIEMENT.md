# 🚀 Déploiement d'EduPlatform sur InfinityFree

Guide pour mettre le site **réellement en ligne** (accessible par tout visiteur).

---

## PHASE 1 — Créer le compte et l'hébergement

1. Va sur **https://infinityfree.com** → clique **« Sign Up »** (gratuit, sans carte bancaire).
2. Crée ton compte (email + mot de passe) et confirme via l'email reçu.
3. Une fois connecté : **« Create Account »** (ou « New Hosting Account »).
4. Choisis un **sous-domaine gratuit**, ex : `eduplatform.infinityfreeapp.com`
   *(ou un autre si celui-ci est pris : `eduplateform`, `eduplatform-ot`…)*
5. Valide. La création prend quelques minutes.

➡️ À la fin, tu as accès au **panneau de contrôle (Control Panel)**.

---

## PHASE 2 — Créer la base de données MySQL

1. Dans le Control Panel → section **« MySQL Databases ».**
2. Crée une base, ex. nom : `elearning`.
3. **Note bien ces 4 infos** (affichées par InfinityFree) :
   - **MySQL Host** (ex. `sql123.infinityfree.com`)
   - **Database name** (ex. `if0_3xxxxxxx_elearning`)
   - **Username** (ex. `if0_3xxxxxxx`)
   - **Password** (celui de ton compte InfinityFree)

---

## PHASE 3 — Importer les tables

1. Toujours dans le panel → ouvre **phpMyAdmin** (à côté de ta base).
2. Sélectionne ta base à gauche.
3. Onglet **« Importer »** → **Choisir un fichier** → sélectionne
   **`database/elearning-deploy.sql`** (version spéciale hébergement).
4. Clique **« Exécuter / Go »**. → Les 15 tables se créent. ✅

---

## PHASE 4 — Configurer la connexion

Édite **`config/database.php`** avec les infos de la PHASE 2 :

```php
return [
    'host'     => 'sql123.infinityfree.com',     // ← MySQL Host
    'dbname'   => 'if0_3xxxxxxx_elearning',       // ← Database name
    'username' => 'if0_3xxxxxxx',                 // ← Username
    'password' => 'TON_MOT_DE_PASSE',             // ← Password
    'charset'  => 'utf8mb4',
    'options'  => [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]
];
```

---

## PHASE 5 — Transférer les fichiers (FTP)

1. Récupère tes infos **FTP** dans le panel (section « FTP Accounts ») :
   - FTP Host, FTP Username, FTP Password.
2. Installe **FileZilla** (https://filezilla-project.org) — client FTP gratuit.
3. Connecte-toi avec les infos FTP.
4. À droite (serveur), ouvre le dossier **`htdocs`**.
5. Supprime le fichier par défaut s'il y en a un (`index2.html`).
6. **Glisse TOUT le contenu** du dossier `C:\xampp\htdocs\elearning\`
   (app, config, public, routes, database, **et le `.htaccess` racine**)
   dans **`htdocs`**.
   ⚠️ Inclure le fichier **`.htaccess`** (active l'affichage des fichiers cachés dans FileZilla : menu *Serveur → Forcer l'affichage des fichiers cachés*).

---

## PHASE 6 — Tester 🎉

Ouvre ton URL : **https://eduplatform.infinityfreeapp.com**

- La page d'accueil doit s'afficher.
- Connecte-toi avec : `admin@elearning.com` / `password`.

> ⚠️ **HTTPS / Stripe** : le paiement nécessitera de remettre tes clés
> dans `config/stripe.php` sur le serveur (non transféré pour sécurité).

---

## 🛠️ En cas de souci
- **Erreur de base** → revérifie les 4 infos de `config/database.php`.
- **Page blanche / liens cassés** → vérifie que le **`.htaccess` racine** est bien dans `htdocs`.
- **« Directory listing »** → le `.htaccess` racine n'a pas été envoyé.
