<?php
$host = "localhost";
$user = "journevi_db";
$pass = "TQJFf2m5ynzfGfDKrMWP";
$db   = "journevi_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document Library</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">

<style>
  body { background:#f8fafc; }
   body {
      background-color: #ffffff;
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
      color: #1f2937;
    }

    .header {
      background-color: #1f2937;
      color: white;
      padding: 2.8rem 0;
      margin-bottom: 3rem;
    }

   .pdf-card {
  background: #ffffff;
  border-radius: 18px;
  overflow: hidden;
  transition: all 0.35s ease;
  border: 1px solid #e5e7eb;
  position: relative;
}

.pdf-card:hover {
  transform: translateY(-8px) scale(1.01);
  box-shadow: 0 20px 40px rgba(0,0,0,0.08);
}

/* Top Preview */
.pdf-preview {
  height: 180px;
  background: linear-gradient(135deg, #eef2ff, #f8fafc);
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
}

.pdf-icon {
  font-size: 70px;
  color: black;
  opacity: 0.9;
}

/* Badge */
.pdf-badge {
  position: absolute;
  top: 12px;
  left: 12px;
  background: #ef4444;
  color: #fff;
  font-size: 11px;
  font-weight: 600;
  padding: 4px 10px;
  border-radius: 50px;
}

/* Info */
.pdf-info {
  padding: 20px;
}

.pdf-title {
  font-size: 1.1rem;
  font-weight: 700;
  color: #111827;
  margin-bottom: 10px;
}

.pdf-description {
  font-size: 0.92rem;
  color: #6b7280;
  line-height: 1.5;
  margin-bottom: 15px;
}

/* Meta */
.pdf-meta {
  display: flex;
  justify-content: space-between;
  font-size: 0.8rem;
  color: #9ca3af;
  margin-bottom: 18px;
}

/* Buttons */
.pdf-actions {
  display: flex;
  gap: 10px;
}

.btn-view {
  flex: 1;
  background: #111827;
  color: #fff;
  padding: 10px;
  text-align: center;
  border-radius: 10px;
  font-size: 0.9rem;
  text-decoration: none;
  transition: 0.3s;
}

.btn-view:hover {
  background: #1f2937;
}

.btn-download {
  width: 45px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #f3f4f6;
  border-radius: 10px;
  color: #111827;
  text-decoration: none;
  transition: 0.3s;
}

.btn-download:hover {
  background: #e5e7eb;
}
</style>
</head>

<body>

<header class="header">
  <div class="container d-flex justify-content-between align-items-center">
    <div>
      <h1 class="page-title">Document Library</h1>
      <p class="subtitle">Corporate Documents & Reports</p>
    </div>
    <i class="fas fa-folder-open fa-3x"></i>
  </div>
</header>

<div class="container pb-5">
  <div class="row g-4">

<?php
$sql = "SELECT * FROM pdfs ORDER BY id DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
?>

<div class="col-lg-4 col-md-6">
  <div class="pdf-card h-100">

    <div class="pdf-preview">
      <div class="pdf-badge">PDF</div>
      <i class="fas fa-file-pdf pdf-icon"></i>
    </div>

    <div class="pdf-info">
      <h5 class="pdf-title"><?= $row['title']; ?></h5>

      <p class="pdf-description">
        <?= substr($row['description'], 0, 120); ?>...
      </p>

      <div class="pdf-meta">
        <span><i class="fas fa-file-alt"></i> <?= $row['pages']; ?> pages</span>
        <span><i class="fas fa-weight-hanging"></i> <?= $row['file_size']; ?></span>
      </div>

      <div class="pdf-actions">
        <a href="<?= $row['file_path']; ?>" target="_blank" class="btn-view">
          <i class="fas fa-eye"></i> View
        </a>

        <a href="<?= $row['file_path']; ?>" download class="btn-download">
          <i class="fas fa-download"></i>
        </a>
      </div>
    </div>

  </div>
</div>

<?php
    }
} else {
    echo "<p>No documents found</p>";
}
?>

  </div>
</div>

</body>
</html>