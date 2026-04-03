<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Footer</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Maven+Pro:wght@400..900&family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Playpen+Sans+Arabic:wght@100..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Share+Tech&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      padding: 0;
      margin: 0;
      font-family: "Inter", sans-serif;
    }

    body {
      background-color: #000;
      color: #fff;
    }

    .container {
      max-width: 1400px;
      margin: 0 auto;
    }

    footer {
      background-color: #111;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
      padding: 50px 20px;
    }

    .footer_logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .footer_logo h3 {
      color: #e50914;
      font-size: 24px;
    }

    .footer-column h4 {
      margin-bottom: 15px;
      font-size: 20px;
      color: #e50914;
    }

    .footer-column p {
      margin: 10px 0;
      line-height: 1.5;
    }

    .contact-item {
      margin: 10px 0;
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 14px;
    }

    .contact-item a {
      text-decoration: none;
      color: #fff;
      transition: color 0.3s ease;
    }

    .contact-item a:hover {
      color: #e50914;
    }

    .social-icons a {
      display: inline-block;
      margin-right: 10px;
      color: #fff;
      font-size: 18px;
      transition: color 0.3s ease;
    }

    .social-icons a:hover {
      color: #e50914;
    }

    form input, form textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 10px;
      border: none;
      border-radius: 4px;
      background-color: #747373;
     
    }
    input::placeholder,
    textarea::placeholder {
    color: #fff; 
    opacity: 1;
}
    form button {
      padding: 10px 20px;
      background-color: #e50914;
      color: #fff;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    form button:hover {
      background-color: #ff1f1f;
    }

    .copyright {
      grid-column: 1 / -1;
      text-align: center;
      margin-top: 30px;
      font-size: 14px;
      color: #777;
    }
  </style>
</head>
<body>
  <div class="container">
    <footer>
      <div class="footer-column">
        <div class="footer_logo">
          <img src="assets/img/qx_logo.png" alt="Logo" width="60px" />
          <h3>Rạp Chiếu Phim</h3>
        </div>
        <p>Trang web chính thức của hệ thống rạp chiếu phim trên toàn quốc. Mang đến trải nghiệm mượt mà cho người dùng.</p>
        <div class="social-icons">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-google-plus-g"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-rss"></i></a>
          <a href="#"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>

      <div class="footer-column">
        <h4>Thông tin liên hệ</h4>
        <div class="contact-item">
          <i class="fas fa-phone"></i>
          <span>0389232813 (Mr.Được)</span>
        </div>
        <div class="contact-item">
          <i class="fas fa-phone"></i>
          <span>0367480026 (Mr.Tuấn)</span>
        </div>
        <div class="contact-item">
          <i class="fas fa-envelope"></i>
          <span>viducduoc.facebook@gmail.com</span>
        </div>
        <div class="contact-item">
          <i class="fas fa-envelope"></i>
          <span>vantuan0326@gmail.com</span>
        </div>
        <div class="contact-item">
          <i class="fa-solid fa-address-card"></i>
          <span>Hỗ trợ từ 7h-23h các ngày trong tuần.</span>
        </div>
      </div>

      <div class="footer-column">
        <h4>Trang</h4>
        <div class="contact-item"><a href="#">Trang Chủ</a></div>
        <div class="contact-item"><a href="#">Thể Loại</a></div>
        <div class="contact-item"><a href="#">Lịch Chiếu</a></div>
        <div class="contact-item"><a href="#">Giới Thiệu</a></div>
      </div>

      <div class="footer-column">
        <h4>Gửi Liên Hệ Trực Tiếp</h4>
        <form>
          <input type="email" placeholder="Email" required>
          <textarea placeholder="Message" rows="4" required></textarea>
          <button type="submit">Gửi</button>
        </form>
      </div>

      <div class="copyright">
        <p>Copyright © 2025 4Bro Tickets Media. All rights reserved.</p>
      </div>
    </footer>
  </div>
</body>
</html>
