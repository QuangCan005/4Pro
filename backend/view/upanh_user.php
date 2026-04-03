<td>
  <img src="assets/img/<?= htmlspecialchars($nd['avatar']) ?>" alt="Avatar" style="width: 60px; border-radius: 50%;">
  <form action="admin.php?page=upload_avatar" method="post" enctype="multipart/form-data" class="mt-2">
    <input type="hidden" name="user_id" value="<?= $nd['id'] ?>">
    <input type="file" name="avatar" accept="image/*" required>
    <button type="submit" class="btn btn-sm btn-outline-info mt-1">Cập nhật ảnh</button>
  </form>
</td>
