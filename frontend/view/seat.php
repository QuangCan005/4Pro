<?php
// Lấy mã lịch từ GET hoặc POST
$maLich = $_GET['maLich'] ?? $_POST['maLich'] ?? null;

// Xử lý sau khi submit (nếu cần)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gheDuocChon = $_POST['ghe'] ?? '';
    echo "<script>alert('Bạn đã chọn ghế: $gheDuocChon');</script>";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Chọn Ghế</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
  <style>
    * {
      font-family: 'Inter', sans-serif;
      box-sizing: border-box;
    }

    body {
      background-color: #121212;
      color: white;
      padding: 40px 0;
    }

    .seat-map {
      display: flex;
      flex-direction: column;
      gap: 10px;
      padding: 10px;
      width: fit-content;
      margin: auto;
      position: relative;
    }

    .seat-row {
      display: flex;
      gap: 75px;
    }

    .seat {
      width: 70px;
      height: 70px;
      background-color: #2e2e2e;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      border-radius: 6px;
      position: relative;
      flex-direction: column;
      cursor: pointer;
    }

    .seat span {
      pointer-events: none;
    }

    .seat:hover {
      background-color: red;
    }

    .book-btn {
      display: none;
      position: absolute;
      bottom: -35px;
      left: 50%;
      transform: translateX(-50%);
      background-color: #00b300;
      border: none;
      color: white;
      padding: 4px 10px;
      border-radius: 4px;
      font-size: 12px;
      cursor: pointer;
      z-index: 2;
    }

    .seat:hover .book-btn {
      display: block;
    }
  </style>
</head>
<body>

  <form action="index.php?page=xacnhan" method="POST">
     <input type="hidden" name="maLich" value="<?php echo $MaLich; ?>">
    <div class="seat-map">
      <?php
        $hangs = ['A', 'B', 'C', 'D', 'E', 'F'];
        $cots = range(1, 6);

        foreach ($cots as $cot) {
            echo '<div class="seat-row">';
            foreach ($hangs as $hang) {
                $soGhe = $hang . $cot;
                echo '
                  <label class="seat">
                    <span>' . $soGhe . '</span>
                    <button class="book-btn" type="submit" name="ghe" value="'.$soGhe.'">Đặt ghế</button>
                  </label>
                ';
            }
            echo '</div>';
        }
        var_dump($_POST); 
      ?>
    </div>
  </form>

</body>
</html>
