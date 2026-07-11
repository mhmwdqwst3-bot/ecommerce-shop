<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

function sanitize($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function flash($message, $type = 'success') {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function show_flash() {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        echo '<div class="alert alert-' . $flash['type'] . ' alert-dismissible fade show" role="alert">'
            . $flash['message']
            . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
            . '</div>';
        unset($_SESSION['flash']);
    }
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function require_admin() {
    if (!is_admin()) {
        header('Location: ../login.php');
        exit;
    }
}

function get_user_by_email($email) {
    global $db;
    $stmt = db_prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function get_category_list() {
    global $db;
    $result = $db->query('SELECT * FROM categories ORDER BY created_at DESC');
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_product_list($category_id = null, $search = null) {
    global $db;
    $sql = 'SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.status = 1';
    $params = [];
    $types = '';
    if ($category_id) {
        $sql .= ' AND p.category_id = ?';
        $params[] = $category_id;
        $types .= 'i';
    }
    if ($search) {
        $sql .= ' AND (p.name LIKE ? OR p.description LIKE ?)';
        $term = "%{$search}%";
        $params[] = $term;
        $params[] = $term;
        $types .= 'ss';
    }
    $sql .= ' ORDER BY p.created_at DESC';
    $stmt = db_prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_product($id) {
    global $db;
    $stmt = db_prepare('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function cart_count() {
    if (!is_logged_in()) {
        return 0;
    }
    global $db;
    $stmt = db_prepare('SELECT SUM(quantity) AS total FROM cart WHERE user_id = ?');
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return $row['total'] ? intval($row['total']) : 0;
}

function cart_total() {
    if (!is_logged_in()) {
        return 0;
    }
    global $db;
    $stmt = db_prepare('SELECT SUM(c.quantity * COALESCE(p.discount_price, p.price)) AS total FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?');
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return $row['total'] ? floatval($row['total']) : 0;
}

function get_cart_items() {
    if (!is_logged_in()) {
        return [];
    }
    global $db;
    $stmt = db_prepare('SELECT c.*, p.name, p.image, p.price, p.discount_price, p.quantity AS stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?');
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function get_orders_by_user($user_id) {
    global $db;
    $stmt = db_prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function get_order_details($order_id) {
    global $db;
    $stmt = db_prepare('SELECT od.*, p.name, p.image FROM order_details od JOIN products p ON od.product_id = p.id WHERE od.order_id = ?');
    $stmt->bind_param('i', $order_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
