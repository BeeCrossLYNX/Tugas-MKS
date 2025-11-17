<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// Read and decode JSON data
$json_file = 'data_sekolah.json';
$json_data = file_get_contents($json_file);
if ($json_data === false) {
    http_response_code(500);
    echo json_encode(array('success' => false, 'message' => 'Tidak dapat membaca data sekolah'));
    exit;
}

$data = json_decode($json_data, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(500);
    echo json_encode(array('success' => false, 'message' => 'Format data tidak valid'));
    exit;
}

// Get POST parameters
$input = json_decode(file_get_contents('php://input'), true);
$pdf_file = isset($input['pdf_file']) ? $input['pdf_file'] : '';
$input_code = isset($input['code_input']) ? $input['code_input'] : '';

// Validate input
if (empty($pdf_file) || empty($input_code)) {
    echo json_encode(array('success' => false, 'message' => 'Parameter tidak lengkap'));
    exit;
}

if (strlen($input_code) !== 4 || !ctype_digit($input_code)) {
    echo json_encode(array('success' => false, 'message' => 'Kode harus berupa 4 digit angka'));
    exit;
}

// Verify the code
$is_valid = false;
foreach ($data as $item) {
    if ($item['pdf_file'] === $pdf_file) {
        foreach ($item['verification_codes'] as $valid_code) {
            if ($input_code === $valid_code) {
                $is_valid = true;
                break 2;
            }
        }
    }
}

if (!$is_valid) {
    echo json_encode(array('success' => false, 'message' => 'Kode verifikasi salah'));
    exit;
}

// Check if PDF file exists
$pdf_path = 'pdf_files/' . $pdf_file;
if (!file_exists($pdf_path)) {
    echo json_encode(array('success' => false, 'message' => 'File PDF tidak ditemukan: ' . $pdf_path));
    exit;
}

// If we get here, verification passed
echo json_encode(array(
    'success' => true, 
    'message' => 'Verifikasi berhasil',
    'download_url' => 'serve_file_new.php?file=' . urlencode($pdf_file) . '&token=' . md5($pdf_file . $input_code . date('Y-m-d'))
));
?>