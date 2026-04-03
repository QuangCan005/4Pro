<?php
    class adminController {
        private  $phimmodel;
        public function __construct()
        {
            require_once __DIR__.'/../model/db.php';
            $this->phimmodel = new phim;
            $this->phimmodel->ketNoiDB();
        }
       public function dashboard() {
        $all = $this->phimmodel->layTatCa(); 
            require_once __DIR__.'/../view/header.php';
            require_once __DIR__.'/../view/dashboard.php';
        }
       
        public function themVe(){
            require_once './backend/view/themVe.php';
        }
        public function capnhat(){

           $idmovie = $_GET['idphim'];
           $sp = $this->phimmodel->layTatid($idmovie);
           require_once __DIR__.'/../view/suaVe.php';
        }
     public function qluser(){
        $alluser = $this->phimmodel->getall();
           require_once __DIR__.'/../view/header.php';
        require_once __DIR__.'/../view/qluser.php';
     }
   
 public function xoauser(){
     $id = $_GET['iduser'];
     $this->phimmodel->deleteuser($id);
   }



    

     public function themphimvaoCSDL() {
    $maP = $_POST['MaPhim'] ?? '';
    $name = $_POST['TenPhim'] ?? '';
    $price = $_POST['GiaVe'] ?? '';
    $time = $_POST['GioChieu'] ?? '';
    $theLoai = $_POST['the_loai'] ?? '';
    $bxh = $_POST['bxh']?? '';
    $ten_phim_nn = $_POST['ten_phim_nn'];
    $mo_ta = $_POST['mo_ta'];
    $thoi_luong_phim = $_POST['thoi_luong_phim'];
    
    $current_image = $_FILES['avatar_current'] ?? '';
    if (!empty($_FILES['image']['name'])) {
        $filename = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], 'assets/img/' . $filename);
    } else {
        $filename = $current_image;
    }
   if (!empty($_FILES['trailer']['name'])) {
    $trailer_filename = time() . '_' . $_FILES['trailer']['name'];
    move_uploaded_file($_FILES['trailer']['tmp_name'], 'assets/video/' . $trailer_filename);
} else {
    $trailer_filename = ''; 
}


$this->phimmodel->addNewphim(
    $maP,
    $filename,
    $name,
    $price,
    $time,
    $theLoai,
    $bxh,
    $ten_phim_nn,
    $mo_ta,
    $thoi_luong_phim,
    $trailer_filename );
    header('Location: admin.php');
    exit;
 }

  public function suaPhim() {
    $maP = $_POST['MaPhim'] ?? '';
    $name = $_POST['TenPhim'] ?? '';
    $price = $_POST['GiaVe'] ?? '';
    $time = $_POST['GioChieu'] ?? '';
    $theLoai = $_POST['the_loai'] ?? '';
    $bxh = $_POST['bang_xep_hang'] ?? '';
    $ten_phim_nn = $_POST['ten_phim_nn'] ?? '';
    $mo_ta = $_POST['mo_ta'] ?? '';
    $thoi_luong_phim = $_POST['thoi_luong_phim'] ?? '';
    $current_image = $_POST['avatar_current'] ?? '';

    if (!empty($_FILES['image']['name'])) {
        $filename = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], 'assets/img/' . $filename);
    } else {
        $filename = $current_image;
    }

    $current_trailer = $_POST['trailer_current'] ?? '';

    // Xử lý trailer
    if (!empty($_FILES['trailer']['name'])) {
        $trailer_filename = time() . '_' . $_FILES['trailer']['name'];
        move_uploaded_file($_FILES['trailer']['tmp_name'], 'assets/video/' . $trailer_filename);
    } else {
        $trailer_filename = $current_trailer;
    }

    $this->phimmodel->updateInfophim(
        $maP,
        $filename,
        $name,
        $price,
        $time,
        $theLoai,
        $bxh,
        $ten_phim_nn,
        $mo_ta,
        $thoi_luong_phim,
        $trailer_filename
    );

    header('Location: admin.php');
    exit;
}

public function delete(){
    $id = $_GET['idphim'] ?? '';
    $this->phimmodel->delete($id);
    header('Location: admin.php');
    exit;
}

public function uploadAvatar() {
    echo "Đã vào hàm uploadAvatar<br>"; // ✅ Kiểm tra xem có chạy hàm không

    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === 0 && isset($_POST['user_id'])) {
        echo "Có file và user_id<br>";

        $userId = (int)$_POST['user_id'];
        $fileName = time() . '_' . basename($_FILES['avatar']['name']);
        $targetDir = 'assets/img/';
        $targetFile = $targetDir . $fileName;

        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (in_array($_FILES['avatar']['type'], $allowedTypes)) {
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $targetFile)) {
                $this->phimmodel->updateAvatar($userId, $fileName);

                // Cập nhật session nếu đúng người
                if (isset($_SESSION['users']) && $_SESSION['users']['id'] == $userId) {
                    $_SESSION['users']['avatar'] = $fileName;
                }

                echo "Cập nhật thành công. Chuyển hướng...<br>";
                header('Location: admin.php?page=quanlyuser');
                exit;
            } else {
                echo "Lỗi khi lưu ảnh.";
            }
        } else {
            echo "Sai định dạng ảnh.";
        }
    } else {
        echo "Thiếu dữ liệu hoặc file lỗi.";
    }
}


    }
?>