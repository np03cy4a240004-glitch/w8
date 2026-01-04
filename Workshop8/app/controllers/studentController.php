<?php
require_once __DIR__ . "/../models/studentModel.php";

$action = $_GET['action'] ?? 'index';

switch ($action) {

    case 'create':
        require __DIR__ . "/../views/students/create.php";
        break;

    case 'store':
        insertStudent($_POST['name'], $_POST['email'], $_POST['course']);
        header("Location: index.php");
        exit;

    case 'edit':
        $student = getStudentById($_GET['id']);
        require __DIR__ . "/../views/students/edit.php";
        break;

    case 'update':
        updateStudent(
            $_POST['id'],
            $_POST['name'],
            $_POST['email'],
            $_POST['course']
        );
        header("Location: index.php");
        exit;

    case 'delete':
        deleteStudent($_GET['id']);
        header("Location: index.php");
        exit;

    default:
        $students = getAllStudents();
        require __DIR__ . "/../views/students/index.php";
}
