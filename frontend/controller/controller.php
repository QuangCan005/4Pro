<?php

class Controller {
     
    private  $phimmodel;
    public function __construct()
    {
        include __DIR__. '/../model/database.php';
        $this->phimmodel = new movie;
        $this->phimmodel->ketNoiDB();

       
    }
public function detail($idphim) {
    $phim_chi_tiet = $this->phimmodel->layid($idphim);
    $comments = $this->phimmodel->getComments($idphim);
    include __DIR__.'/../view/header.php';
    include __DIR__.'/../view/detail/detail.php';
    include __DIR__.'/../view/footer.php';
}

    public function home() {
    $allHome = $this->phimmodel->layTatCa();
    $layPhimhot = $this->phimmodel->layPhimHot();
    require_once __DIR__.'/../view/header.php';
    require_once __DIR__ . '/../view/home.php';
    require_once __DIR__.'/../view/footer.php';
} 

    public function traiLer($idphim){
    $trail = $this->phimmodel->layid($idphim);
    require_once __DIR__.'/../view/header.php';
    include __DIR__.'/../view/trailer/trailer.php';
    require_once __DIR__.'/../view/footer.php';
} 
   public function seat(){
     $dsGhe = $this->phimmodel->getAllSeats(); 
    require_once './frontend/view/header.php';
    require_once './frontend/view/seat.php';
    require_once './frontend/view/footer.php';
}

   public function addComment(){
    $content = $_POST['content'] ?? '';
    $image_path = '';
    $phim_id = $_POST['phim_id'];
    if (!empty($_FILES['image_path']['name'])) {
        $filename = time() . '_' . $_FILES['image_path']['name'];
        move_uploaded_file($_FILES['image_path']['tmp_name'], 'assets/img/' . $filename);
        $image_path = $filename;
    }
    $this->phimmodel->addComment($content, $image_path,$phim_id);
    header("Location: index.php?page=detail&idphim=" . $phim_id);
    exit(); 
}
    public function pageGioiThieu(){
        require_once './frontend/view/header.php';
        require_once __DIR__.'/../view/gioi_thieu.php';
        require_once './frontend/view/footer.php';
    }
     
   

    public function showByTime() {
    $time = $_GET['time'] ?? '08:00'; 
    $tp = $this->phimmodel->select_by_time($time);
    $layPhimhot = $this->phimmodel->layPhimHot();

    include __DIR__.'/../view/header.php';
    include __DIR__.'/../view/home.php';
    include __DIR__.'/../view/footer.php';
}
   public function showByTimeLT() {
    $time = $_GET['time'] ?? '08:00'; 
    $tp = $this->phimmodel->select_by_time($time);
    include __DIR__.'/../view/header.php';
    include __DIR__.'/../view/lichchieu.php';
    include __DIR__.'/../view/footer.php';
}


    
    public function showByTL() {
    if (isset($_GET['the_loai']) && $_GET['the_loai'] != '') {
        $theLoai = $_GET['the_loai'];
        $stl = $this->phimmodel->select_by_tl($theLoai);
    } else {
        $stl = $this->phimmodel->layTatCa(); 
    }
    include __DIR__.'/../view/header.php';
    include __DIR__.'/../view/the_loai.php';
    include __DIR__.'/../view/footer.php';
}

public function login() {
    if (isset($_POST['username']) && isset($_POST['password'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $user = $this->phimmodel->loginModel($username, $password);

        if ($user) {
            $_SESSION['users'] = $user;
            header('Location: index.php?page=home');
            exit;
        } else {
            $error = 'Sai Username hoặc Password';
        }
    }

    require_once __DIR__ . "/../view/login.php";
}


    public function registerF() {
        require_once __DIR__. "/../view/register.php";
    }
    public function register() {
        $user = $_POST['username'];
        $pass = $_POST['password'];
        $fullname = $_POST['fullname'];
        if (empty($user) || empty($pass) || empty($fullname)) {
            echo "Vui lòng nhập đầy đủ thông tin.";
            return;
        }
        if ($this->phimmodel->checkUserExists($user)) {
            echo "Tên đăng nhập đã tồn tại, vui lòng chọn tên khác.";
            return;
        }

        $result = $this->phimmodel->registerModel($fullname, $user, $pass);
        if ($result) {
            echo "Đăng ký thành công!";
            header("Location: index.php?page=login");
            exit;
        } else {
            echo "Đăng ký thất bại, vui lòng thử lại.";
        }
    
}
    public function profile() {
    $id = $_SESSION['users']['id'] ?? null;

    if (!$id) {
        header("Location: index.php?page=login");
        exit;
    }

    $user = $this->phimmodel->get_user_by_id($id);
    if (!$user) {
        echo "Không tìm thấy người dùng.";
        return;
    }

    include __DIR__.'/../view/header.php';
    include __DIR__.'/../view/profile.php';
    include __DIR__.'/../view/footer.php';
}

    public function qmk(){
        include __DIR__.'/../view/qmk.php';
    }
    public function searchAjax() {
    include_once __DIR__ . '/../model/database.php';

    $keyword = $_GET['keyword'] ?? '';
    $model = new movie();
    $model->ketNoiDB();
    $results = $model->searchByName($keyword);

    if (!empty($results)) {
        foreach ($results as $phim) {
            echo "<div class='suggestion-item' data-id='" . htmlspecialchars($phim['MaPhim']) . "'>" . htmlspecialchars($phim['TenPhim']) . "</div>";
        }
    } else {
        echo "<div class='suggestion-item'>Không tìm thấy kết quả</div>";
    }
}
public function thaymk(){
        include __DIR__.'/../view/thaymk.php';
    }
public function loguot(){
    include __DIR__.'/../view/loguot.php';
}

    public function datGhe() {
        $maGhe = $_POST['ma_ghe'];
        $maLich = $_POST['ma_lich'];
        $maNguoiDung = $_SESSION['nguoidung_id'];

        $this->phimmodel->datGhe($maGhe, $maLich, $maNguoiDung);
        header('Location: index.php?page=seat');
    }
    public function lichChieu() {
    $tp = $this->phimmodel->layTatCa(); // lấy tất cả phim
    include __DIR__.'/../view/header.php';
    include __DIR__.'/../view/lichchieu.php'; // dùng giao diện đã làm trước đó
    include __DIR__.'/../view/footer.php';
}

public function xacnhan_mua() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $maLich = $_POST['MaLich'] ?? null;
        $ghe = $_POST['ghe'] ?? null;

        if (!$maLich || !$ghe) {
            echo "Thiếu dữ liệu!";
            return;
        }

        // Gọi từ thuộc tính phimmodel đã được khởi tạo từ __construct
        $lich = $this->phimmodel->get_lich_chieu_theo_id($maLich); // ✅ ĐÚNG

        if (!$lich) {
            echo "Không tìm thấy lịch chiếu!";
            return;
        }

        $tongTien = $lich['GiaVe'];

        include './frontend/view/datve/xacnhan.php';
    }
}
// public function xacnhan_mua() {
//     include __DIR__.'/../view/header.php';
//     include __DIR__.'/../view/xacnhan.php'; // dùng giao diện đã làm trước đó
//     include __DIR__.'/../view/footer.php';
// }
}


?>
