<?php
$target_dir = __DIR__ . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR;
$web_target_dir = "uploads/"; // relative for links

function list_files_html($dir, $webDir) {
    $files = array_diff(scandir($dir), array('.', '..'));
    if (empty($files)) {
        echo "<p>Tidak ada berkas di folder uploads.</p>";
        return;
    }

    echo "<ul>";
    foreach ($files as $f) {
        $safeName = htmlspecialchars($f);
        $fileUrl = $webDir . rawurlencode($f);
        echo "<li>" . $safeName . " - ";
        echo "<a href='" . $fileUrl . "' download>Download</a> ";
        echo "<form style='display:inline' method='post' action='delete.php' onsubmit='return confirm(" . '"Yakin ingin menghapus file ini?"' . ")'>";
        echo "<input type='hidden' name='file' value='" . $safeName . "'>";
        echo "<button type='submit'>Delete</button>";
        echo "</form>";
        echo "</li>";
    }
    echo "</ul>";
}

// Jika tidak ada upload yang dikirim, tunjukkan daftar berkas dan form upload
if (!isset($_FILES['fileToUpload'])) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Web Upload - Daftar Berkas</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
    <div class="container">
        <h2>Unggah File</h2>
        <form action="upload.php" method="post" enctype="multipart/form-data">
            <input type="file" name="fileToUpload">
            <input type="submit" value="Upload File" name="submit">
        </form>

        <h3>Daftar Berkas</h3>
        <?php list_files_html($target_dir, $web_target_dir); ?>
    </div>
    </body>
    </html>
    <?php
    exit;
}

$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$file_name = basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

// Periksa apakah berkas sudah ada
if (file_exists($target_file)) {
    echo "Maaf, berkas sudah ada.";
    $uploadOk = 0;
}

// Periksa ukuran berkas (5MB)
if ($_FILES["fileToUpload"]["size"] > 5000000) {
    echo "Maaf, berkas Anda terlalu besar.";
    $uploadOk = 0;
}

// Hanya izinkan format tertentu
$allowed = array('jpg','jpeg','png','gif');
if (!in_array($fileType, $allowed)) {
    echo "Maaf, hanya berkas JPG, JPEG, PNG & GIF yang diperbolehkan.";
    $uploadOk = 0;
}

if ($uploadOk == 0) {
    echo "Maaf, berkas Anda tidak dapat diunggah.";
} else {
    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        $safeName = htmlspecialchars($file_name);
        echo "Berkas " . $safeName . " telah diunggah.<br>";

        // Preview (jika gambar)
        if (in_array($fileType, array('jpg','jpeg','png','gif'))) {
            echo "<img src='" . $web_target_dir . rawurlencode($file_name) . "' style='max-width:100%; height:auto;'>";
        }

        // Tombol download
        echo "<p><a href='" . $web_target_dir . rawurlencode($file_name) . "' download>Download File</a></p>";

        // Tombol delete (form POST)
        echo "<form method='post' action='delete.php' onsubmit='return confirm(" . '"Yakin ingin menghapus file ini?"' . ")'>";
        echo "<input type='hidden' name='file' value='" . $safeName . "'>";
        echo "<button type='submit'>Delete File</button>";
        echo "</form>";

        echo "<p><a href='upload.php'>Kembali ke daftar berkas</a></p>";
    } else {
        echo "Maaf, terjadi kesalahan saat mengunggah berkas Anda.";
    }
}

?>
