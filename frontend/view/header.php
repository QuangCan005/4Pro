<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title></title>
  <link rel="stylesheet" href="assets/css/header.css">
   <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: "Inter", sans-serif;
      background: #000;
      color: white;
    }

    header {
      background-color: #111;
      color: white;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 20px;
      position: relative;
      z-index: 10;
    }

    .logo img {
      width: 60px;
      height: auto;
    }

    nav {
      display: flex;
      gap: 20px;
      align-items: center;
      position: relative;
    }

    nav a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      padding: 8px 0;
    }

    nav a:hover {
      color: red;
    }

    .dropdown {
      position: relative;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      background-color: #222;
      flex-direction: column;
      padding: 10px 0;
      min-width: 150px;
      z-index: 1000;
    }

    .dropdown-content a {
      padding: 8px 16px;
      color: white;
      white-space: nowrap;
    }

    .dropdown-content a:hover {
      background-color: #333;
      color: red;
    }

    .dropdown:hover .dropdown-content {
      display: flex;
    }

    .icons {
      display: flex;
      align-items: center;
      gap: 15px;
      font-size: 1.2rem;
      color: white;
      position: relative;
    }

    .icons a, .icons i {
      color: white;
      transition: color 0.3s ease;
      cursor: pointer;
    }

    .icons i:hover, .icons a:hover i {
      color: red;
    }

    .search-box {
      display: none;
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      right: 90px;
      background: #111;
      padding: 5px;
      z-index: 999;
      border-radius: 4px;
      box-shadow: 0 2px 5px rgba(255, 0, 0, 0.3);
    }

    .search-box input {
      padding: 5px 10px;
      border: none;
      outline: none;
      background: #222;
      color: white;
      width: 180px;
      border-radius: 4px;
    }

    .suggestion-item {
      padding: 8px;
      cursor: pointer;
      border-bottom: 1px solid #eee;
      color: #fff;
    }

    .suggestion-item:hover {
      background-color: #f0f0f0;
      color: red;
    }
  </style>
</head>
<body>
<div class="container">
<header>
  <a href="index.php?page=home" class="logo"><img src="assets/img/qx_logo.png" alt=""></a>
  <nav>
    <a href="index.php?page=home">Trang Chủ</a>
    <div class="dropdown">
      <a href="index.php?page=select_tl">Thể Loại <i class="fa fa-caret-down"></i></a>
      <div class="dropdown-content">
        <a href="index.php?page=select_tl&the_loai=huyenhuyen">Huyền Huyễn</a>
        <a href="index.php?page=select_tl&the_loai=kinhdi">Kinh dị</a>
        <a href="index.php?page=select_tl&the_loai=tienhiep">Tiên Hiệp</a>
        <a href="index.php?page=select_tl&the_loai=hanhdong">Hành động</a>
        <a href="index.php?page=select_tl&the_loai=hiendai">Hiện Đại</a>
        <a href="index.php?page=select_tl&the_loai=hai">Hài</a>
        <a href="index.php?page=select_tl&the_loai=tinhcam">Tình cảm</a>
      </div>
    </div>
    <a href="index.php?page=lich_chieu">Lịch Chiếu</a>
    <a href="index.php?page=gioi_thieu">Giới Thiệu</a>
  </nav>

  <div class="icons">
    <i class="fa fa-search" id="search-icon"></i>

    <div class="search-box" id="search-box">
      <input type="search" id="searchInput" placeholder="Tìm phim..." autocomplete="off" />
      <div id="suggestions" style="
        display: none;
        position: absolute;
        top: 110%;
        left: 0;
        width: 100%;
        background: white;
        border: 1px solid #ccc;
        border-top: none;
        max-height: 250px;
        overflow-y: auto;
        z-index: 999;">
      </div>
    </div>

    <?php if (isset($_SESSION['users']['avatar'])): ?>
      <a href="index.php?page=profile">
        <img src="assets/img/<?= htmlspecialchars($_SESSION['users']['avatar']) ?>" alt="Avatar"
             style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid #ccc;">
      </a>
    <?php else: ?>
      <a href="index.php?page=login">
        <i class="fa fa-user" style="font-size: 24px;"></i>
      </a>
    <?php endif; ?>
  </div>
</header>
</div>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const searchIcon = document.getElementById('search-icon');
    const searchBox = document.getElementById('search-box');
    const input = document.getElementById("searchInput");
    const suggestionBox = document.getElementById("suggestions");

    // Toggle search box
    searchIcon.addEventListener('click', function (e) {
      e.stopPropagation();
      searchBox.style.display = (searchBox.style.display === "block") ? "none" : "block";
      input.focus();
    });

    // Đóng khi click ra ngoài
    document.addEventListener("click", function (e) {
      if (!searchBox.contains(e.target) && e.target !== searchIcon) {
        suggestionBox.style.display = "none";
        searchBox.style.display = "none";
      }
    });

    // Khi gõ từ khoá
    input.addEventListener("input", function () {
      const keyword = input.value.trim();
      if (!keyword) {
        suggestionBox.innerHTML = "";
        suggestionBox.style.display = "none";
        return;
      }

      fetch(`index.php?page=searchAjax&keyword=${encodeURIComponent(keyword)}`)
        .then(res => res.text())
        .then(data => {
          suggestionBox.innerHTML = data;
          suggestionBox.style.display = "block";
        })
        .catch(() => {
          suggestionBox.innerHTML = "<div class='suggestion-item'>Lỗi khi tìm kiếm</div>";
          suggestionBox.style.display = "block";
        });
    });

    // Click vào gợi ý
    suggestionBox.addEventListener("click", function (e) {
      e.stopPropagation();
      const item = e.target.closest(".suggestion-item");
      if (!item) return;

      const maPhim = item.getAttribute("data-id");
      if (maPhim) {
        window.location.href = `index.php?page=detail&idphim=${maPhim}`;
      } else {
        input.value = item.textContent;
        suggestionBox.style.display = "none";
      }
    });
  });
</script>

</body>
</html>
