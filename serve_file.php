<?php
// Get parameters
$file = isset($_GET['file']) ? $_GET['file'] : '';
$token = isset($_GET['token']) ? $_GET['token'] : '';

if (empty($file) || empty($token)) {
    http_response_code(400);
    die('Invalid request');
}

// Read verification codes to validate token
$json_file = 'data_sekolah.json';
$json_data = file_get_contents($json_file);
if ($json_data === false) {
    http_response_code(500);
    die('Cannot read data');
}

$data = json_decode($json_data, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(500);
    die('Invalid data format');
}

// Validate token (simple token validation)
$valid_token = false;
foreach ($data as $item) {
    if ($item['pdf_file'] === $file) {
        foreach ($item['verification_codes'] as $code) {
            $expected_token = md5($file . $code . date('Y-m-d'));
            if ($token === $expected_token) {
                $valid_token = true;
                break 2;
            }
        }
    }
}

if (!$valid_token) {
    http_response_code(403);
    die('Access denied');
}

// Check if file exists
$pdf_path = 'pdf_files/' . $file;
if (!file_exists($pdf_path)) {
    http_response_code(404);
    die('File not found');
}

// Serve the file
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . basename($file) . '"');
header('Content-Length: ' . filesize($pdf_path));
header('Cache-Control: no-cache, must-revalidate');
header('Expires: 0');

readfile($pdf_path);
exit;
?>