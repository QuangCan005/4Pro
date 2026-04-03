<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">
  <style>
    body {
      background-color: #121212;
      color: #f0f0f0;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 1400px;
      margin: 0 auto;
    }
    h2 {
      margin-bottom: 20px;
      color: #ffc107;
      font-weight: 600;
    }
    .table th, .table td {
      vertical-align: middle !important;
      text-align: center;
      font-size: 13px;
      white-space: nowrap;
    }
    .table-dark th {
      background-color: #1f1f1f;
      color: #ffc107;
    }
    .table-dark td {
      background-color: #181818;
    }
    .table-hover tbody tr:hover {
      background-color: #272727;
      transition: background-color 0.2s ease;
    }
    img {
      width: 70px;
      height: auto;
      border-radius: 6px;
      object-fit: cover;
    }
    video {
      width: 100px;
      height: auto;
      border-radius: 6px;
    }
    .btn-sm {
      margin: 1px;
    }
    @media (max-width: 1200px) {
      .table th, .table td {
        font-size: 11px;
        padding: 4px;
      }
      img, video {
        width: 50px;
      }
    }
  </style>
</head>
<body class="bg-dark text-white">
  <div class="container mt-5">
      <div class="table-responsive">
        <table class="table table-dark table-hover text-white">
          <thead>
            <tr>
              <th>Mã phim</th>
              <th>Ảnh phim</th>
              <th>Tên phim</th>
              <th>Giá vé</th>
              <th>Giờ chiếu</th>
              <th>Thể loại</th>
              <th>Bảng xếp hạng</th>
              <th>Tên phim nước ngoài</th>
              <th>Mô tả</th>
              <th>Thời lượng</th>
              <th>Trailer</th>
              <th>Chức năng</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($all as $phim): ?>
              <tr>
                <td><?= htmlspecialchars($phim['MaPhim']) ?></td>
                <td>
                  <?php if (!empty($phim['image'])): ?>
                    <img src="assets/img/<?= htmlspecialchars($phim['image']) ?>" alt="Poster">
                  <?php else: ?>
                    <span class="text-muted">Chưa có</span>
                  <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($phim['TenPhim']?? '') ?></td>
                <td><?= number_format($phim['GiaVe']?? '') ?>₫</td>
                <td><?= htmlspecialchars($phim['GioChieu']?? '') ?></td>
                <td><?= htmlspecialchars($phim['the_loai']?? '') ?></td>
                <td><?= htmlspecialchars($phim['bang_xep_hang']?? '') ?></td>
                <td><?= htmlspecialchars($phim['ten_phim_nn']?? '') ?></td>
                <td>
                  <?php 
                    $mo_ta = strip_tags($phim['mo_ta']?? ''); 
                    echo strlen($mo_ta) > 40 ? substr($mo_ta, 0, 40) . '...' : $mo_ta;
                  ?>
                </td>
                <td><?= htmlspecialchars($phim['thoi_luong_phim']?? '') ?></td>
                <td>
                  <?php if (!empty($phim['trailer'])): ?>
                    <video controls>
                      <source src="assets/trailer/<?= htmlspecialchars($phim['trailer']?? '') ?>" type="video/mp4">
                      Trình duyệt không hỗ trợ video.
                    </video>
                  <?php else: ?>
                    <span class="text-muted">Chưa có</span>
                  <?php endif; ?>
                </td>
                <td>
                  <a href="admin.php?page=themve&idphim=<?= urlencode($phim['MaPhim']) ?>" class="btn btn-outline-success btn-sm">Thêm</a>
                  <a href="admin.php?page=sua_phim&idphim=<?= urlencode($phim['MaPhim']) ?>" class="btn btn-outline-warning btn-sm">Sửa</a>
                  <a href="admin.php?page=xoa&idphim=<?= urlencode($phim['MaPhim']) ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Xác nhận xóa phim?')">Xóa</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
  </div>
</body>
</html>
