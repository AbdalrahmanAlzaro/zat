<?php

function sanitizeInput($data)
{
    return htmlspecialchars(strip_tags(trim($data)));
}

function formatDate($date, $format = 'Y-m-d')
{
    if (empty($date)) {
        return '-';
    }

    $timestamp = is_numeric($date) ? $date : strtotime($date);
    if ($timestamp === false) {
        return $date;
    }

    return date($format, $timestamp);
}

function timeAgo($datetime)
{
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;

    if ($diff < 60) {
        return 'الآن';
    } elseif ($diff < 3600) {
        $minutes = floor($diff / 60);
        return "منذ $minutes دقيقة";
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return "منذ $hours ساعة";
    } else {
        $days = floor($diff / 86400);
        return "منذ $days يوم";
    }
}

function uploadFile($file, $target_dir, $allowed_extensions = [])
{
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!empty($allowed_extensions) && !in_array($file_extension, $allowed_extensions)) {
        return false;
    }

    $new_filename = uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;

    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return $new_filename;
    }

    return false;
}

function sendNotification($conn, $user_id, $title, $message, $type = 'info')
{
    $stmt = $conn->prepare("INSERT INTO notifications (user_id, title, message, notification_type) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $title, $message, $type);
    return $stmt->execute();
}

function createAlert($conn, $case_id, $alert_type, $message, $severity = 'low')
{
    // Simplified version - just insert basic alert without description column
    $stmt = $conn->prepare("INSERT INTO alerts (case_id, alert_type, severity, created_at) VALUES (?, ?, ?, NOW())");
    if ($stmt) {
        $stmt->bind_param("iss", $case_id, $alert_type, $severity);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    return false;
}

function getStatusBadge($status)
{
    $badges = [
        'active' => 'success',
        'inactive' => 'secondary',
        'pending' => 'warning',
        'completed' => 'primary',
        'cancelled' => 'danger',
        'requested' => 'warning',
        'confirmed' => 'success',
        'closed' => 'dark',
        'on_hold' => 'info'
    ];

    return $badges[$status] ?? 'secondary';
}

function getRoleBadge($role)
{
    $badges = [
        'admin' => 'danger',
        'therapist' => 'primary',
        'client' => 'success'
    ];

    return $badges[$role] ?? 'secondary';
}

function getRoleText($role)
{
    $roles = [
        'admin' => 'مسؤول',
        'therapist' => 'معالج',
        'client' => 'عميل'
    ];

    return $roles[$role] ?? $role;
}
