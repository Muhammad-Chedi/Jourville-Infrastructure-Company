<?php
// Database connection (Update with your credentials)
$host = "localhost";
$user = "journevi_db";
$pass = "TQJFf2m5ynzfGfDKrMWP";
$db   = "journevi_db";


try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Create uploads folder if not exists
$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {

    $type = $_POST['type'] ?? '';
    $title = trim($_POST['title'] ?? '');
    $file = $_FILES['file'];

    if ($file['error'] !== 0) {
        die("File upload error.");
    }

    $fileName = basename($file['name']);
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $newFileName = uniqid() . '_' . $fileName;
    $filePath = $uploadDir . $newFileName;

    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $filePath)) {
        die("Failed to save file.");
    }

    if ($type === 'images') {
        // Image Upload - Your exact table structure
        $category = $_POST['category'] ?? 'other';
        $fileNumber = uniqid(); // You can change this logic

        $stmt = $pdo->prepare("INSERT INTO `images` (`title`, `file_path`, `file_number`, `category`) 
                               VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $filePath, $fileNumber, $category]);

        echo "<h2>Image uploaded successfully!</h2>";
        echo "<p><a href='upload_system.php'>Upload Another</a></p>";

    } 
    elseif ($type === 'pdf') {
        // PDF Upload - Your exact table structure
        $description = trim($_POST['description'] ?? '');
        $pages = 0;                    // You can use PDF libraries later to count pages
        $fileSize = $file['size'];     // in bytes

        $stmt = $pdo->prepare("INSERT INTO `pdfs` (`title`, `description`, `file_path`, `pages`, `file_size`) 
                               VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $filePath, $pages, $fileSize]);

        echo "<h2>PDF uploaded successfully!</h2>";
        echo "<p><a href='upload.php'>Upload Another</a></p>";
    } 
		elseif ($type === 'video') {
        // PDF Upload - Your exact table structure
        $description = trim($_POST['description'] ?? '');
        $pages = 0;                    // You can use PDF libraries later to count pages
        $fileSize = $file['size'];     // in bytes

        $stmt = $pdo->prepare("INSERT INTO `images` (`title`, `file_path`, `file_number`, `category`) 
                               VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $description, $filePath, $pages, $fileSize]);

        echo "<h2>Video uploaded successfully!</h2>";
        echo "<p><a href='upload.php'>Upload Another</a></p>";
    } 
    else {
        echo "Invalid upload type.";
    }
} else {
    echo "No file uploaded.";
}
?>