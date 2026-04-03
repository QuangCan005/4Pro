<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Trailer Phim</title>
  <style>
    * {
  font-family: "Roboto", sans-serif;
  background-color: #fff;
  padding: 0;
  margin: 0;
  background-color: #111;
}

.video-container {
  max-width: 1400px;
  margin: 0px auto;
}
video{
  width: 60%;
}
.video-container{
  text-align: center;
}
  </style>
</head>
<body>

 <div class="video-container">
    <h1>🎬 TRAILER: <?= $trail['TenPhim']  ?></h1>
    <?php if (!empty($trail['trailer'])): ?>
        <video controls autoplay muted playsinline>
            <source src="assets/video/<?= htmlspecialchars($trail['trailer']) ?>" type="video/mp4">

        </video>
    <?php else: ?>
        <p style="text-align:center; color:#ccc;">Chưa có trailer cho phim này.</p>
    <?php endif; ?>
</div>


    
  </div>
</body>
</html>
