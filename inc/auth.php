<?php
/**
 * Authentication and security helpers for the theme.
 */

/**
 * Get user IP (supports Cloudflare)
 */
function ec_ashion_get_user_ip() {
    if ( ! empty( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ) {
        return sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_CONNECTING_IP'] ) );
    }
    return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
}

/**
 * 1️⃣ Prevent empty login fields BEFORE authentication
 */
add_action( 'login_form_login', 'ec_ashion_prevent_empty_login' );
function ec_ashion_prevent_empty_login() {

    if ( ! isset( $_POST['log'] ) ) {
        return;
    }

    $username = trim( wp_unslash( $_POST['log'] ?? '' ) );
    $password = trim( wp_unslash( $_POST['pwd'] ?? '' ) );

    if ( empty( $username ) || empty( $password ) ) {
        wp_safe_redirect( site_url( '/login?login=empty' ) );
        exit;
    }
}

/**
 * 2️⃣ Limit login attempts (Brute Force protection)
 */
add_filter( 'authenticate', 'ec_ashion_limit_login_attempts', 30, 3 );
function ec_ashion_limit_login_attempts( $user, $username, $password ) {

    $ip  = ec_ashion_get_user_ip();
    $key = 'login_attempts_' . md5( $ip );
    $attempts = (int) get_transient( $key );

    if ( $attempts >= 5 ) {
        return new WP_Error(
            'too_many_attempts',
            __( 'Too many login attempts. Please try again later.' )
        );
    }

    return $user;
}

/**
 * 3️⃣ Increase attempts on failed login
 */
add_action( 'wp_login_failed', 'ec_ashion_log_failed_attempt' );
function ec_ashion_log_failed_attempt() {

    $ip  = ec_ashion_get_user_ip();
    $key = 'login_attempts_' . md5( $ip );
    $attempts = (int) get_transient( $key );

    set_transient(
        $key,
        $attempts + 1,
        15 * MINUTE_IN_SECONDS
    );
}

/**
 * 4️⃣ Reset attempts on successful login
 */
add_action( 'wp_login', 'ec_ashion_clear_login_attempts', 10, 2 );
function ec_ashion_clear_login_attempts( $user_login, $user ) {

    $ip  = ec_ashion_get_user_ip();
    $key = 'login_attempts_' . md5( $ip );

    delete_transient( $key );
}

/**
 * 5️⃣ Redirect failed login to custom login page
 */
add_action( 'wp_login_failed', 'ec_ashion_redirect_login_failed' );
function ec_ashion_redirect_login_failed() {
    wp_safe_redirect( site_url( '/login?login=failed' ) );
    exit;
}

/**
 * 6️⃣ Redirect after successful login
 */
add_filter( 'login_redirect', 'ec_ashion_login_success_redirect', 10, 3 );
function ec_ashion_login_success_redirect( $redirect_to, $requested, $user ) {

    // If WP_Error, send to login page (handled elsewhere)
    if ( is_wp_error( $user ) ) {
        return site_url( '/login' );
    }

    // Default redirect to home
    return home_url();
}

/**
 * 7️⃣ Disable default wp-login.php access but allow actual login POST requests
 */
add_action( 'init', 'ec_ashion_disable_wp_login' );
function ec_ashion_disable_wp_login() {
    // Only act for non-admin requests
    if ( is_admin() ) {
        return;
    }

    // Determine current script name
    $current = basename( $_SERVER['PHP_SELF'] ?? '' );

    if ( $current !== 'wp-login.php' ) {
        return;
    }

    // If user already logged in, no redirect
    if ( is_user_logged_in() ) {
        return;
    }

    // Determine action and request method
    $action = isset( $_REQUEST['action'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['action'] ) ) : 'login';
    $method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( $_SERVER['REQUEST_METHOD'] ) : 'GET';

    // Allow POST requests that are trying to perform the login action to proceed
    if ( $action === 'login' && $method === 'POST' ) {
        // Let WordPress handle authentication
        return;
    }

    // For all other cases, redirect to custom login page
    wp_safe_redirect( site_url( '/login' ) );
    exit;
}

/**
 * 8️⃣ Disable XML-RPC (security hardening)
 */
add_filter( 'xmlrpc_enabled', '__return_false' );

/**
 * Handle WP_Error login states (blocked, etc)
 */
add_filter( 'login_redirect', 'ec_ashion_handle_login_errors', 20, 3 );
function ec_ashion_handle_login_errors( $redirect_to, $requested_redirect_to, $user ) {

    if ( is_wp_error( $user ) ) {

        if ( $user->get_error_code() === 'too_many_attempts' ) {
            return site_url( '/login?login=blocked' );
        }

        return site_url( '/login?login=failed' );
    }

    return $redirect_to;
}
