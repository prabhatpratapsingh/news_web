
<?php
require_once 'connection.php';

if (isset($_POST['update'])) {

    $admin_id = (int) $_POST['admin_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "UPDATE `admin`
              SET `sname`='$name',
                  `email`='$email',
                  `password`='$password'
              WHERE `id`=$admin_id";

    $result = mysqli_query($connection, $query);

    if ($result) {
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Updated</title>
</head>

<body>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
Swal.fire({
    position: "center",
    icon: "success",
    title: "Admin Updated",
    text: "Your admin details have been updated.",
    showConfirmButton: true,
    confirmButtonText: "OK"
}).then(() => {
    window.location.href = "view_admins.php?id=<?= $admin_id ?>";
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
