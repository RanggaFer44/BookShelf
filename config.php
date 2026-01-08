<?php
// config.php
define("SUPABASE_URL", "https://dcqucizxdlyxqirqgryi.supabase.co");
define("SUPABASE_KEY", "sb_publishable_dcehzF9-B75XrLpYhQMEOw_0SDtNBCT");
define("SUPABASE_SECRET", "sb_secret_OFg_FmTX0QIIyxI4Xq4dnQ_P62ZCTkB");

// Test function
function testSupabaseConnection() {
    $url = SUPABASE_URL . '/rest/v1/books?select=id&limit=1';
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'apikey: ' . SUPABASE_KEY,
        'Authorization: Bearer ' . SUPABASE_KEY
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return $httpCode === 200 ? 'Connected successfully' : 'Connection failed (HTTP ' . $httpCode . ')';
}
?>