<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đặt Vé Phim</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      background-color: #121212;
      color: #ffffff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .form-container {
      background-color: #1e1e1e;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(255, 255, 255, 0.1);
      width: 350px;
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #ffffff;
    }

    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }

    input, select, button {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: none;
      border-radius: 6px;
      background-color: #2c2c2c;
      color: #ffffff;
      font-size: 14px;
    }

    input:focus, select:focus {
      outline: none;
      background-color: #3a3a3a;
    }

    button {
      margin-top: 20px;
      background-color: #ffffff;
      color: #000000;
      cursor: pointer;
      font-weight: bold;
      transition: 0.3s;
    }

    button:hover {
      background-color: #e0e0e0;
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h2>Sửa Vé Phim</h2>
    <form action="admin.php?page=sua_phim_sql" method="post" enctype="multipart/form-data">
        <label for="maPhim">Mã phim</label>
        <input type="text" id="maPhim" value="<?= $sp['MaPhim'] ?>" name="MaPhim" readonly required>


    ảnh hiện tại:
        <img src="assets/img/<?= $sp['image']; ?>" width="100"><br>
    Tải ảnh mới: <input type="file" name="image"><br><br>
         <input type="hidden" name="avatar_current" value="<?= $sp['image']; ?>">
        <label for="tenPhim">Tên phim</label>
        <input type="text" id="tenPhim" value="<?= $sp['TenPhim'] ?>" name="TenPhim" required>

        <label for="giaVe">Giá vé (VNĐ)</label>
        <input type="number" id="giaVe" value="<?= $sp['GiaVe'] ?>" name="GiaVe" required>

        <label for="gioChieu">Giờ chiếu</label>
        <input type="time" id="gioChieu" value="<?= $sp['GioChieu'] ?>" name="GioChieu" required>

         <label for="the_loai">Thể loại</label>
        <input type="text" id="the_loai" value="<?= $sp['the_loai'] ?>" name="the_loai" required>

        <label for="bang_xep_hang">Bảng Xếp Hạng</label>
        <input type="number" id="bang_xep_hang" value="<?= $sp['bang_xep_hang'] ?>" name="bang_xep_hang" required>

        <label for="ten_phim_nn">Tên phim nước ngoài</label>
        <input type="text" id="ten_phim_nn" value="<?= $sp['ten_phim_nn'] ?>" name="ten_phim_nn" required>

        <label for="thoi_luong_phim">Thời lượng</label>
        <input type="text" id="thoi_luong_phim" value="<?= $sp['thoi_luong_phim'] ?>" name="thoi_luong_phim" required>

         <label for="mo_ta">Mô tả</label>
        <input type="text" id="mo_ta" value="<?= $sp['mo_ta'] ?>" name="mo_ta" required>

        <label for="trailer">Trailer</label>
        <input type="file" id="trailer" value="<?= $sp['trailer'] ?>" name="trailer" required>

       

        <button type="submit">Sửa</button>
    </form>
</div>


</body>
</html>
