<?php
// app/Models/Payment.php
// ============================================================
//  MODÈLE PAIEMENT
//  Gère la table "payments" qui enregistre chaque transaction Stripe.
//  Un paiement passe par les statuts : pending → completed (ou failed).
// ============================================================

namespace App\Models;
use App\Core\Model;

class Payment extends Model
{
    protected string $table = 'payments'; // Nom de la table en base de données.

    // Cherche un paiement par l'identifiant de session Stripe (transaction_id).
    // Utilisé après le retour de Stripe pour retrouver le paiement et confirmer l'inscription.
    public function findByTransaction(string $transactionId): ?array
    {
        return $this->db->fetch(
            "SELECT * FROM payments WHERE transaction_id = ?",
            [$transactionId]
        );
    }
}
