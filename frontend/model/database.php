<?php
class movie {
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
     public function layid($id) {
        $stmt = $this->conn->prepare("SELECT * FROM phim where MaPhim=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }



   public function loginModel($user, $pass) {
    $pdo = $this->conn->prepare("SELECT * FROM users WHERE username=? AND password=?");
    $pdo->execute([$user, $pass]);
    return $pdo->fetch(PDO::FETCH_ASSOC);
}

   public function select_by_time($gioChieu) {
    $stmt = $this->conn->prepare("SELECT * FROM phim WHERE GioChieu = ?");
    $stmt->execute([$gioChieu]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
   public function select_by_tl($theLoai) {
    $stmt = $this->conn->prepare("SELECT * FROM phim WHERE the_loai = ?");
    $stmt->execute([$theLoai]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function addComment($content, $image_path, $phim_id){
    $pdo = $this->conn->prepare("INSERT INTO comments (content, image_path, phim_id) VALUES (?, ?, ?)");
    $pdo->execute([$content, $image_path, $phim_id]);
}

public function getComments($phim_id) {
    $stmt = $this->conn->prepare("SELECT * FROM comments WHERE phim_id = ? ORDER BY created_at DESC");
    $stmt->execute([$phim_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
   public function registerModel($fullname, $username, $password) {
    try {
        $stmt = $this->conn->prepare("INSERT INTO users (fullname, username, password) VALUES (?, ?, ?)");
        $result = $stmt->execute([$fullname, $username, $password]);
        return $result;
    } catch (PDOException $e) {
        echo "Lỗi đăng ký: " . $e->getMessage();
        return false;
    }
}

public function checkUserExists($username) {
    $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    return $stmt->rowCount() > 0;
}
public function searchByName($keyword) {
    $sql = "SELECT * FROM phim WHERE TenPhim LIKE :keyword";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute(['keyword' => "%$keyword%"]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function layPhimHot() {
    $stmt = $this->conn->prepare("
        SELECT * FROM phim 
        WHERE bang_xep_hang BETWEEN 1 AND 10 
        ORDER BY bang_xep_hang ASC
    ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
 public function getAllSeats() {
        $stmt = $this->conn->prepare("SELECT * FROM ghe");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function datGhe($maGhe, $maLich, $maNguoiDung) {
    $stmt = $this->conn->prepare("INSERT INTO datghe (MaGhe, MaLich, MaNguoiDung) VALUES (?, ?, ?)");
    return $stmt->execute([$maGhe, $maLich, $maNguoiDung]);
}
      public function get_user_by_id($id) {
      $stmt = $this->conn->prepare("SELECT * FROM users where id=?");
       $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
    }
     public function layLichChieuTheoMa($maLich) {
        $stmt = $this->conn->prepare("SELECT * FROM lichchieu WHERE MaLich = ?");
        $stmt->execute([$maLich]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
     public function layPhimTheoMa($maPhim) {
        $stmt = $this->conn->prepare("SELECT * FROM phim WHERE MaPhim = ?");
        $stmt->execute([$maPhim]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

   public function get_lich_chieu_theo_id($maLich) {
    $sql = "SELECT lc.*, p.TenPhim, p.GiaVe 
            FROM lichchieu lc 
            JOIN phim p ON lc.MaPhim = p.MaPhim
            WHERE lc.MaLich = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$maLich]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

}
?>