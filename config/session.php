<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn()
{
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

function getUserId()
{
    return $_SESSION['user_id'] ?? null;
}

function getUserRole()
{
    return $_SESSION['role'] ?? null;
}

function getUserName()
{
    return $_SESSION['full_name'] ?? 'User';
}

function setUserSession($user_id, $role, $full_name)
{
    $_SESSION['user_id'] = $user_id;
    $_SESSION['role'] = $role;
    $_SESSION['full_name'] = $full_name;
    $_SESSION['logged_in'] = true;
}

function requireLogin()
{
    if (!isLoggedIn()) {
        header('Location: /zat/auth/login.php');
        exit();
    }
}

function requireRole($required_role)
{
    requireLogin();

    $user_role = getUserRole();

    if ($user_role !== $required_role) {
        header('Location: /zat/auth/login.php');
        exit();
    }
}

function logout()
{
    session_destroy();
    header('Location: /zat/auth/login.php');
    exit();
}
