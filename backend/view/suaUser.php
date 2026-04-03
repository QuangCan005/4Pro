<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title></title>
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
    <h2>Sửa User</h2>
    <form action="admin.php?page=suaUser" method="post" enctype="multipart/form-data">
      <label for="maPhim">Mã người dùng</label>
      <input type="text" name="MaNguoiDung" value="<?= $ur['MaNguoiDung'] ?>" required>

       <label for="avatar" class="form-label">Ảnh đại diện</label>

<?php if(isset($ur['avatar']) && $ur['avatar'] != ''): ?>
    <img src="assets/img/<?= htmlspecialchars($ur['avatar']); ?>" alt="Avatar" style="width: 100px;" class="img-thumbnail mb-2">
<?php else: ?>
   
<?php endif; ?>

<input type="hidden" name="avatar_current" value="<?= htmlspecialchars($ur['avatar'] ?? '') ?>">
<input type="file" class="form-control" id="avatar" name="avatar">

      <label for="tenPhim">Tên người dùng</label>
      <input type="text" id="tenPhim" name="TenNguoiDung" value="<?= $ur['TenNguoiDung'] ?>" required>

      
      <label for="ghe">Số điện thoại</label>
      <input type="number"  name="SoDienThoai" value="<?= $ur['SoDienThoai'] ?>" required>



      <button type="submit">Sửa User</button>
    </form>
  </div>

</body>
</html>
