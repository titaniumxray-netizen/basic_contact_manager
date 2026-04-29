<?php
require 'config.php';
// form getter.....
$name = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];

if (isset($name, $email, $phone, $address) && empty($name) || empty($email)  || empty($phone)  || empty($address)) {
    header("location: add-contact.php?error=missing");
    exit;
}
try{
    $add = new NoteFunction($pdo);
    $add->setInfo($name, $email, $phone, $address);
    $add->save();
    header('location: index.php?success=added');
    
}catch (Exception $error){
    header('location: add-contact.php?error=' . $error->getMessage());
}

exit;

?>