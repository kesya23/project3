<?php

require_once "inc/Koneksi.php";
require_once "app/Matakuliah.php";

$obj = new App\Matakuliah();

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
        header("Location: index.php?page=matkul");
        break;
}

header("Location: index.php?page=matkul");
exit;
