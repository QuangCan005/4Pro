<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi Tiết Phim</title>
    <style>
        body {
            background-color: #111;
            color: #eee;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1400px;
            margin: 0px auto;
            padding: 20px;
            
        }

        .movie-detail {
            display: flex;
            gap: 20px;
            align-items: flex-start;
            flex-wrap: wrap;
            background: #1a1a1a;
            padding: 10px;
            border-radius: 6px;
        }

        .movie-detail .poster {
            flex: 1 1 40%;
            max-width: 250px;
        }

        .movie-detail .poster img {
            width: 100%;
            border-radius: 12px;
            border: 3px solid #e50914;
        }

        .movie-detail .details {
            flex: 1 1 55%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: left;
        }

        .movie-detail .details h1 {
            color: #e50914;
            font-size: 22px;
            margin-bottom: 10px;
        }

        .movie-detail .details .price {
            font-size: 18px;
            color: #f5c518;
            margin: 8px 0;
        }

        .movie-detail .details .btn-datve {
            align-self: flex-start;
            padding: 8px 16px;
            background: #e50914;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
        }

        .movie-detail .details .btn-datve:hover {
            background: #b0060f;
        }

        h2 {
            text-align: center;
            color: #f5c518;
            margin-top: 30px;
        }

        .comment {
            background: #222;
            padding: 12px;
            border-radius: 8px;
            margin: 10px 0;
            border-left: 4px solid #e50914;
            font-size: 14px;
            
        }
        .comment p{
            word-break: break-word;
            white-space: normal;
            overflow-wrap: break-word;
        }
        .comment img {
            display: block;
            margin-top: 8px;
            border-radius: 6px;
            max-width: 120px;
        }

        .comment-form {
            background: #1a1a1a;
            padding: 15px;
            border-radius: 6px;
            margin-top: 15px;
        }

        .comment-form textarea {
            width: 100%;
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #333;
            background: #111;
            color: #fff;
            resize: vertical;
            font-size: 14px;
        }

        .comment-form input[type="file"] {
            margin-top: 8px;
            color: #eee;
        }
        .time_cmt{
            color: gray;
        }
        .comment-form button {
            margin-top: 8px;
            padding: 8px 16px;
            background: #e50914;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
            font-size: 14px;
        }

        .comment-form button:hover {
            background: #b0060f;
        }
        .box_btn{
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <?php if ($phim_chi_tiet): ?>
        <div class="movie-detail">
            <div class="poster">
                <img src="assets/img/<?= htmlspecialchars($phim_chi_tiet['image']) ?>" alt="<?= htmlspecialchars($phim_chi_tiet['TenPhim']) ?>">
            </div>
            <div class="details">
                <h1><?= htmlspecialchars($phim_chi_tiet['TenPhim']) ?></h1>
                <p class="price">Thời lượng: <?= $phim_chi_tiet['thoi_luong_phim']?></p>
                 <p class="price">Mô tả: <?= $phim_chi_tiet['mo_ta']?></p>
                <p class="price">Giá vé: <?= number_format($phim_chi_tiet['GiaVe']) ?>đ</p>
                <div class="box_btn">
                     <a href="index.php?page=select_trailer&idphim=<?= $phim_chi_tiet['MaPhim'] ?>" class="btn-datve">Xem Trailer</a>
                    <?php if (isset($_SESSION['users'])): ?>
    <a href="index.php?page=seat" class="btn-datve">Đặt vé</a>
<?php else: ?>
    <a href="index.php?page=login" class="btn-datve" onclick="return confirm('Bạn cần đăng nhập để đặt vé.');">Đặt vé</a>
<?php endif; ?>

                </div>
            </div>
        </div>
    <?php else: ?>
        <p>Phim không tồn tại hoặc đã bị xóa.</p>
    <?php endif; ?>

    <h2>Bình luận</h2>

    <?php if (!empty($comments)): ?>
        <?php foreach ($comments as $cmt): ?>
            <div class="comment">
                <p><?= $cmt['content'] ?></p>
                <?php if (!empty($cmt['image_path'])): ?>
                    <img src="assets/img/<?= htmlspecialchars($cmt['image_path']) ?>" alt="Hình ảnh bình luận">
                <?php endif; ?>
                <p class="time_cmt"><?= $cmt['created_at'] ?></p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align:center; color:#ccc;">Chưa có bình luận nào.</p>
    <?php endif; ?>

   <?php if (isset($_SESSION['users'])): ?>
    <form class="comment-form" action="index.php?page=comment" method="POST" enctype="multipart/form-data">
        <textarea name="content" placeholder="Viết bình luận..." rows="3" required></textarea>
        <input type="file" name="image_path" accept="image/*">
        <input type="hidden" name="phim_id" value="<?= htmlspecialchars($_GET['idphim'] ?? '') ?>">
        <button type="submit">Gửi bình luận</button>
    </form>
<?php else: ?>
    <p>Bạn cần <a href="index.php?page=login">đăng nhập</a> để bình luận.</p>
<?php endif; ?>

</div>
</body>
</html>
