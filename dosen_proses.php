<?php

require_once "inc/Koneksi.php";
require_once "app/Dosen.php";

$obj = new App\Dosen();

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'store':
        if (isset($_POST['store'])) {
            $obj->store();
        }
        break;

    case 'update':
        if (isset($_POST['update'])) {
            $obj->update();
        }
        break;

    case 'delete':
        if (isset($_GET['id'])) {
            $obj->delete($_GET['id']);
        }
        break;

    default:
        header("Location: index.php?page=dosen");
        break;
}

header("Location: index.php?page=dosen");
exit;
