<?php
require_once 'db.php';
require_once 'includes/DBSessionHandler.php';
session_set_save_handler($handler = new DBSessionHandler($conn), true);
session_start();

$current_user_id = 1;

if (isset($_GET['id'])) {
    $file_id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT original_name, stored_name FROM uploaded_files WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $file_id, $current_user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($file = $result->fetch_assoc()) {
        $filepath = __DIR__ . '/uploads/' . $file['stored_name'];
        if (file_exists($filepath)) {
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . $file['original_name'] . '"');
            header('Content-Length: ' . filesize($filepath));
            readfile($filepath);
            exit;
        }
    }
}
die("Файл не найден или доступ запрещен.");
