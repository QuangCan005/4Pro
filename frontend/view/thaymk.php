<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Thay đổi mật khẩu</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: Arial, sans-serif;
      background-color: #0d0d0d;
      color: #fff;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .container {
      width: 100%;
      max-width: 1400px;
      display: flex;
      justify-content: center;
    }

    .change-password-box {
      width: 410px;
      background-color: #1c1c1c;
      padding: 25px;
      border-radius: 10px;
      position: relative;
      box-shadow: 0 0 10px rgba(255, 0, 0, 0.2);
    }

    .change-password-box h2 {
      color: #ff3c3c;
      font-size: 18px;
      margin-bottom: 20px;
    }

    .close-btn {
      position: absolute;
      top: 15px;
      right: 15px;
      font-size: 18px;
      color: #ff3c3c;
      cursor: pointer;
    }

    .form-group {
      margin-bottom: 18px;
    }

    .form-group label {
      font-size: 14px;
      display: block;
      margin-bottom: 6px;
    }

    .form-group input {
      width: 100%;
      padding: 10px;
      border: none;
      border-radius: 6px;
      background-color: #333;
      color: #fff;
      font-size: 14px;
    }

    .submit-btn {
      width: 100%;
      padding: 12px;
      background-color: #ff1a1a;
      border: none;
      border-radius: 6px;
      color: white;
      font-size: 15px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s;
    }

    .submit-btn:hover {
      background-color: #e60000;
    }
    .close-btn {
        color: #e50914;
        font-weight: bold;
        cursor: pointer;
        margin-top: 10px;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="change-password-box">
    <h2>Thay đổi mật khẩu</h2>
    <span class="close-btn" onclick="window.history.back()">X</span>

    <form>
      <div class="form-group">
        <label for="new-password">Mật khẩu mới</label>
        <input type="password" id="new-password" placeholder="Nhập mật khẩu">
      </div>
      <div class="form-group">
        <label for="confirm-password">Xác nhận mật khẩu</label>
        <input type="password" id="confirm-password" placeholder="Nhập lại mật khẩu trên">
      </div>
      <button type="submit" class="submit-btn">Xác nhận</button>
    </form>
  </div>
</div>

</body>
</html>
