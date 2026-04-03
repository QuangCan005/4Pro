<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Home</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  
</head>
<style>
  * {
  font-family: "Inter", sans-serif;
  background-color: #fff;
  padding: 0;
  margin: 0;
  background-color: #111;
}

.container {
  max-width: 1400px;
  margin: 20px auto;
}
a{
  list-style: none;
  text-decoration: none;
}
.title {
  color: #e50914;
  font-size: 20px;
  border-bottom: 2px solid #e50914;
  width: fit-content;
  padding-bottom: 5px;
  margin-bottom: 20px;
}

.box_product_hot {
  display: flex;
  gap: 10px;
  overflow-x: auto;
  scroll-behavior: smooth;
  overflow-y: hidden;
}

.box_product_hot::-webkit-scrollbar {
  display: none; 
}
.product_hot_img img {
  width: 250px;
  height: 350px;
  border-radius: 20px;
  display: block;
  transition: transform 0.3s ease,  filter 0.3s ease;
  user-select: none;
  
}

img {
  -webkit-user-drag: none; 
}
.img_product_hot{
    overflow: hidden;
}
.product_hot_img img:hover {
  transform: scale(1.05);
  filter: sepia(60%) brightness(110%) saturate(120%);
}
.product_hot_right  {
  clip-path: polygon(
    94.239% 100%, 5.761% 100%, 5.761% 100%, 4.826% 99.95%,
    3.94% 99.803%, 3.113% 99.569%, 2.358% 99.256%, 1.687% 98.87%,
    1.111% 98.421%, .643% 97.915%, .294% 97.362%, .075% 96.768%,
    0 96.142%, 0 3.858%, 0 3.858%, .087% 3.185%, .338% 2.552%,
    .737% 1.968%, 1.269% 1.442%, 1.92% .984%, 2.672% .602%,
    3.512% .306%, 4.423% .105%, 5.391% .008%, 6.4% .024%,
    94.879% 6.625%, 94.879% 6.625%, 95.731% 6.732%, 96.532% 6.919%,
    97.272% 7.178%, 97.942% 7.503%, 98.533% 7.887%, 99.038% 8.323%,
    99.445% 8.805%, 99.747% 9.326%, 99.935% 9.88%, 100% 10.459%,
    100% 96.142%, 100% 96.142%, 99.925% 96.768%, 99.706% 97.362%,
    99.357% 97.915%, 98.889% 98.421%, 98.313% 98.87%, 97.642% 99.256%,
    96.887% 99.569%, 96.06% 99.803%, 95.174% 99.95%, 94.239% 100%
  );
}

.product_hot_left {
  clip-path: polygon(
    5.761% 100%, 94.239% 100%, 94.239% 100%, 95.174% 99.95%,
    96.06% 99.803%, 96.887% 99.569%, 97.642% 99.256%, 98.313% 98.87%,
    98.889% 98.421%, 99.357% 97.915%, 99.706% 97.362%, 99.925% 96.768%,
    100% 96.142%, 100% 3.858%, 100% 3.858%, 99.913% 3.185%,
    99.662% 2.552%, 99.263% 1.968%, 98.731% 1.442%, 98.08% .984%,
    97.328% .602%, 96.488% .306%, 95.577% .105%, 94.609% .008%,
    93.6% .024%, 5.121% 6.625%, 5.121% 6.625%, 4.269% 6.732%,
    3.468% 6.919%, 2.728% 7.178%, 2.058% 7.503%, 1.467% 7.887%,
    .962% 8.323%, .555% 8.805%, .253% 9.326%, .065% 9.88%, 0 10.459%,
    0 96.142%, 0 96.142%, .075% 96.768%, .294% 97.362%, .643% 97.915%,
    1.111% 98.421%, 1.687% 98.87%, 2.358% 99.256%, 3.113% 99.569%,
    3.94% 99.803%, 4.826% 99.95%, 5.761% 100%
  );
}
.trend_info {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-top: 20px;
}

.trend_text_title {
  display: flex;
  flex-direction: column; 
}
.trend_number{
    line-height: 1;
    font-size: 3.5em;
    font-weight: 800;
    font-style: italic;
    background: linear-gradient(39deg, #fecf59, #fff1cc);
    -webkit-background-clip: text !important;
    background-clip: text !important;
    -webkit-text-fill-color: transparent !important;
    color: #fff0;
    margin-right: .5rem;
    flex-shrink: 0;
    width: 69px;
    display: flex;
    align-items: center;
    justify-content: center;
    user-select: none;
}
.trend_title_vn{
    font-size: 1.4rem;
    font-weight: 700;
    margin-bottom: .25rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    color: #fff;
    margin-top: 0;
    display: block;
    text-overflow: ellipsis;
    max-width: 160px; 
    user-select: none;
    
}
.trend_title_eng{
    color: #9ca3af;
    font-size: 1rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-bottom: .25rem;
    display: block;
    user-select: none;
    max-width: 100px;
}
.tab_choose_time{
  margin-top: 40px;
}
.tab_choose_time ul {
  display: flex;
  list-style: none;
  gap: 5px;
  padding: 10px;
  justify-content: space-between;
}

.tab_choose_time li {
  flex: 1;
}

.tab_choose_time li a {
  display: block;
  width: 100%;
  padding: 20px 0;
  background-color: #e50914;
  color: white;
  text-align: center;
  border-radius: 5px;
  text-decoration: none;
  font-weight: bold;
  transition: 0.3s;
}

.tab_choose_time li a:hover {
  background-color: #b50710;
}

.phim_theo_ngay {
    padding: 40px 20px;
    background-color: #121212;
}

.ds_phim {
    display: grid;
    grid-template-columns: repeat(6,1fr);
    justify-content: center;
    gap: 24px;
}

.item {
    width: 200px;
    background: #1f1f1f;
    border-radius: 10px;
    overflow: hidden;
    font-family: 'Arial', sans-serif;
    color: #fff;
    position: relative;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
    transition: transform 0.3s ease;
}

.item img {
    width: 100%;
    height: 270px;
    object-fit: cover;
    border-bottom: 1px solid #333;
    
} 
.item:hover img{
  filter: sepia(60%) brightness(110%) saturate(120%);
  
}
.item h3 {
    font-size: 16px;
    font-weight: bold;
    margin: 8px 10px 2px;
    color: #fff;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    background: none;
}
.item:hover h3{
   background: linear-gradient(39deg, #fecf59, #fff1cc);
    -webkit-background-clip: text !important;
    background-clip: text !important;
    -webkit-text-fill-color: transparent !important;
    cursor: pointer;
}
.item p {
    font-size: 13px;
    color: #aaa;
    margin: 0 10px 10px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    background: none;
}
.btn-datve {
    display: inline-block;
    margin: 10px;
    padding: 8px 16px;
    background-color: #ff3c3c;
    color: white;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    transition: background 0.3s ease;
}

.btn-datve:hover {
    background-color: #e32b2b;
}

    #chat-toggle {
      position: fixed;
      bottom: 20px;
      right: 20px;
      width: 60px;
      height: 60px;
      border-radius: 50%;
      color: white;
      font-size: 28px;
      border: none;
      cursor: pointer;
      z-index: 1001;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }

    .chatbox {
      position: fixed;
      bottom: 90px;
      right: 20px;
      width: 360px;
      height: 540px;
      background: #1d1d1d;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 0 12px rgba(255, 0, 0, 0.2);
      display: none;
      flex-direction: column;
      z-index: 1000;
    }

    .chat-header {
      background: #e50914;
      padding: 15px;
      text-align: center;
      font-weight: bold;
      position: relative;
      color: white;
    }

    .close-chat {
      position: absolute;
      top: 12px;
      right: 15px;
      background: transparent;
      color: white;
      font-size: 18px;
      border: none;
      cursor: pointer;
    }

    .suggestions {
      padding: 10px;
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      background: #222;
      justify-content: center;
    }

    .suggestions button {
      background: #333;
      color: #fff;
      border: none;
      border-radius: 20px;
      padding: 6px 14px;
      font-size: 13px;
      cursor: pointer;
      transition: 0.2s;
    }

    .suggestions button:hover {
      background: #e50914;
    }

    .chat-body {
      flex: 1;
      padding: 10px;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .message {
      padding: 10px 14px;
      border-radius: 14px;
      max-width: 75%;
      font-size: 14px;
    }

    .user {
      align-self: flex-end;
      background: #e50914;
    }

    .bot {
      align-self: flex-start;
      background: #333;
    }

    .chat-input {
      display: flex;
      border-top: 1px solid #333;
    }

    .chat-input input {
      flex: 1;
      padding: 12px;
      border: none;
      background: #222;
      color: #fff;
      font-size: 14px;
    }

    .chat-input button {
      background: #e50914;
      color: #fff;
      border: none;
      padding: 12px 16px;
      cursor: pointer;
    }

</style>
<body>  
     <div class="container"> 
  <h1 class="title">Đang thịnh hành</h1>
     <div class="box_product_hot">
    <!-- hot -->
    <div class="product_hot_right">
      <div class="product_hot_img">
        <a href="index.php?page=detail&idphim=<?= $layPhimhot[0]['MaPhim'] ?>" class="img_product_hot">
          <img src="assets/img/<?= $layPhimhot[0]['image'] ?>" alt="">
        </a>
        <div class="trend_info">
          <div class="trend_number"><?= $layPhimhot[0]['bang_xep_hang'] ?></div>
          <div class="trend_text_title">
            <div class="trend_title_vn"><?= $layPhimhot[0]['TenPhim'] ?></div>
            <div class="trend_title_eng"><?= $layPhimhot[0]['ten_phim_nn'] ?></div>
          </div>
        </div>
      </div>
    </div>

    <!-- hot -->
    <div class="product_hot_left">
      <div class="product_hot_img">
        <a href="index.php?page=detail&idphim=<?= $layPhimhot[1]['MaPhim'] ?>" class="img_product_hot">
          <img src="assets/img/<?= $layPhimhot[1]['image'] ?>" alt="">
        </a>
        <div class="trend_info">
          <div class="trend_number"><?= $layPhimhot[1]['bang_xep_hang'] ?></div>
          <div class="trend_text_title">
            <div class="trend_title_vn"><?= $layPhimhot[1]['TenPhim'] ?></div>
            <div class="trend_title_eng"><?= $layPhimhot[1]['ten_phim_nn'] ?></div>
          </div>
        </div>
      </div>
    </div>

    <!-- hot -->
    <div class="product_hot_right">
      <div class="product_hot_img">
        <a href="index.php?page=detail&idphim=<?= $layPhimhot[2]['MaPhim'] ?>" class="img_product_hot">
          <img src="assets/img/<?= $layPhimhot[2]['image'] ?>" alt="">
        </a>
        <div class="trend_info">
          <div class="trend_number"><?= $layPhimhot[2]['bang_xep_hang'] ?></div>
          <div class="trend_text_title">
            <div class="trend_title_vn"><?= $layPhimhot[2]['TenPhim'] ?></div>
            <div class="trend_title_eng"><?= $layPhimhot[2]['ten_phim_nn'] ?></div>
          </div>
        </div>
      </div>
    </div>

    <!-- hot -->
    <div class="product_hot_left">
      <div class="product_hot_img">
        <a href="index.php?page=detail&idphim=<?= $layPhimhot[3]['MaPhim'] ?>" class="img_product_hot">
          <img src="assets/img/<?= $layPhimhot[3]['image'] ?>" alt="">
        </a>
        <div class="trend_info">
          <div class="trend_number"><?= $layPhimhot[3]['bang_xep_hang'] ?></div>
          <div class="trend_text_title">
            <div class="trend_title_vn"><?= $layPhimhot[3]['TenPhim'] ?></div>
            <div class="trend_title_eng"><?= $layPhimhot[3]['ten_phim_nn'] ?></div>
          </div>
        </div>
      </div>
    </div>

    <!-- hot -->
    <div class="product_hot_right">
      <div class="product_hot_img">
        <a href="index.php?page=detail&idphim=<?= $layPhimhot[4]['MaPhim'] ?>" class="img_product_hot">
          <img src="assets/img/<?= $layPhimhot[4]['image'] ?>" alt="">
        </a>
        <div class="trend_info">
          <div class="trend_number"><?= $layPhimhot[4]['bang_xep_hang'] ?></div>
          <div class="trend_text_title">
            <div class="trend_title_vn"><?= $layPhimhot[4]['TenPhim'] ?></div>
            <div class="trend_title_eng"><?= $layPhimhot[4]['ten_phim_nn'] ?></div>
          </div>
        </div>
      </div>
    </div>

    <!-- hot -->
    <div class="product_hot_left">
      <div class="product_hot_img">
        <a href="index.php?page=detail&idphim=<?= $layPhimhot[5]['MaPhim'] ?>" class="img_product_hot">
          <img src="assets/img/<?= $layPhimhot[5]['image'] ?>" alt="">
        </a>
        <div class="trend_info">
          <div class="trend_number"><?= $layPhimhot[5]['bang_xep_hang'] ?></div>
          <div class="trend_text_title">
            <div class="trend_title_vn"><?= $layPhimhot[5]['TenPhim'] ?></div>
            <div class="trend_title_eng"><?= $layPhimhot[5]['ten_phim_nn'] ?></div>
          </div>
        </div>
      </div>
    </div>

    <!-- hot -->
    <div class="product_hot_right">
      <div class="product_hot_img">
        <a href="index.php?page=detail&idphim=<?= $layPhimhot[6]['MaPhim'] ?>" class="img_product_hot">
          <img src="assets/img/<?= $layPhimhot[6]['image'] ?>" alt="">
        </a>
        <div class="trend_info">
          <div class="trend_number"><?= $layPhimhot[6]['bang_xep_hang'] ?></div>
          <div class="trend_text_title">
            <div class="trend_title_vn"><?= $layPhimhot[6]['TenPhim'] ?></div>
            <div class="trend_title_eng"><?= $layPhimhot[6]['ten_phim_nn'] ?></div>
          </div>
        </div>
      </div>
    </div>

    <!-- hot -->
    <div class="product_hot_left">
      <div class="product_hot_img">
        <a href="index.php?page=detail&idphim=<?= $layPhimhot[7]['MaPhim'] ?>" class="img_product_hot">
          <img src="assets/img/<?= $layPhimhot[7]['image'] ?>" alt="">
        </a>
        <div class="trend_info">
          <div class="trend_number"><?= $layPhimhot[7]['bang_xep_hang'] ?></div>
          <div class="trend_text_title">
            <div class="trend_title_vn"><?= $layPhimhot[7]['TenPhim'] ?></div>
            <div class="trend_title_eng"><?= $layPhimhot[7]['ten_phim_nn'] ?></div>
          </div>
        </div>
      </div>
    </div>

    <!-- hot -->
    <div class="product_hot_right">
      <div class="product_hot_img">
        <a href="index.php?page=detail&idphim=<?= $layPhimhot[8]['MaPhim'] ?>" class="img_product_hot">
          <img src="assets/img/<?= $layPhimhot[8]['image'] ?>" alt="">
        </a>
        <div class="trend_info">
          <div class="trend_number"><?= $layPhimhot[8]['bang_xep_hang'] ?></div>
          <div class="trend_text_title">
            <div class="trend_title_vn"><?= $layPhimhot[8]['TenPhim'] ?></div>
            <div class="trend_title_eng"><?= $layPhimhot[8]['ten_phim_nn'] ?></div>
          </div>
        </div>
      </div>
    </div>

    <!-- hot -->
    <div class="product_hot_left">
      <div class="product_hot_img">
        <a href="index.php?page=detail&idphim=<?= $layPhimhot[9]['MaPhim'] ?>" class="img_product_hot">
          <img src="assets/img/<?= $layPhimhot[9]['image'] ?>" alt="">
        </a>
        <div class="trend_info">
          <div class="trend_number"><?= $layPhimhot[9]['bang_xep_hang'] ?></div>
          <div class="trend_text_title">
            <div class="trend_title_vn"><?= $layPhimhot[9]['TenPhim'] ?></div>
            <div class="trend_title_eng"><?= $layPhimhot[9]['ten_phim_nn'] ?></div>
          </div>
        </div>
      </div>
    </div>
</div>

  <div class="tab_choose_time">
    <ul>
        <li><a href="index.php?page=showByTime&time=08:00" >8h sáng</a></li>
        <li><a href="index.php?page=showByTime&time=12:00">12h trưa</a></li>
        <li><a href="index.php?page=showByTime&time=15:00" >3h chiều</a></li>
        <li><a href="index.php?page=showByTime&time=19:00" >7h tối</a></li>
        <li><a href="index.php?page=showByTime&time=22:00" >10h tối</a></li>
        <li><a href="index.php?page=showByTime&time=23:00" >11h tối</a></li>
    </ul>
</div>
  <div class="phim_theo_ngay">
    <?php if (!empty($tp)) : ?>
        <div class="ds_phim">
            <?php foreach ($tp as $phim) : ?>
                <div class="item">
                    <img src="assets/img/<?= $phim['image'] ?>" alt="">
                   <a href="index.php?page=detail&idphim=<?= $phim['MaPhim'] ?>"><h3><?= $phim['TenPhim'] ?></h3></a>  
                    <p>Giá: <?= number_format($phim['GiaVe']) ?>đ</p>
                 <?php if (isset($_SESSION['user'])): ?>
    <a href="index.php?page=seat" class="btn-datve">Đặt vé</a>
<?php else: ?>
    <a href="index.php?page=login" class="btn-datve" onclick="return confirm('Bạn cần đăng nhập để đặt vé.');">Đặt vé</a>
<?php endif; ?>

                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
    
    <?php endif; ?>
</div>

 <div class="phim_theo_ngay">
    <?php if (!empty($allHome)) : ?>
        <div class="ds_phim">
            <?php foreach ($allHome as $p) : ?>
                <div class="item">
                    <img src="assets/img/<?= $p['image'] ?>" alt="">
                      <a href="index.php?page=detail&idphim=<?= $p['MaPhim'] ?>"><h3><?= $p['TenPhim'] ?></h3></a> 
                    <p>Giá: <?= number_format($p['GiaVe']) ?>đ</p>
                   <?php if (isset($_SESSION['users'])): ?>
    <a href="index.php?page=seat" class="btn-datve">Đặt vé</a>
<?php else: ?>
    <a href="index.php?page=login" class="btn-datve" onclick="return confirm('Bạn cần đăng nhập để đặt vé.');">Đặt vé</a>
<?php endif; ?>

                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
    <?php endif; ?>
</div>

</div>


<button id="chat-toggle"><i class="fa-solid fa-comment"></i></button>


<div class="chatbox" id="chatbox">
  <div class="chat-header">
    Hỗ trợ trực tuyến
    <button class="close-chat" onclick="toggleChat()">×</button>
  </div>

  <div class="suggestions">
  <button onclick="sendQuestion('Tôi không đặt được vé')">Tôi không đặt được vé</button>
  <button onclick="sendQuestion('Lịch chiếu hôm nay?')">Lịch chiếu hôm nay?</button>
  <button onclick="sendQuestion('Cách thanh toán?')">Cách thanh toán?</button>
  <button onclick="sendQuestion('Cách để chat với admin?')">Cách để chat với admin?</button>
</div>


  <div class="chat-body" id="chat-body"></div>

  <div class="chat-input">
    <input type="text" id="user-input" placeholder="Nhập tin nhắn...">
    <button onclick="sendMessage()">Gửi</button>
  </div>
</div>


 <script src="assets/js/home.js"></script>
 <script>
  const chatbox = document.getElementById("chatbox");
  const toggleBtn = document.getElementById("chat-toggle");
  const chatBody = document.getElementById("chat-body");

  const responses = {
    "Tôi không đặt được vé": "Bạn vui lòng kiểm tra lại mạng hoặc thử load lại trang. Nếu vẫn không đặt được, hãy chat trực tiếp với admin.",
    "Lịch chiếu hôm nay?": "Bạn có thể xem lịch chiếu tại mục 'Lịch chiếu' trên thanh menu hoặc trang chủ.",
    "Cách thanh toán?": "Bạn có thể thanh toán qua ví Momo, ZaloPay, thẻ ngân hàng hoặc trực tiếp tại rạp.",
    "Cách để chat với admin?": "Bạn có thể chat liên hệ admin."
  };

  const adminKeywords = [
    "chat admin",
    "gặp người thật",
    "hỗ trợ trực tiếp",
    "chat với admin",
    "liên hệ admin"
  ];

  function toggleChat() {
    chatbox.style.display = chatbox.style.display === "flex" ? "none" : "flex";
  }

  toggleBtn.addEventListener("click", toggleChat);

  function addMessage(content, sender = "bot") {
    const msg = document.createElement("div");
    msg.classList.add("message", sender);
    msg.textContent = content;
    chatBody.appendChild(msg);
    chatBody.scrollTop = chatBody.scrollHeight;
  }

  function sendQuestion(question) {
    addMessage(question, "user");

    if (checkAdminKeyword(question)) {
      setTimeout(() => {
        window.open("https://t.me/tuantienty07", "_blank");
      }, 600);
      return;
    }

    setTimeout(() => {
      const answer = responses[question] || "Xin lỗi, tôi chưa có thông tin về câu hỏi này.";
      addMessage(answer, "bot");
    }, 500);
  }

  function sendMessage() {
    const input = document.getElementById("user-input");
    const message = input.value.trim();
    if (message === "") return;

    addMessage(message, "user");

    if (checkAdminKeyword(message)) {
      setTimeout(() => {
        window.open("https://t.me/tuantienty07", "_blank");
      }, 600);
      input.value = "";
      return;
    }

    setTimeout(() => {
      const fallback = "Câu hỏi của bạn đã được ghi nhận. Vui lòng chờ admin phản hồi hoặc chọn một câu hỏi thường gặp bên trên.";
      addMessage(fallback, "bot");
    }, 1000);

    input.value = "";
  }

  function checkAdminKeyword(message) {
    return adminKeywords.some(keyword =>
      message.toLowerCase().includes(keyword)
    );
  }
 </script>

</body>
</html>

