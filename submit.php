<?php
$name = htmlspecialchars($_POST['name']);
$email = htmlspecialchars($_POST['email']);
$phone = htmlspecialchars($_POST['phone']);
$gender = htmlspecialchars($_POST['gender']);
$address = htmlspecialchars($_POST['address']);
$department = htmlspecialchars($_POST['department']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submitted Details</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; }
        .box { width: 400px; background: white; margin: 50px auto; padding: 20px; border-radius: 10px; }
        h2 { text-align: center; }
        p { font-size: 18px; }
    </style>
</head>

<body>

<div class="box">
    <h2>Form Submitted Successfully</h2>

    <p><strong>Name:</strong> <?= $name ?></p>
    <p><strong>Email:</strong> <?= $email ?></p>
    <p><strong>Phone:</strong> <?= $phone ?></p>
    <p><strong>Gender:</strong> <?= $gender ?></p>
    <p><strong>Address:</strong> <?= $address ?></p>
    <p><strong>Department:</strong> <?= $department ?></p>

</div>

</body>
</html>
