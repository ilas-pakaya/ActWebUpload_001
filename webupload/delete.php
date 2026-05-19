<?php
$uploads_dir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['file'])) {
    $file = basename($_POST['file']); // hindari directory traversal
    $path = $uploads_dir . $file;

    // Pastikan file berada di folder uploads
    $realUploads = realpath($uploads_dir);
    $realPath = realpath($path);
    if ($realPath === false || strpos($realPath, $realUploads) !== 0) {
        header('Location: upload.php');
        exit;
    }

    if (file_exists($realPath)) {
        @unlink($realPath);
    }

    header('Location: upload.php');
    exit;
}

// Jika bukan POST atau tidak ada file, kembalikan ke daftar
header('Location: upload.php');
exit;
