<?php 

require_once  "./connection.php";



if(isset($_GET['id'])){
$id = $_GET["id"];

$query = "DELETE from  `admin` where id=$id"; 

$image_query = "SELECT `image` FROM `admin` WHERE `id` = $id";
$image_result = mysqli_query($connection, $image_query);
if ($image_result && mysqli_num_rows($image_result) > 0) {
    $row = mysqli_fetch_assoc($image_result);
    $image_path = $row['image'];

    if (file_exists($image_path)) {
        unlink($image_path);
    }
}




$result = mysqli_query($connection,$query);

if($result){
    ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>delete admin</title>
</head>
<body>
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>

        Swal.fire({
  title: "Deleted!",
  text: "Your file has been deleted.",
  icon: "success",
  confirmButtonText: "OK"
}).then(() => {
  window.location.href = "admin_panel.php";
});

</script>

</body>
</html>
<?php

}
}
?>