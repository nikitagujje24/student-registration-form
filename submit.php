<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

function clean($value) {
    return htmlspecialchars(trim($value ?? ""), ENT_QUOTES, "UTF-8");
}

$name = clean($_POST["fullname"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$dob = clean($_POST["dob"] ?? "");
$gender = clean($_POST["gender"] ?? "");
$course = clean($_POST["course"] ?? "");
$college = clean($_POST["college"] ?? "");
$address = clean($_POST["address"] ?? "");

if (
    $name === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match("/^[0-9]{10}$/", $phone) ||
    $dob === "" ||
    $gender === "" ||
    $course === "" ||
    $college === "" ||
    $address === ""
) {
    exit("Invalid information. Please go back and complete the form.");
}

$email = htmlspecialchars($email, ENT_QUOTES, "UTF-8");
$phone = htmlspecialchars($phone, ENT_QUOTES, "UTF-8");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Successful</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="result">

    <h1>Application Details</h1>

    <h3 class="success">
        Application Submitted Successfully!
    </h3>

    <div class="details">
        <strong>Full Name:</strong> <?= $name ?>
    </div>

    <div class="details">
        <strong>Email:</strong> <?= $email ?>
    </div>

    <div class="details">
        <strong>Phone:</strong> <?= $phone ?>
    </div>

    <div class="details">
        <strong>Date of Birth:</strong> <?= $dob ?>
    </div>

    <div class="details">
        <strong>Gender:</strong> <?= $gender ?>
    </div>

    <div class="details">
        <strong>Course:</strong> <?= $course ?>
    </div>

    <div class="details">
        <strong>College:</strong> <?= $college ?>
    </div>

    <div class="details">
        <strong>Address:</strong> <?= $address ?>
    </div>

    <button class="print-btn" onclick="window.print()">
        Print Application
    </button>

    <button class="print-btn" onclick="window.location.href='index.php'">
        Back to Registration
    </button>

</div>

</body>
</html>