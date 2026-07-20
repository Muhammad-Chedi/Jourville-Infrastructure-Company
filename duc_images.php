<?php
// config.php (included inline for simplicity)
$host = "localhost";
$user = "journevi_db";
$pass = "TQJFf2m5ynzfGfDKrMWP";
$db   = "journevi_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

// Fetch images
$result = $conn->query("SELECT * FROM images WHERE category = 'duc_images' ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dynamic Image Gallery</title>

  <!-- Bootstrap -->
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

    .page-title {
      font-size: 2.4rem;
      font-weight: 700;
      margin: 0;
    }

    .subtitle {
      font-size: 1.1rem;
      opacity: 0.85;
      margin-top: 8px;
    }

    .gallery-container {
      max-width: 1400px;
      margin: 0 auto;
    }

    .image-card {
      background: white;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      overflow: hidden;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
      height: 100%;
      cursor: pointer;
    }

    .image-card:hover {
      border-color: #6b7280;
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.12);
      transform: translateY(-8px);
    }

    .image-preview {
      height: 260px;
      background-color: #f9fafb;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    .image-preview img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.4s ease;
    }

    .image-card:hover img {
      transform: scale(1.08);
    }

    .image-info {
      padding: 16px 20px;
    }

    .image-title {
      font-size: 1.05rem;
      font-weight: 600;
      color: #111827;
      margin-bottom: 4px;
    }

    .image-count {
      text-align: center;
      font-size: 1.1rem;
      color: #6b7280;
      margin-bottom: 2rem;
    }

    /* Modal */
    .modal-content {
      border: none;
      border-radius: 16px;
      overflow: hidden;
    }

    .modal-body {
      padding: 0;
      background: #000;
    }

    .modal-img {
      width: 100%;
      max-height: 85vh;
      object-fit: contain;
    }

    .modal-header {
      background: #1f2937;
      color: white;
      border-bottom: none;
    }
  </style>
</head>
<body>

<div class="header text-center">
  <h2>Image Gallery</h2>
</div>

<div class="container py-4">
  <div class="row g-3">

    <?php while($row = $result->fetch_assoc()): ?>

      <div class="col-6 col-md-4 col-lg-3">
        <div class="image-card" onclick="openModal('<?php echo $row['file_path']; ?>','<?php echo $row['title']; ?>')">
          <div class="image-preview">
            <img src="<?php echo $row['file_path']; ?>">
          </div>
          <div class="image-info">
            <?php echo $row['title']; ?>
          </div>
        </div>
      </div>

    <?php endwhile; ?>

  </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="imageModal">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="modalTitle"></h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <img id="modalImage" style="max-height:80vh;width:100%;object-fit:contain;">
      </div>
      <div class="modal-footer">
        <a id="downloadBtn" class="btn btn-dark" download>Download</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const modal = new bootstrap.Modal(document.getElementById('imageModal'));

function openModal(src, title){
  document.getElementById('modalImage').src = src;
  document.getElementById('modalTitle').innerText = title;
  document.getElementById('downloadBtn').href = src;
  modal.show();
}
</script>

</body>
</html>
