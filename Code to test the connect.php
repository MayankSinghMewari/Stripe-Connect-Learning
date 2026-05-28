<?php
    add_shortcode('stripe_test_launcher', function() {
    if ( ! current_user_can('manage_options') ) return 'Admins only.';

    $secret_key = defined('STRIPE_SECRET_KEY') ? STRIPE_SECRET_KEY : 'NOT DEFINED';

    $response = wp_remote_get('https://api.stripe.com/v1/accounts?limit=10', [
        'headers' => [
            'Authorization' => 'Bearer ' . $secret_key,
        ],
    ]);

    if ( is_wp_error($response) ) {
        return 'WP Error: ' . $response->get_error_message();
    }

    $body = wp_remote_retrieve_body($response);
    return '<pre style="background:#f4f4f4;padding:20px;">' . esc_html($body) . '</pre>';
});
?>

So here's the actual next step

Grab sk_test_ and pk_test_ from Developers → API keys (Test mode toggle ON)
Add the two define() lines to wp-config.php
Add the stripe_test_launcher shortcode to functions.php
Put [stripe_test_launcher] on a private/admin page and load it
JSON output you see (redact the key if it appears anywhere) is from you can understand the connect.
