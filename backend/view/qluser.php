
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">
  <style>
    img {
      width: 100px;
    }
  </style>
</head>
<body class="bg-dark text-white">
  <div class="container mt-5">
   

      <table class="table table-dark table-hover text-white">
        <thead>
          <tr>
            <th>Mã người dùng</th>
            <th>Tên đăng nhập </th>
            <th>Họ và Tên</th>
            <th>email</th>
            <th>mật khẩu</th>
            <th>Chức năng</th>
          </tr>
        </thead>
        <tbody>
         <?php foreach ($alluser as $nd): ?>
<tr>
  <td><?= $nd['id'] ?></td>
  <td>
    <img src="assets/img/<?= htmlspecialchars($nd['avatar']) ?>" alt="Avatar" style="width: 60px; border-radius: 50%;">
    <form action="admin.php?page=upload_avatar" method="post" enctype="multipart/form-data" class="mt-2">
      <input type="hidden" name="user_id" value="<?= $nd['id'] ?>">
      <input type="file" name="avatar" accept="image/*" required>
      <button type="submit" class="btn btn-sm btn-outline-info mt-1">Cập nhật ảnh</button>
    </form>
  </td>
  <td><?= $nd['username'] ?></td>
  <td><?= $nd['fullname'] ?></td>
  <td><?= $nd['password'] ?></td>
  <td>
    <a href="admin.php?page=xoauser&iduser=<?= $nd['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Xác nhận xóa ?')">Xóa</a>
  </td>
</tr>
<?php endforeach; ?>

        </tbody>
      </table>


  </div>
</body>
</html>
