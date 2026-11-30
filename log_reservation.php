<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Allow requests from your domain

// 1. Get the incoming data
$input = json_decode(file_get_contents('php://input'), true);

// 2. Capture Server-Side Data (IP and Timestamp)
$input['ip_address'] = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
$input['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
$input['created_at'] = date('Y-m-d H:i:s');

// 3. Define the JSON file path
// IMPORTANT: Store this outside the public_html folder if possible, or protect it with .htaccess
$jsonFile = 'reservations.json'; 

// 4. Read existing data or start a new array
$currentData = [];
if (file_exists($jsonFile)) {
    $currentData = json_decode(file_get_contents($jsonFile), true) ?: [];
}

// 5. Append new reservation and save with File Locking
$fp = fopen($jsonFile, 'c+'); // Open for reading and writing
if (flock($fp, LOCK_EX)) { // Acquire an exclusive lock
    ftruncate($fp, 0); // Clear the file
    $currentData[] = $input; // Add the new reservation
    fwrite($fp, json_encode($currentData, JSON_PRETTY_PRINT)); // Write back
    flock($fp, LOCK_UN); // Release the lock
    fclose($fp);
    
    echo json_encode(["status" => "success", "message" => "Logged"]);
} else {
    echo json_encode(["status" => "error", "message" => "Could not lock file"]);
}
?>