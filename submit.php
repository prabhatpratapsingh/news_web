<?php
require_once "connection.php";

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

     $image_path="";
    if(isset($_FILES['image'])){


        $image = $_FILES['image'];
        $tmp_path = $image['tmp_name'];
        $filename = time(). $image['name'];
        if(move_uploaded_file($tmp_path,"./images/".$filename)){
            $image_path ="images/".$filename;
        }
    }

    $query = "INSERT INTO `admin` (`sname`, `email`, `password`, `image`)
              VALUES ('$name', '$email', '$password', '$image_path')";

    $result = mysqli_query($connection, $query);

    if ($result) {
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
            title: "Registration Successful",
            text: "Your account has been created.",
            showConfirmButton: true,
            confirmButtonText: "OK"
        }).then(() => {
            window.location.href = "login.php";
        });
        </script>

        </body>
        </html>

        <?php
    } else {
        die("Database Error: " . mysqli_error($connection));
    }
}
?>
