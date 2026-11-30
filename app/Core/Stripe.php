<?php
// app/Core/Stripe.php

namespace App\Core;

/**
 * Client Stripe minimaliste basé sur l'API HTTPS (cURL) — sans dépendance Composer.
 * Couvre la création et la récupération de sessions Stripe Checkout.
 */
class Stripe
{
    private static ?array $config = null;

    private static function config(): array
    {
        if (self::$config === null) {
            // En production (Railway) : variables d'environnement STRIPE_* ; en local : config/stripe.php.
            $file = BASE_PATH . '/config/stripe.php';
            $config = file_exists($file) ? require $file : [];
            if (getenv('STRIPE_SECRET_KEY'))      $config['secret_key']      = getenv('STRIPE_SECRET_KEY');
            if (getenv('STRIPE_PUBLISHABLE_KEY')) $config['publishable_key'] = getenv('STRIPE_PUBLISHABLE_KEY');
            if (getenv('STRIPE_WEBHOOK_SECRET'))  $config['webhook_secret']  = getenv('STRIPE_WEBHOOK_SECRET');
            if (getenv('STRIPE_CURRENCY'))        $config['currency']        = getenv('STRIPE_CURRENCY');
            $config['currency'] ??= 'eur';
            self::$config = $config;
        }
        return self::$config;
    }

    /** Les clés ont-elles été renseignées (pas les placeholders) ? */
    public static function isConfigured(): bool
    {
        $key = self::config()['secret_key'] ?? '';
        return str_starts_with($key, 'sk_') && !str_contains($key, 'REMPLACE');
    }

    public static function currency(): string
    {
        return strtolower(self::config()['currency'] ?? 'eur');
    }

    public static function createCheckoutSession(array $params): array
    {
        return self::request('POST', 'checkout/sessions', $params);
    }

    public static function retrieveSession(string $id): array
    {
        return self::request('GET', 'checkout/sessions/' . urlencode($id));
    }

    private static function request(string $method, string $path, array $params = []): array
    {
        $secret = self::config()['secret_key'] ?? '';
        $ch = curl_init('https://api.stripe.com/v1/' . ltrim($path, '/'));
        $headers = ['Authorization: Bearer ' . $secret];

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
            $headers[] = 'Content-Type: application/x-www-form-urlencoded';
        }

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        // Vérification SSL stricte. Utilise le bundle CA de XAMPP s'il est présent.
        $caBundle = 'C:/xampp/apache/bin/curl-ca-bundle.crt';
        if (is_file($caBundle)) {
            curl_setopt($ch, CURLOPT_CAINFO, $caBundle);
        }

        $resp = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err  = curl_error($ch);
        curl_close($ch);

        if ($resp === false) {
            throw new \RuntimeException('Connexion à Stripe impossible : ' . $err);
        }

        $data = json_decode($resp, true) ?? [];
        if ($code >= 400) {
            throw new \RuntimeException($data['error']['message'] ?? "Erreur Stripe (HTTP $code)");
        }
        return $data;
    }
}
