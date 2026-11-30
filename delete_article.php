<?php 
session_start();
require_once "connection.php";

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}


$article_id = (int) $_POST['article_id'];

$image_query = "SELECT `image_url` FROM `articles` WHERE `id` = $article_id";
$image_result = mysqli_query($connection, $image_query);

if ($image_result && mysqli_num_rows($image_result) > 0) {
    $row = mysqli_fetch_assoc($image_result);
    $image_path = $row['image_url'];

    if (file_exists($image_path)) {
        unlink($image_path);
    }
}


$query = "DELETE FROM `articles` WHERE `id` = $article_id";
$result = mysqli_query($connection, $query);

if ($result) {
    ?>
  
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Article Deleted</title>
        </head>

        <body>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
      Swal.fire({
            position: "center",
            icon: "success",
            title: "Article Deleted",
            text: "Your article has been deleted.",
            showConfirmButton: true,
            confirmButtonText: "OK"
        }).then(() => {
            window.location.href = "articles.php";
        });
        </script>

        </body>
        </html>

        <?php
    } else {
        die("Database Error: " . mysqli_error($connection));
    }

?>