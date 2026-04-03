<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lịch Chiếu</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    body {
      font-family: "Roboto", sans-serif;
      background-color: #111;
      margin: 0;
    }

    .container {
      max-width: 1400px;
      margin: 0 auto;
      background-color: #111;
      padding: 0 20px;
    }

    .lich_chieu h2 {
      font-size: 32px;
      color: white;
      text-align: center;
      margin-bottom: 20px;
      margin-left: 480px;
    }

    .lich_chieu h2 i {
      margin-right: 10px;
      color: #0D99FF;
    }
    h2{
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4);
    background-color: #1e1e1e;
    border-radius: 12px;
    padding: 28px;
    width: 380px;
    }

    .button-group {
      text-align: center;
      gap: 10px;
      background-color: #2b2b2b;
      padding: 20px;
      border-radius: 10px;
    }

    .time-button {
      background-color: #1E1E1E;
      color: white;
      padding: 20px 40px;
      font-size: 24px;
      border-radius: 8px;
      margin: 10px;
      cursor: pointer;
      font-weight: bold;
    }

    .time-button:hover {
      border: 2px solid #00c6ff;
      color: white;
    }

    .lich_chieu h3 {
      font-size: 22px;
      margin: 30px 0 15px;
      color: #ffd54f;
      border-left: 5px solid #ffd54f;
      padding-left: 10px;
      
    }

    .ds_phim {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      justify-content: flex-start;
    }

    .ds_phim .item {
      background-color: #1e1e1e;
      border-radius: 12px;
      padding: 15px;
      width: 200px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.4);
    }

    .image-wrapper {
      width: 100%;
      height: 260px;
      overflow: hidden;
      border-radius: 8px;
    }

    .image-wrapper img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.4s ease;
      display: block;
    }

    .image-wrapper:hover img {
      transform: scale(1.1);
    }

    .ds_phim .item h4 {
      font-size: 16px;
      margin: 10px 0 5px;
      color: #ffffff;
    }

    .ds_phim .item p {
      margin: 3px 0;
      font-size: 14px;
      color: #cccccc;
    }

    .btn-datve {
      display: inline-block;
      margin-top: 10px;
      padding: 8px 14px;
      background-color: transparent;
      border: 2px solid #00c6ff;
      color: #00c6ff;
      font-weight: bold;
      text-decoration: none;
      border-radius: 6px;
      transition: all 0.3s ease;
      text-align: center;
    }

    .btn-datve:hover {
      background-color: #00c6ff;
      color: #121212;
    }

    .lich_chieu_theo_gio {
      background-color: #2A2A2A;
      color: #f1f1f1;
      min-height: 100vh;
      padding: 40px 20px;
      border-radius: 12px;
      max-width: 1400px;
      margin: 40px auto;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="lich_chieu">
      <h2><i class="fa-solid fa-film"></i> Lịch Chiếu HH3D</h2>

      <div class="button-group">
        <button class="time-button" onclick="window.location.href='index.php?page=chon_time_lt&time=08:00'">8h Sáng</button>
        <button class="time-button" onclick="window.location.href='index.php?page=chon_time_lt&time=12:00'">12h Trưa</button>
        <button class="time-button" onclick="window.location.href='index.php?page=chon_time_lt&time=15:00'">3h Chiều</button>
        <button class="time-button" onclick="window.location.href='index.php?page=chon_time_lt&time=19:00'">7h Tối</button>
        <button class="time-button" onclick="window.location.href='index.php?page=chon_time_lt&time=22:00'">10h Tối</button>
        <button class="time-button" onclick="window.location.href='index.php?page=chon_time_lt&time=23:00'">11h Tối</button>
      </div>

      <?php 
  if (isset($_GET['time'])) {
    $gio_duoc_chon = $_GET['time'];
    $label = $khung_gio[$gio_duoc_chon] ?? $gio_duoc_chon;
?>
    <div class="lich_chieu_theo_gio">
      <h3><?= $label ?></h3>
      <div class="ds_phim">
        <?php 
          $co_phim = false;
          if (isset($tp) && is_array($tp)) {
            foreach ($tp as $phim) {
              if ($phim['GioChieu'] == $gio_duoc_chon) {
                $co_phim = true;
        ?>
            <div class="item">
              <div class="image-wrapper">
                <img src="assets/img/<?= $phim['image'] ?>" alt="<?= $phim['TenPhim'] ?>" onclick="window.location.href='index.php?page=detail&idphim=<?= $phim['MaPhim'] ?>'">
              </div>
              <h4><?= $phim['TenPhim'] ?></h4>
              <p><?= $phim['GioChieu'] ?></p>
            </div>
        <?php 
              }
            }
          }

          if (!$co_phim) {
            echo "<p style='color:#ccc; padding-left:20px;'>Không có phim giờ này</p>";
          }
        ?>
      </div>
    </div>
<?php 
  }
?>
<?php echo 'vui lòng chọn giờ xem'  ?>
      
      </div>
    </div>
  </div>
</body>
</html>
