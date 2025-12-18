<?php
require_once 'vendor/autoload.php';
require_once 'src/StatementParser.php';

use App\StatementParser;

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method.']);
    exit;
}

if (!isset($_FILES['statement']) || $_FILES['statement']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'error' => 'No file uploaded or upload error.']);
    exit;
}

$fileTmpPath = $_FILES['statement']['tmp_name'];
$fileName = $_FILES['statement']['name'];
$fileSize = $_FILES['statement']['size'];
$fileType = $_FILES['statement']['type'];

// Basic validation
if ($fileType !== 'application/pdf') {
    echo json_encode(['success' => false, 'error' => 'Only PDF files are allowed.']);
    exit;
}

$parser = new StatementParser();
$result = $parser->parse($fileTmpPath);

echo json_encode($result);

