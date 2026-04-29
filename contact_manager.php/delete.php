<?php
require 'config.php';


$id = $_GET['id'] ?? null;

if ($id == null) {
    header('location: index.php?success=failed');
    exit;
}

$contact = new NoteFunction($pdo);
if ($contact->load($id)) { 
    $contact->delete();
    
    }
    header('location: index.php?success=passed');
    exit;
?>