<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quên mật khẩu</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Jost:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<style>
    body {
  margin: 0;
  padding: 0;
    font-family: "Inter", sans-serif;
  background-color: #111;
  color: #fff;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

.form-wrapper {
  background-color: #1d1d1d;
  padding: 25px 30px;
  border-radius: 10px;
  width: 350px;
  box-shadow: 0 0 10px rgba(255, 0, 0, 0.2);
}

.form-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.form-header h2 {
  color: #e50914;
  margin: 0;
}

.close-btn {
  color: #e50914;
  font-weight: bold;
  cursor: pointer;
}

label {
  display: block;
  margin-bottom: 6px;
  font-weight: bold;
}

input[type="text"],
input[type="email"] {
  width: 100%;
  background-color: #2b2b2b;
  border: none;
  border-radius: 5px;
  color: #fff;
  margin-bottom: 15px;
}

.email-box {
  display: flex;
  gap: 10px;
}

.email-box input {
  flex: 1;
}

.btn-send {
  background-color: #e50914;
  border: none;
  color: #fff;
  border-radius: 5px;
  cursor: pointer;
  width: 20%;
  height: 44px;
}
input{
    height: 44px;
}
.btn-submit {
  width: 100%;
  background-color: #e50914;
  border: none;
  height: 44px;
  border-radius: 5px;
  font-weight: bold;
  color: #fff;
  margin-top: 10px;
  cursor: pointer;
}

.form-footer {
  text-align: center;
  margin-top: 15px;
  font-size: 14px;
}

.form-footer a {
  color: #e50914;
  text-decoration: none;
  font-weight: bold;
}

</style>
<body>
  <div class="form-wrapper">
    <div class="form-box">
      <div class="form-header">
        <h2>Quên mật khẩu</h2>
        <span class="close-btn" onclick="window.history.back()">X</span>
      </div>
      <form method="post" action="index.php?page=thaymk">
        <label for="fullname">Họ tên</label>
        <input type="text" id="fullname" placeholder="Nhập họ tên">

        <label for="email">Email</label>
        <div class="email-box">
          <input type="email" id="email" placeholder="Nhập email">
          <button type="button" class="btn-send">Gửi mã</button>
        </div>

        <label for="code">Mã xác nhận</label>
        <input type="text" id="code" placeholder="Nhập mã">

        <button type="submit" class="btn-submit">Tiếp tục</button>
      </form>
      <div class="form-footer">
        <span>Quay lại ? <a href="#">Đăng nhập</a></span>
      </div>
    </div>
  </div>
</body>
</html>
