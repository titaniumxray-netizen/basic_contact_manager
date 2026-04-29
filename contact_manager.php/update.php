<?php
require_once 'config.php';

$id = $_POST['id'] ?? null;
$name = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];
if ($id == null || empty($name) || empty($email) || empty($phone) || empty($address)) {
    header('location: error.php?error=failed');
    exit;
}

try{
    $contact = new NoteFunction($pdo);
    if (!$contact->load($id)) {
        header('location: index.php?error=failed');
        exit;
    }
    $contact->setInfo($name, $email, $phone, $address);
    if ($contact->save()) {
        header('location: index.php?success=updated');
        exit;
    } else {
        header('location: edit.php?error=failed');
        exit;
    }
} catch (Exception $e) {
    header('location: edit.php?error=' . urlencode($e->getMessage()));
    exit;
}
?>