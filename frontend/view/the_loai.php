<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thể loại</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<style>
  * {
     font-family: "Inter", sans-serif;
  background-color: #fff;
  padding: 0;
  margin: 0;
  background-color: #111;
}

.container {
  max-width: 1400px;
  margin: 20px auto;
}
a{
  list-style: none;
  text-decoration: none;
}    
.phim_theo_ngay {
    padding: 40px 20px;
    background-color: #121212;
}

.ds_phim {
    display: grid;
    grid-template-columns: repeat(6,1fr);
    justify-content: center;
    gap: 24px;
}

.item {
    width: 200px;
    background: #1f1f1f;
    border-radius: 10px;
    overflow: hidden;
    font-family: 'Arial', sans-serif;
    color: #fff;
    position: relative;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
    transition: transform 0.3s ease;
}

.item img {
    width: 100%;
    height: 270px;
    object-fit: cover;
    border-bottom: 1px solid #333;
    
} 
.item:hover img{
  filter: sepia(60%) brightness(110%) saturate(120%);
  
}
.item h3 {
    font-size: 16px;
    font-weight: bold;
    margin: 8px 10px 2px;
    color: #fff;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    background: none;
}
.item:hover h3{
   background: linear-gradient(39deg, #fecf59, #fff1cc);
    -webkit-background-clip: text !important;
    background-clip: text !important;
    -webkit-text-fill-color: transparent !important;
    cursor: pointer;
}
.item p {
    font-size: 13px;
    color: #aaa;
    margin: 0 10px 10px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    background: none;
}
.btn-datve {
    display: inline-block;
    margin: 10px;
    padding: 8px 16px;
    background-color: #ff3c3c;
    color: white;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    transition: background 0.3s ease;
}

.btn-datve:hover {
    background-color: #e32b2b;
}
</style>
<body>
  
<div class="container">

  <h2>Danh sách phim</h2>

  <div class="phim_theo_ngay">
    <div class="ds_phim">
      <?php if (!empty($stl)) : ?>
        <?php foreach ($stl as $phim) : ?>
          <div class="item">
            <img src="assets/img/<?= htmlspecialchars($phim['image']) ?>" alt="Ảnh phim">
            <a href="index.php?page=detail&idphim=<?= urlencode($phim['MaPhim']) ?>">
              <h3><?= htmlspecialchars($phim['TenPhim']) ?></h3>
            </a>
            <p>Giá: <?= number_format($phim['GiaVe']) ?>đ</p>

            <?php if (isset($_SESSION['users'])): ?>
              <a href="index.php?page=seat" class="btn-datve">Đặt vé</a>
            <?php else: ?>
              <a href="index.php?page=login" class="btn-datve" onclick="return confirm('Bạn cần đăng nhập để đặt vé.');">Đặt vé</a>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      <?php else : ?>
        <p>Không có phim nào thuộc thể loại này.</p>
      <?php endif; ?>
    </div>
  </div>
</div>



</body>
</html>