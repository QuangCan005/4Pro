<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
  .navbar .nav-link:hover {
    color: #ccc;
  }
</style>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-black border-bottom border-white">
  <div class="container-fluid">

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link text-white" href="admin.php?page=admin">Quản lý sản phẩm</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="admin.php?page=quanlyuser">Quản lý người dùng</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
</body>
</html>