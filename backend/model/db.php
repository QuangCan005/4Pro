s<?php
class phim {
    private $conn;
    public function ketNoiDB() {
        $host = "localhost";
        $db_name = "db_4bro";
        $username = "root";
        $password = "";

        try {
            $this->conn = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
        } catch (PDOException $e) {
            die("Kết nối thất bại: " . $e->getMessage());
        }
    }
    public function layTatCa() {
        $stmt = $this->conn->prepare("SELECT * FROM phim");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function layTatid($id) {
    $stmt = $this->conn->prepare("SELECT * FROM phim WHERE MaPhim = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
  public function addNewphim($maP, $filename, $name, $price, $time, $theLoai, $bxh, $ten_phim_nn, $mo_ta, $thoi_luong_phim, $trailer) {
        $price = (int)$price;
        $bxh = (int)$bxh;
        $sql = "INSERT INTO phim 
            (MaPhim, image, TenPhim, GiaVe, GioChieu, the_loai, bang_xep_hang, ten_phim_nn, mo_ta, thoi_luong_phim, trailer) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$maP,$filename,$name,$price,$time,$theLoai,$bxh,$ten_phim_nn,$mo_ta,$thoi_luong_phim, $trailer ]);
 
}
public function updateAvatar($userId, $avatarFileName) {
    $sql = "UPDATE users SET avatar = ? WHERE id = ?";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([$avatarFileName, $userId]);
}

   public function updateInfophim($maP, $img, $name, $price, $time,$theLoai,$bxh,$ten_phim_nn,$mo_ta,$thoi_luong_phim,$trailer) {
    $stmt = $this->conn->prepare("UPDATE phim 
        SET image = ?, TenPhim = ?, GiaVe = ?, GioChieu = ?, the_loai =? ,bang_xep_hang=?,ten_phim_nn=?,mo_ta=?,thoi_luong_phim=?,trailer=?
        WHERE MaPhim = ?");
        $stmt->execute([$img, $name, $price, $time, $theLoai,$bxh,$ten_phim_nn,$mo_ta,$thoi_luong_phim,$trailer, $maP]);
}

 public function delete($id) {
        $pdo = $this->conn->prepare("DELETE from phim WHERE MaPhim =?");
        $pdo->execute([$id]);
        header('Location: admin.php');
    }
    
     public function getall() {
        $stmt = $this->conn->prepare("SELECT * FROM users");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getid($id) {
    $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

 public function deleteuser($iduser) {
        $pdo = $this->conn->prepare("DELETE from users WHERE id =?");
        $pdo->execute([$iduser]);
        header('Location: admin.php?page=quanlyuser');
    }

}
?>