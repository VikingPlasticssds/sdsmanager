<?php
$uploadDir = "uploads/";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["sdsFile"])) {
    move_uploaded_file($_FILES["sdsFile"]["tmp_name"], $uploadDir . basename($_FILES["sdsFile"]["name"]));
}

header("Location: index.php");
exit;
?>
