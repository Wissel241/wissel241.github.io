<?php
// routes/web.php
// ============================================================
//  TABLE DES ROUTES
//  Associe chaque URL (+ méthode HTTP) à une action de contrôleur.
//  Syntaxe : $router->methode('chemin', 'Contrôleur@méthode');
//  {xxx} = partie variable de l'URL, passée en paramètre à la méthode.
// ============================================================

/** @var \App\Core\Router $router */ // Indique à l'éditeur que $router est un Router (vient de index.php).

// --- Pages publiques (accessibles sans connexion) ---
$router->get('/', 'HomeController@index');                       // Page d'accueil.
$router->get('/courses', 'HomeController@courses');              // Catalogue des formations.
$router->get('/courses/{slug}', 'HomeController@courseDetail');  // Détail d'un cours (slug = nom dans l'URL).

// --- Authentification (connexion / inscription / mot de passe oublié) ---
$router->get('/auth/login', 'AuthController@loginForm');         // Affiche le formulaire de connexion.
$router->post('/auth/login', 'AuthController@login');            // Traite la connexion (envoi du formulaire).
$router->get('/auth/register', 'AuthController@registerForm');   // Affiche le formulaire d'inscription.
$router->post('/auth/register', 'AuthController@register');      // Traite l'inscription.
$router->get('/auth/logout', 'AuthController@logout');           // Déconnexion.
$router->get('/auth/forgot', 'AuthController@forgotForm');       // Affiche le formulaire "mot de passe oublié".
$router->post('/auth/forgot', 'AuthController@forgot');          // Traite la demande de réinitialisation.

// --- Espace étudiant (réservé au rôle "student") ---
$router->get('/student', 'StudentController@dashboard');               // Tableau de bord étudiant.
$router->get('/student/courses', 'StudentController@myCourses');       // Liste de ses cours.
$router->get('/student/learn/{courseId}', 'StudentController@learn');  // Lecteur de cours (suivre une leçon).
$router->post('/student/mark-lesson', 'StudentController@markLesson'); // Marque une leçon comme terminée (AJAX).
$router->get('/student/certificates', 'StudentController@certificates'); // Ses certificats.
$router->get('/student/enroll/{courseId}', 'StudentController@enroll');   // Inscription à un cours.
$router->get('/student/quiz/{quizId}', 'StudentController@quiz');         // Page d'un quiz.
$router->post('/student/quiz/submit', 'StudentController@submitQuiz');    // Soumission des réponses du quiz (AJAX).

// --- Paiement (Stripe Checkout) ---
$router->get('/student/checkout/{courseId}', 'PaymentController@checkout'); // Démarre le paiement d'un cours.
$router->get('/student/payment/success', 'PaymentController@success');      // Retour après paiement réussi.
$router->get('/student/payment/cancel', 'PaymentController@cancel');        // Retour si paiement annulé.

// --- Espace formateur (réservé au rôle "teacher") ---
$router->get('/teacher', 'TeacherController@dashboard');                       // Tableau de bord formateur.
$router->get('/teacher/course/create', 'TeacherController@createCourse');      // Formulaire de création de cours.
$router->post('/teacher/course/store', 'TeacherController@storeCourse');       // Enregistre le nouveau cours.
$router->get('/teacher/course/{id}/edit', 'TeacherController@editCourse');     // Édition d'un de ses cours.
$router->post('/teacher/course/{id}/update', 'TeacherController@updateCourse'); // Met à jour le cours.
$router->post('/teacher/chapter/{courseId}/add', 'TeacherController@addChapter'); // Ajoute un chapitre.
$router->post('/teacher/lesson/{chapterId}/add', 'TeacherController@addLesson');  // Ajoute une leçon.

// --- Espace admin (réservé au rôle "admin") ---
$router->get('/admin', 'AdminController@dashboard');                       // Tableau de bord admin (statistiques).
$router->get('/admin/users', 'AdminController@users');                     // Liste des utilisateurs.
$router->post('/admin/users/{id}/toggle', 'AdminController@toggleUser');    // Active/suspend un utilisateur (AJAX).
$router->post('/admin/users/{id}/delete', 'AdminController@deleteUser');    // Supprime un utilisateur (AJAX).
$router->get('/admin/courses', 'AdminController@courses');                  // Liste de tous les cours.
$router->post('/admin/courses/{id}/approve', 'AdminController@approveCourse'); // Approuve/refuse un cours (AJAX).

// --- Admin : gestion complète des cours (CRUD + médias) ---
$router->get('/admin/courses/create', 'AdminController@createCourse');      // Formulaire de création.
$router->post('/admin/courses/store', 'AdminController@storeCourse');       // Enregistre le cours.
$router->get('/admin/courses/{id}/edit', 'AdminController@editCourse');     // Éditeur riche (contenu + médias).
$router->post('/admin/courses/{id}/update', 'AdminController@updateCourse'); // Met à jour les infos du cours.
$router->post('/admin/courses/{id}/delete', 'AdminController@deleteCourse'); // Supprime le cours (cascade).
$router->post('/admin/courses/{courseId}/chapter/add', 'AdminController@addChapter'); // Ajoute un chapitre.
$router->post('/admin/chapter/{id}/delete', 'AdminController@deleteChapter');         // Supprime un chapitre.
$router->post('/admin/chapter/{chapterId}/lesson/add', 'AdminController@addLesson');  // Ajoute une leçon.
$router->post('/admin/lesson/{id}/update', 'AdminController@updateLesson');           // Modifie une leçon.
$router->post('/admin/lesson/{id}/delete', 'AdminController@deleteLesson');           // Supprime une leçon.
$router->post('/admin/lesson/{id}/video', 'AdminController@uploadVideo');             // Ajoute/remplace la vidéo d'une leçon.
$router->post('/admin/video/{id}/delete', 'AdminController@deleteVideo');             // Supprime une vidéo.
$router->post('/admin/lesson/{id}/document', 'AdminController@uploadDocument');       // Ajoute un document/image à une leçon.
$router->post('/admin/document/{id}/delete', 'AdminController@deleteDocument');       // Supprime un document.
$router->get('/admin/categories', 'AdminController@categories');            // Liste des catégories.
$router->post('/admin/categories/store', 'AdminController@storeCategory');  // Crée une catégorie (AJAX).

// --- Redirection intelligente vers le bon tableau de bord selon le rôle ---
$router->get('/dashboard', 'HomeController@dashboardRedirect');
