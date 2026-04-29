<?php
require 'config.php';
$status = $_GET['success'] ?? null;
$search = $_SESSION['search'];


$contact = new NoteFunction($pdo);
$allcontacts = $contact->getAll($search);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact List</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        .contacts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        .contact-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .contact-card h3 {
            color: #007bff;
            margin-bottom: 10px;
        }
        .contact-card p {
            margin: 8px 0;
            color: #555;
        }
        .contact-card i {
            display: inline-block;
            width: 25px;
            color: #007bff;
        }
        
    </style>
</head>
<body>
    <div class="container">
        <form action="index.php" method = "GET">
            <input type="text" name = "search" placeholder = "search for contact" value = "echo htmlspecialcharc($search)">
            <button type = "sumbit">sumbit</button>
            <a href="index.php">clear</a>
        </form>
        <h1>📋 Contact Directory</h1>
        <?php foreach($allcontacts as $contact):?>
        <div class="contact-card">
            <h3><?php echo htmlspecialchars($contact['name']); ?></h3>
            <p><i>📧</i> <?php echo htmlspecialchars($contact['email']); ?></p>
            <p><i>📞</i> <?php echo htmlspecialchars($contact['phone']); ?></p>
            <p><i>📍</i> <?php echo htmlspecialchars($contact['address']); ?></p>
            <a href="edit-contact.php?id=<?php echo $contact['id']; ?>">Edit</a>
            <a href="delete-contact.php?id=<?php echo $contact['id']; ?>" onclick="return confirm('Are you sure you want to delete this contact?');">Delete</a>
        </div>
        <?php endforeach; ?>
    </div>
</body>
</html>