<?php
// function.php - Database helper functions
require_once 'config.php';

// Function to execute INSERT/UPDATE/DELETE queries
function executeSQL($table, $data = [], $method = 'POST', $conditions = '') {
    global $supabase_url, $supabase_key;
    
    $url = $supabase_url . '/rest/v1/' . $table;
    
    // Add conditions for UPDATE/DELETE
    if ($method === 'PATCH' || $method === 'DELETE') {
        $url .= '?' . $conditions;
    }
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    
    $headers = [
        'apikey: ' . $supabase_key,
        'Authorization: Bearer ' . $supabase_key,
        'Content-Type: application/json'
    ];
    
    // Add data for POST/PATCH
    if (($method === 'POST' || $method === 'PATCH') && !empty($data)) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        $headers[] = 'Prefer: return=representation';
    }
    
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return [
        'success' => ($httpCode >= 200 && $httpCode < 300),
        'data' => json_decode($response, true),
        'code' => $httpCode
    ];
}

// Function to fetch single row by ID
function fetchRowById($table, $id) {
    global $supabase_url, $supabase_key;
    
    $url = $supabase_url . '/rest/v1/' . $table . '?id=eq.' . $id . '&limit=1';
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'apikey: ' . $supabase_key,
        'Authorization: Bearer ' . $supabase_key,
        'Accept: application/json'
    ]);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    $data = json_decode($response, true);
    return is_array($data) && count($data) > 0 ? $data[0] : null;
}

// Function to fetch rows with conditions
function fetchRows($table, $conditions = '', $order = '', $limit = '') {
    global $supabase_url, $supabase_key;
    
    $url = $supabase_url . '/rest/v1/' . $table;
    
    // Add query parameters
    $params = [];
    if ($conditions) $params[] = $conditions;
    if ($order) $params[] = 'order=' . $order;
    if ($limit) $params[] = 'limit=' . $limit;
    
    if (!empty($params)) {
        $url .= '?' . implode('&', $params);
    }
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'apikey: ' . $supabase_key,
        'Authorization: Bearer ' . $supabase_key,
        'Accept: application/json'
    ]);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    $data = json_decode($response, true);
    return is_array($data) ? $data : [];
}

// Function to fetch single row with custom query
function fetchRow($table, $conditions = '') {
    // Ensure conditions are properly formatted for Supabase
    if (!empty($conditions)) {
        $conditions = '?' . $conditions . '&limit=1';
    } else {
        $conditions = '?limit=1';
    }
    
    $result = fetchRows($table, $conditions);
    return is_array($result) && count($result) > 0 ? $result[0] : null;
}

// Generate random token for sessions
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

// Password hashing verification
function verifyPassword($input_password, $stored_hash) {
    return password_verify($input_password, $stored_hash);
}

// Create password hash
function createPasswordHash($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

// Sanitize input
function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

function debugSupabase($result, $label = '') {
    echo "<pre style='background: #f0f0f0; padding: 10px; border: 1px solid #ccc;'>";
    echo "<strong>DEBUG $label:</strong>\n";
    print_r($result);
    echo "</pre>";
}
?>