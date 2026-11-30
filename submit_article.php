<?php 

require_once "connection.php";

if(isset($_POST['publish'])){
    $headline = $_POST['headline'];
    $category = $_POST['category'];
    $author = $_POST['author'];
    $image = $_FILES['image_url'];
    $content = $_POST['content'];

    $image_path="";
    if(isset($_FILES['image_url'])){


        $image = $_FILES['image_url'];
        $tmp_path = $image['tmp_name'];
        $filename = time(). $image['name'];
       if (move_uploaded_file($tmp_path, "./uploads/".$filename)) {
    $image_path = "uploads/" . $filename;
}
    }

    $query = "INSERT INTO `articles`(`headline`, `category`, `author`, `image_url`, `content`) 
    VALUES ('$headline','$category','$author','$image_path','$content')";
    $result = mysqli_query($connection,$query);

    if($result){
        ?>
       <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
</head>

<body>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
Swal.fire({
    position: "center",
    icon: "success",
    title: "Your work has been saved",
    showConfirmButton: true,
    confirmButtonText: "OK"
}).then(() => {
    window.location.href = "articles.php";
});
</script>

</body>
</html>

<?php
    }
}
?>
