
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Trang cá nhân</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Inter", sans-serif;
}

body {
  background-color: #111;
  color: #fff;
}

.container {
  max-width: 1400px;
  margin: 40px auto;
  padding: 0 20px;
}

.box_profile {
  display: grid;
  grid-template-columns: 1fr 2fr;
  gap: 40px;
}

.conten1 {
  background-color: #2a2a2a;
  border-radius: 8px;
  padding: 30px 20px;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.tieude_prf {
  color: #e50914;
  font-size: 20px;
  font-weight: bold;
  margin-bottom: 20px;
}

.menu-link {
  color: #fff;
  text-decoration: none;
  padding: 10px 0;
  display: block;
  font-size: 16px;
}

.menu-link:hover {
  color: #e50914;
}

.imagetaikhoan {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  margin-top: 30px;
  margin-bottom: 10px;
}

.conten1 p {
  text-align: center;
  color: #ccc;
  font-size: 14px;
  margin-bottom: 5px;
}

.button_dangxuat {
  margin-top: 20px;
  text-align: center;
}

.button_dangxuat a {
  color: #fff;
  text-decoration: none;
  font-weight: bold;
  display: inline-flex;
  align-items: center;
  gap: 6px;
}

.button_dangxuat a:hover {
  color: #e50914;
}

.fa-solid {
  background: none;
}

.conten2 {
  padding: 20px;
}

.conten2 h4 {
  font-size: 24px;
  margin-bottom: 10px;
}

.conten2 > p {
  font-size: 14px;
  margin-bottom: 30px;
  color: #ccc;
}

.box_quanlyprofile {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 30px;
  align-items: start;
}

.input_profile {
  background-color: #2a2a2a;
  border: none;
  border-radius: 6px;
  height: 44px;
  width: 100%;
  margin-bottom: 20px;
  padding-left: 10px;
  color: #fff;
}

.label_input,
.label_radio {
  display: block;
  margin-bottom: 8px;
  font-size: 14px;
  margin-top: 15px;
}

.gender-group {
  display: flex;
  gap: 20px;
  align-items: center;
  margin-bottom: 30px;
  margin-top: 10px;
}

.gender-group label {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 14px;
  color: #fff;
}

input[type="radio"] {
  transform: scale(1.3);
  accent-color: #e50914;
}

form > button {
  color: #fff;
  background-color: #e50914;
  font-size: 16px;
  height: 44px;
  width: 200px;
  border-radius: 6px;
  font-weight: bold;
  display: block;
  border: none;
  cursor: pointer;
  margin-top: 20px;
}

form > button:hover {
  background-color: #ff1e1e;
}

.anhtaikhoanconten2 {
  width: 150px;
  height: 150px;
  border-radius: 50%;
  display: block;
  margin: 0 auto 10px;
  object-fit: cover;
}

.custom-file-label {
  display: inline-block;
  margin-top: 10px;
  margin-bottom: 10px;
  color: #e50914;
  font-weight: bold;
  text-align: center;
  text-decoration: underline;
  cursor: pointer;
  transition: color 0.3s;
  width: 100%;
}

.custom-file-label:hover {
  color: #ff1e1e;
}

.linkdoimatkhau {
  margin-top: 30px;
  font-size: 14px;
  color: #ccc;
}

.linkdoimatkhau a {
  color: #e50914;
  text-decoration: underline;
}
.bottom_content1{
  text-align: center;
  margin-top: 200px;
}

  </style>
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>

  <div class="container">
    <div class="box_profile">
      <!-- Sidebar trái -->
      <div class="conten1">
        <h4 class="tieude_prf">Quản lý tài khoản</h4>
        <a href="#" class="menu-link">Tài khoản</a>
        <a href="#" class="menu-link">Phim đã đặt</a>
        <div class="bottom_content1">
        <img class="imagetaikhoan" src="assets/img/<?php echo  $user['avatar'] ?>" alt="Avatar nhỏ" />
        <p><?= $user['fullname'] ?></p>
        <p><?= $user['username'] ?></p>
        <div class="button_dangxuat">
          <a href="index.php?page=loguot"><i class="fa-solid fa-arrow-right-from-bracket"></i> Đăng xuất</a>
        </div>
        </div>
      </div>

      <!-- Nội dung phải -->
      <div class="conten2">
        <h4>Quản lý tài khoản</h4>
        <p>Cập nhập thông tin tài khoản</p>
        <div class="box_quanlyprofile">
          <!-- Form thông tin -->
          <div class="thongtin">
           <form action="index.php?page=update_profile" method="post" enctype="multipart/form-data">
    <label class="label_input" for="email">Email</label>
    <input class="input_profile" type="email" name="email" id="email" value="<?= $user['username'] ?>" readonly />

    <label class="label_input" for="fullname">Tên hiển thị</label>
    <input class="input_profile" type="text" name="fullname" id="fullname" value="<?= $user['fullname'] ?>" required />

    <label class="label_radio">Giới tính</label>
    <div class="gender-group">
        <label><input type="radio" name="gender" value="Nam" <?= ($user['gender'] ?? '') == 'Nam' ? 'checked' : '' ?> /> Nam</label>
        <label><input type="radio" name="gender" value="Nữ" <?= ($user['gender'] ?? '') == 'Nữ' ? 'checked' : '' ?> /> Nữ</label>
          <label><input type="radio" name="gender" value="Không xác định" <?= empty($user['gender']) || $user['gender'] == 'Không xác định' ? 'checked' : '' ?> /> Không xác định</label>
    </div>

    <button type="submit">Cập nhật</button>
</form>

          </div>

          <!-- Avatar lớn -->
 <div class="avata">
  <img class="anhtaikhoanconten2" src="assets/img/<?= $user['avatar'] ?>" alt="Avatar lớn" />

  <label for="avatar" class="custom-file-label">Thay đổi ảnh</label>
  <input type="file" name="avatar" id="avatar" accept="image/*" hidden>
</div>


        </div>

        <p class="linkdoimatkhau">
          Đổi mật khẩu, nhấn vào <a href="">đây</a>
        </p>
      </div>
    </div>
  </div>
</body>
</html>
