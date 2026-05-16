<?php
// includes/functions.php

session_start();

/**
 * Clean user input
 */
function clean($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

/**
 * Redirect to a given URL
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Get current user role
 */
function get_user_role() {
    return $_SESSION['role'] ?? null;
}

/**
 * Check if user is admin
 */
function is_admin() {
    return is_logged_in() && $_SESSION['role'] === 'admin';
}

/**
 * Check if user is seller
 */
function is_seller() {
    return is_logged_in() && $_SESSION['role'] === 'seller';
}

/**
 * Check if user is buyer
 */
function is_buyer() {
    return is_logged_in() && $_SESSION['role'] === 'buyer';
}

/**
 * Get user data by ID
 */
function get_user($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

/**
 * Add a notification for a user
 */
function add_notification($pdo, $user_id, $message) {
    $stmt = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
    return $stmt->execute([$user_id, $message]);
}

/**
 * Format price
 */
function format_price($price) {
    return number_format($price, 0) . ' د.ع';
}

/**
 * Get site settings (mock for now)
 */
function get_setting($pdo, $key) {
    // In a real app, we might have a settings table.
    $settings = [
        'site_name' => 'ســوك',
        'site_logo' => '/assets/img/logo.png',
        'primary_color' => '#3b82f6',
    ];
    return $settings[$key] ?? null;
}
?>
