<?php session_start() ?>
<?php
require_once './frontend/controller/controller.php';
$controller = new Controller();

$idphim = $_GET['idphim'] ?? null;
$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        $controller->home();
        break;
    case 'showByTime':
        $controller->showByTime();
        break;
     case 'chon_time_lt':
        $controller->showByTimeLT();
        break;
    case 'select_tl':
        $controller->showByTL();
        break;
    case 'select_trailer':
        $controller->traiLer($idphim);
        break;
    case 'seat':
        $controller->seat();
        break;
    case 'login':
        $controller->login();
        break;
    case 'register':
        $controller->register();
        break;
    case 'registerF':
        $controller->registerF();
        break;
    case 'detail':
        $controller->detail($idphim);
        break;
    case 'comment':
        $controller->addComment(); 
        break;
    case 'gioi_thieu':
        $controller->pageGioiThieu(); 
        break;
    case 'profile':
        $controller->profile(); 
        break;
    case 'qmk':
        $controller->qmk(); 
        break;
    case 'searchAjax':
        $controller->searchAjax();
        break;
    case 'thaymk':
        $controller->thaymk(); 
        break;
    case 'loguot':
        $controller->loguot(); 
        break;
    case 'lich_chieu':
        $controller->lichChieu();
        break;
    case 'xacnhan':
        $controller->xacnhan_mua();
        break;
    default:
        echo "404 - Page not found";
        break;
}
?>
