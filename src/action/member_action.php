<?php
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=utf-8');

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'create':
        $member_id = trim($_POST['member_id'] ?? '');
        $fullname  = trim($_POST['fullname'] ?? '');
        $faculty   = trim($_POST['faculty'] ?? '');

        if ($member_id === '' || $fullname === '' || $faculty === '') {
            echo json_encode(['status' => 'error', 'message' => 'กรุณากรอกข้อมูลให้ครบทุกช่อง']);
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO members (member_id, fullname, faculty) VALUES (:member_id, :fullname, :faculty)");
        $stmt->execute([
            ':member_id' => $member_id,
            ':fullname'  => $fullname,
            ':faculty'   => $faculty
        ]);
        echo json_encode(['status' => 'success', 'message' => 'เพิ่มข้อมูลสำเร็จ']);
        break;

    case 'read':
        $stmt = $pdo->query("SELECT * FROM members ORDER BY id DESC");
        $members = $stmt->fetchAll();
        echo json_encode(['status' => 'success', 'data' => $members]);
        break;

    case 'update':
        $id       = $_POST['id'] ?? '';
        $member_id = trim($_POST['member_id'] ?? '');
        $fullname  = trim($_POST['fullname'] ?? '');
        $faculty   = trim($_POST['faculty'] ?? '');

        if ($id === '' || $member_id === '' || $fullname === '' || $faculty === '') {
            echo json_encode(['status' => 'error', 'message' => 'กรุณากรอกข้อมูลให้ครบทุกช่อง']);
            exit;
        }

        $stmt = $pdo->prepare("UPDATE members SET member_id = :member_id, fullname = :fullname, faculty = :faculty WHERE id = :id");
        $stmt->execute([
            ':id'        => $id,
            ':member_id' => $member_id,
            ':fullname'  => $fullname,
            ':faculty'   => $faculty
        ]);
        echo json_encode(['status' => 'success', 'message' => 'แก้ไขข้อมูลสำเร็จ']);
        break;

    case 'delete':
        $id = $_POST['id'] ?? '';

        if ($id === '') {
            echo json_encode(['status' => 'error', 'message' => 'ไม่พบข้อมูลที่ต้องการลบ']);
            exit;
        }

        $stmt = $pdo->prepare("DELETE FROM members WHERE id = :id");
        $stmt->execute([':id' => $id]);
        echo json_encode(['status' => 'success', 'message' => 'ลบข้อมูลสำเร็จ']);
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'ไม่พบ action ที่ระบุ']);
        break;
}
