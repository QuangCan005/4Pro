<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <style>
    body {
    font-family: "Inter", sans-serif;
 background-color: #111;
  margin: 0;
}

.container {
  max-width: 1400px;
  margin: 0 auto;

  background-color: #111;
}
.left-column {
  color: aliceblue;
  text-align: center;
}
.right-column {
  color: aliceblue;
  text-align: center;
}
.left-column > h2,
.right-column > h2 {
  color: #e50914;
  margin: 0;
  padding: 20px 0;
}
.founders {
  display: flex;
  gap: 20px;
  border-radius: 5px;
  padding: 20px;
}

.left-column > p {
  margin: 0;
  padding: 20px;
  text-align: left;
  line-height: 1.6;
  text-indent: 2em;
  word-spacing: 4px;
}
.founder {
  width: 82%;
  background: #374151;
  padding: 15px;
  border-radius: 10px;
  text-align: center;
  border-radius: 5px;
}

.founder img {
  width: 200px;
  height: 200px;
  border-radius: 50%;
  object-fit: cover;
  transition: transform 0.3s ease;
}
.founder img:hover {
  object-fit: cover;
  transform: scale(2);
}
.avata {
  overflow: hidden;
  width: 200px;
  height: 200px;
  border-radius: 50%;
}

  </style>
  <body>
    <main>
      <div class="container">
        <div class="container-column">
          <div class="right-column">
            <h2>Các nhà sáng lập</h2>

            <div class="founders">
              <div class="founder">
                <div class="avata"><img src="assets/img/tuan.jpg" alt="Hoàng Văn Tuấn" /></div>
                <h4>Hoàng Văn Tuấn</h4>
                <p>
                  CEO – Nhà sáng lập chính, định hướng phát triển toàn diện.
                </p>
              </div>
              <div class="founder">
                <div class="avata"><img src="assets/img/duoc.jpg" alt="Vi Đức Được" /></div>
                <h4>Vi Đức Được</h4>
                <p>CTO – Chịu trách nhiệm nền tảng công nghệ và sản phẩm.</p>
              </div>
              <div class="founder">
                <div class="avata"><img src="assets/img/dung.jpg" alt="Vũ Văn Dũng" /></div>
                <h4>Vũ Văn Dũng</h4>
                <p>PLD – Phó s lãnh đạo.</p>
              </div>
              <div class="founder">
                <div class="avata"><img src="assets/img/duc 111.jpg" alt="Trần Anh Đức" /></div>
                <h4>Trần Anh Đức</h4>
                <p>PLD - Phó phó s lãnh đạo .</p>
              </div>  
              <div class="founder">
                <div class="avata"><img src="assets/img/quang.jpg" alt="Lục Minh Quang" /></div>
                <h4>Lục Minh Quang</h4>
                <p>BTBNG – Bộ trưởng bộ ngoại giao.</p>
              </div>
            </div>
          </div>
          <div class="left-column">
            <h2>Thời gian ra đời</h2>
            <p>
              Trên 4Pro Tickets Thế giới điện ảnh Trung Quốc – Đa dạng, cuốn hút,
              Phim Trung Quốc tà đậm chất văn hóa – nay đã có mặt trên 4Pro
              Tickets! Từ ngày 07/05/2025, 4Pro Tickets chính thức mở rộng hợp
              tác với các rạp chiếu hàng đầu để mang đến cho khán giả Việt Nam
              những bộ phim Trung Quốc hot nhất, mới nhất và được mong chờ nhất.
              Các thể loại nổi bật: Cổ trang - Xuyên không - Tiên hiệp: 
              Đắm chìm trong những khung cảnh huyền ảo, lãng mạn như Trường
              Nguyệt Tẫn Minh, Trầm Vụn Hương Phai... Tình cảm hiện đại: Khai
              thác sâu cảm xúc, tình yêu và cuộc sống, như Em Là Niềm Kiêu Hãnh
              Của Anh, Chiếc Bật Lửa Và Váy Công Chúa... Trinh thám – Hành
              động – Kịch tính: Hấp dẫn, hồi hộp với Ly Ca Hành, Kẻ Truy Tìm Sự
              Thật… Thanh xuân vườn trường – Idol – Âm nhạc: Dành cho fan trẻ
              yêu thích sự nhẹ nhàng và mơ mộng. Tại sao nên đặt vé phim
              Trung Quốc qua 4Pro Tickets? Cập nhật nhanh các suất chiếu mới
              nhất từ các rạp lớn trên toàn quốc Có trailer, mô tả chi tiết,
              đánh giá và phụ đề rõ ràng Đặt vé dễ dàng chỉ trong vài bước
              Theo dõi lịch công chiếu & tin tức phim mới ngay trên nền tảng
              Tận hưởng thế giới điện ảnh Hoa ngữ trọn vẹn hơn cùng 4Pro Tickets
              – nơi hội tụ cảm xúc và đam mê! Hãy là người đầu tiên đặt vé và
              thưởng thức các siêu phẩm Trung Quốc ngay hôm nay.
            </p>
          </div>
        </div>
      </div class="container-column">
      <div class="box_giothieu">
        <div class="content">
          <p></p>
        </div>
      </div>
    </main>
  </body>
</html>
