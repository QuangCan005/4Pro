<?php
session_start();
  require_once './backend/controllers/adminController.php';
  $admin = new adminController();
  $page = $_GET['page'] ?? 'admin';
switch ($page) {
    case 'admin':
        $admin->dashboard();
        break;  
       case 'themve':
    $admin->themVe(); 
    break;
      case 'sua_phim':
    $admin->capnhat(); 
    break;
     case 'them':
    $admin->themphimvaoCSDL(); 
    break;
    case 'sua_phim_sql':
      $admin->suaPhim();
      break;
     case 'xoa':
      $admin->delete();
      break;
      case 'xoauser':
      $admin->xoauser();
      break;
       case 'quanlyuser':
        $admin->qluser();
        break;
      case 'upload_avatar':
    $admin->uploadAvatar();
    break;
    default:
        echo "404 - Page not found";
        break;
}
?>