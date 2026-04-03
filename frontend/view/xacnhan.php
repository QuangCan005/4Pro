<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Xác nhận vé</title>
  <style>
    body { background-color: #121212; color: white; font-family: Arial; padding: 40px; }
    .box { max-width: 500px; margin: auto; background: #222; padding: 20px; border-radius: 10px; }
    .box h2 { text-align: center; margin-bottom: 20px; }
    .box p { margin: 10px 0; }
    .box a { color: #00ff00; display: block; margin-top: 20px; text-align: center; text-decoration: none; }
  </style>
</head>
<body>
  <div class="box">
    <h2>Xác nhận đặt vé</h2>
    <p><strong>Phim:</strong> <?= htmlspecialchars($lich['TenPhim']) ?></p>
    <p><strong>Ngày chiếu:</strong> <?= $lich['NgayChieu'] ?></p>
    <p><strong>Giờ:</strong> <?= $lich['GioChieu'] ?></p>
    <p><strong>Phòng:</strong> <?= $lich['PhongChieu'] ?></p>
    <p><strong>Ghế:</strong> <?= htmlspecialchars($ghe) ?></p>
    <p><strong>Giá vé:</strong> <?= number_format($tongTien) ?> VNĐ</p>
    <a href="index.php?page=datve&malich=<?= $maLich ?>">⬅ Quay lại chọn ghế</a>
  </div>
</body>
</html>
