<?php
function formatCustomerName(string $name): string
{
    return ucwords(strtolower($name));
}

function getTotalCustomers(array $customers): int
{
    return count($customers);
}

function getActiveCustomers(array $customers): array
{
    return array_values(array_filter($customers, function ($customer) {
        return !empty($customer['email']) && !empty($customer['phone']);
    }));
}
function getDaysSinceCreated($date) {
    $created = strtotime($date);
    $now = time();

    return floor(($now - $created) / (60 * 60 * 24));
}


function getCustomerStatus($customer) {
    if (!isset($customer['created_at'])) {
        return "Unknown";
    }

    $created = strtotime($customer['created_at']);
    $now = time();
    $days = ($now - $created) / (60 * 60 * 24);

    if ($days < 30) {
        return "New";
    } elseif ($days < 180) {
        return "Active";
    } elseif ($days < 365) {
        return "Loyal";
    } else {
        return "VIP";
    }
}

function getStatusColor($status) {
    switch ($status) {
        case "New": return "green";
        case "Active": return "blue";
        case "Loyal": return "purple";
        case "VIP": return "orange";
        default: return "black";
    }
}


function formatDate($date) {
    return date("d/m/Y", strtotime($date));
}

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}