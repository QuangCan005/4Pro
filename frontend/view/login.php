<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Đăng Nhập</title>
  <!-- Font Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      background-color: #111;
      color: #fff;
      font-family: "Inter", sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .form-container {
      background-color: #1d1d1d;
      padding: 30px 25px 25px 25px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(255, 0, 0, 0.2);
      width: 100%;
      max-width: 360px;
      position: relative;
    }

    .form-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
    }

    .form-header h2 {
      color: #e50914;
      font-size: 22px;
      margin: 0;
    }

    .close-btn {
      color: #e50914;
      font-weight: bold;
      font-size: 18px;
      cursor: pointer;
    }

    .form-group {
      margin-bottom: 18px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-size: 14px;
      font-weight: 600;
    }

    input {
      width: 94%;
      height: 44px;
      padding: 0 12px;
      border-radius: 6px;
      border: none;
      background-color: #2b2b2b;
      color: #fff;
      font-size: 14px;
    }

    input::placeholder {
      color: #aaa;
    }

    .btn {
      width: 100%;
      background-color: #e50914;
      color: white;
      height: 44px;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .btn:hover {
      background-color: #b20710;
    }

    .switch-link {
      margin-top: 12px;
      text-align: center;
      font-size: 14px;
    }

    .switch-link a {
      color: #e50914;
      text-decoration: none;
      font-weight: 600;
    }

    .switch-link a:hover {
      text-decoration: underline;
    }

    .text-danger {
      color: red;
      display: block;
      margin-bottom: 10px;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="form-container" id="login-form">
    <div class="form-header">
      <h2>Đăng Nhập</h2>
      <span class="close-btn" onclick="window.history.back()">X</span>
    </div>

    <?php if(isset($error)) {echo '<span class="text-danger">'.$error.'</span>';} ?>

    <form action="index.php?page=login" method="post">
      <div class="form-group">
        <label for="username">Email</label>
        <input type="email" name="username" placeholder="Nhập email" required />
      </div>
      <div class="form-group">
        <label for="password">Mật khẩu</label>
        <input type="password" name="password" placeholder="Nhập mật khẩu" required />
      </div>
      <button type="submit" class="btn">Đăng Nhập</button>
    </form>

    <div class="switch-link">
      Chưa có tài khoản? <a href="index.php?page=registerF">Đăng ký</a>
    </div>
    <div class="switch-link">
      <a href="index.php?page=qmk">Quên mật khẩu</a>
    </div>
  </div>
</body>
</html>
