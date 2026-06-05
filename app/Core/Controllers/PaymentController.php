<?php
// app/Controllers/PaymentController.php
// ============================================================
//  CONTRÔLEUR DE PAIEMENT (Stripe Checkout)
//  Gère le tunnel de paiement : création de la session Stripe,
//  confirmation après retour de Stripe, et annulation.
//  Accès réservé aux étudiants connectés (role_id ≤ 3).
// ============================================================

namespace App\Controllers;
use App\Core\{Controller, Auth, Session, Stripe};
use App\Models\{Course, Payment};

class PaymentController extends Controller
{
    public function __construct() { Auth::requireRole('student'); } // Seuls les utilisateurs connectés peuvent payer.

    // Démarre le paiement Stripe : crée une session Checkout et redirige l'étudiant vers Stripe.
    // URL : /student/checkout/{courseId} (GET)
    public function checkout(int $courseId): void
    {
        $courseModel = new Course();
        $course      = $courseModel->find($courseId);

        // Le cours doit exister et être publié.
        if (!$course || $course['status'] !== 'published') {
            Session::flash('error', 'Cours introuvable ou indisponible.');
            $this->redirect('/courses');
        }

        // Si l'étudiant est déjà inscrit, on l'envoie directement au cours.
        if ($courseModel->isEnrolled($courseId, Auth::id())) {
            $this->redirect("/student/learn/{$courseId}");
        }

        // Cours gratuit → inscription directe sans paiement.
        if ($course['price'] <= 0) {
            $courseModel->enroll($courseId, Auth::id());
            Session::flash('success', 'Inscription réussie ! Bon apprentissage.');
            $this->redirect("/student/learn/{$courseId}");
        }

        // Vérifie que les clés Stripe sont renseignées dans config/stripe.php.
        if (!Stripe::isConfigured()) {
            Session::flash('error', "Le paiement n'est pas encore configuré : ajoutez vos clés Stripe dans config/stripe.php.");
            $this->redirect("/courses/{$course['slug']}");
        }

        $user         = Auth::user();
        $paymentModel = new Payment();

        // Crée un enregistrement de paiement en base avec le statut 'pending' (en attente).
        $paymentId = $paymentModel->create([
            'student_id'     => Auth::id(),
            'course_id'      => $courseId,
            'amount'         => $course['price'],
            'currency'       => strtoupper(Stripe::currency()), // 'EUR' par défaut.
            'status'         => 'pending',
            'payment_method' => 'stripe',
        ]);

        $base = $this->baseUrl(); // URL de base du site (http://localhost ou https://...).

        try {
            // Crée la session Checkout sur les serveurs Stripe via l'API.
            $session = Stripe::createCheckoutSession([
                'mode'                => 'payment',
                'success_url'         => "$base/student/payment/success?session_id={CHECKOUT_SESSION_ID}", // URL de retour si succès.
                'cancel_url'          => "$base/student/payment/cancel?course=" . urlencode($course['slug']), // URL si annulation.
                'customer_email'      => $user['email'],         // Pré-remplit l'email sur la page Stripe.
                'client_reference_id' => (string)$paymentId,    // Référence interne pour retrouver le paiement.
                'metadata'            => [                       // Données supplémentaires stockées côté Stripe.
                    'payment_id' => $paymentId,
                    'course_id'  => $courseId,
                    'student_id' => Auth::id(),
                ],
                'line_items' => [[
                    'quantity'   => 1,
                    'price_data' => [
                        'currency'     => Stripe::currency(),
                        'unit_amount'  => (int) round($course['price'] * 100), // Stripe travaille en centimes (ex: 29.99€ → 2999).
                        'product_data' => ['name' => $course['title']],        // Nom affiché sur la page Stripe.
                    ],
                ]],
            ]);

            // Enregistre l'id de session Stripe pour pouvoir le vérifier au retour.
            $paymentModel->update($paymentId, ['transaction_id' => $session['id']]);
            $this->redirect($session['url']); // Redirige vers la page de paiement hébergée par Stripe.
        } catch (\Throwable $e) {
            // En cas d'erreur API Stripe, on marque le paiement comme échoué et on affiche l'erreur.
            $paymentModel->update($paymentId, ['status' => 'failed']);
            Session::flash('error', 'Erreur lors de la création du paiement : ' . $e->getMessage());
            $this->redirect("/courses/{$course['slug']}");
        }
    }

    // Gère le retour de Stripe après un paiement réussi.
    // URL : /student/payment/success?session_id=cs_xxx (GET)
    // Vérifie le statut côté serveur (côté Stripe) avant d'inscrire l'étudiant.
    public function success(): void
    {
        $sessionId = $_GET['session_id'] ?? '';
        if (!$sessionId) { $this->redirect('/student'); } // Pas d'id → tableau de bord.

        try {
            // Interroge l'API Stripe pour obtenir le statut réel de la session (anti-manipulation).
            $session = Stripe::retrieveSession($sessionId);
        } catch (\Throwable $e) {
            Session::flash('error', 'Impossible de vérifier le paiement : ' . $e->getMessage());
            $this->redirect('/student');
        }

        $paymentModel = new Payment();
        $payment      = $paymentModel->findByTransaction($sessionId); // Retrouve le paiement en base.

        // Sécurité : le paiement doit exister ET appartenir à l'utilisateur connecté.
        if (!$payment || (int)$payment['student_id'] !== Auth::id()) {
            Session::flash('error', 'Paiement introuvable.');
            $this->redirect('/student');
        }

        // Stripe confirme que le paiement est bien passé.
        if (($session['payment_status'] ?? '') === 'paid') {
            if ($payment['status'] !== 'completed') {
                // Marque le paiement comme complété en base.
                $paymentModel->update($payment['id'], [
                    'status'  => 'completed',
                    'paid_at' => date('Y-m-d H:i:s'), // Date/heure de confirmation.
                ]);
                // Inscrit l'étudiant au cours (maintenant que le paiement est confirmé).
                (new Course())->enroll((int)$payment['course_id'], Auth::id());
            }
            Session::flash('success', 'Paiement réussi ! Vous êtes inscrit au cours. 🎉');
            $this->redirect("/student/learn/{$payment['course_id']}"); // Vers le lecteur du cours.
        }

        // Le paiement n'est pas 'paid' (ex: en attente, échoué) → on renvoie au tableau de bord.
        Session::flash('info', "Le paiement n'a pas été finalisé.");
        $this->redirect('/student');
    }

    // Gère le retour de Stripe si l'étudiant a cliqué "Annuler" sur la page de paiement.
    // URL : /student/payment/cancel?course={slug} (GET)
    public function cancel(): void
    {
        $slug = $_GET['course'] ?? '';
        Session::flash('info', 'Paiement annulé.');
        $this->redirect($slug ? "/courses/$slug" : '/courses'); // Retour au détail du cours ou au catalogue.
    }

    // Renvoie l'URL de base du site (schéma + domaine) pour construire les URLs de retour Stripe.
    private function baseUrl(): string
    {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        return $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
    }
}
