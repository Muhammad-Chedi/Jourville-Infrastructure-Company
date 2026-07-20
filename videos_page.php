<?php
$host = "localhost";
$user = "journevi_db";
$pass = "TQJFf2m5ynzfGfDKrMWP";
$db   = "journevi_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

// Fetch VIDEOS (changed here)
$result = $conn->query("SELECT * FROM images WHERE category = 'video' ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Video Gallery</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">

<style>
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

.video-card {
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  overflow: hidden;
  transition: 0.3s;
  box-shadow: 0 4px 12px rgba(0,0,0,0.06);
  cursor: pointer;
}

.video-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 25px rgba(0,0,0,0.12);
}

.video-preview {
  height: 260px;
  background: black;
  position: relative;
}

.video-preview video {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.play-icon {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  font-size: 40px;
  color: white;
  opacity: 0.8;
}

.video-info {
  padding: 16px 20px;
  font-weight: 600;
}

/* Modal */
.modal-body {
  background: #000;
}
</style>
</head>

<body>

<div class="header text-center">
  <h2>Video Gallery</h2>
</div>

<div class="container py-4">
  <div class="row g-3">

    <?php while($row = $result->fetch_assoc()): ?>

      <div class="col-6 col-md-4 col-lg-3">
        <div class="video-card" onclick="openModal('<?php echo $row['file_path']; ?>','<?php echo $row['title']; ?>')">
          
          <div class="video-preview">
            <video muted>
              <source src="<?php echo $row['file_path']; ?>" type="video/mp4">
            </video>
            <div class="play-icon">
              <i class="fas fa-play-circle"></i>
            </div>
          </div>

          <div class="video-info">
            <?php echo $row['title']; ?>
          </div>

        </div>
      </div>

    <?php endwhile; ?>

  </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="videoModal">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="modalTitle"></h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body text-center">
        <video id="modalVideo" controls style="max-height:80vh;width:100%;">
          <source id="modalSource" src="" type="video/mp4">
        </video>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const modal = new bootstrap.Modal(document.getElementById('videoModal'));

function openModal(src, title){
  document.getElementById('modalTitle').innerText = title;
  document.getElementById('modalSource').src = src;

  const video = document.getElementById('modalVideo');
  video.load(); // IMPORTANT

  modal.show();
}
</script>

</body>
</html>