<?php
// config/stripe.example.php
//
// MODÈLE de configuration Stripe.
// 1. Copie ce fichier en "config/stripe.php"
// 2. Remplace les valeurs par TES clés (https://dashboard.stripe.com/test/apikeys)
//
// ⚠️ Ne JAMAIS commiter config/stripe.php (il est ignoré par .gitignore).

return [
    'secret_key'      => 'sk_test_REMPLACE_PAR_TA_CLE_SECRETE',
    'publishable_key' => 'pk_test_REMPLACE_PAR_TA_CLE_PUBLIABLE',
    'currency'        => 'eur',
    // 'webhook_secret' => 'whsec_...', // optionnel (production)
];
