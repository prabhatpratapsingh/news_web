<?php
require_once "connection.php";


// session_start();

// if (!isset($_SESSION['email'])) {
//     header("Location: login.php");
//     exit();
// }

// if (!isset($_POST['admin_id'])) {
//     die("No admin selected.");
// }

if (isset($_GET['id'])) {
    $admin_id = (int) $_GET['id'];
    $query = "SELECT * FROM `admin` WHERE `id` = $admin_id";
    $result = mysqli_query($connection, $query);
    $resp = mysqli_fetch_assoc($result);
}


// $query= "UPDATE `admin` SET `sname`='$name', `email`='$email', `password`='$password' WHERE `id`=$admin_id";

// $result = mysqli_query($connection, $query);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sign Up - The Daily News</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .signup-wrapper {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }

        .signup-box {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.12);
        }

        .header {
            background: #111;
            color: white;
            text-align: center;
            padding: 30px 20px;
        }

        .logo {
            font-family: Georgia, serif;
            font-size: 30px;
            font-weight: bold;
        }

        .subtitle-header {
            color: #bbb;
            font-size: 14px;
            margin-top: 8px;
        }

        .form {
            padding: 30px;
        }

        h1 {
            font-family: Georgia, serif;
            text-align: center;
            color: #171717;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            color: #333;
            margin-bottom: 7px;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            outline: none;
        }

        input:focus {
            border-color: #d71920;
            box-shadow: 0 0 0 2px rgba(215, 25, 32, 0.1);
        }

        .password-box {
            position: relative;
        }

        .password-box input {
            padding-right: 70px;
        }

        .show-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: none;
            color: #d71920;
            font-weight: bold;
            cursor: pointer;
        }

        .signup-button {
            width: 100%;
            padding: 14px;
            border: 0;
            border-radius: 6px;
            background: #d71920;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .signup-button:hover {
            background: #b51016;
        }

        .login-text {
            text-align: center;
            margin-top: 20px;
            color: #777;
            font-size: 14px;
        }

        .login-text a {
            color: #d71920;
            text-decoration: none;
            font-weight: bold;
        }

        .login-text a:hover {
            text-decoration: underline;
        }

        .message {
            display: none;
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 6px;
            text-align: center;
            font-size: 14px;
        }

        .success {
            display: block;
            background: #dcfce7;
            color: #166534;
        }

        .error {
            display: block;
            background: #fee2e2;
            color: #991b1b;
        }

        .footer {
            text-align: center;
            background: #fafafa;
            color: #888;
            padding: 18px;
            font-size: 12px;
        }

        @media(max-width:500px) {

            .signup-wrapper {
                padding: 15px;
            }

            .form {
                padding: 25px 20px;
            }

        }


        .profile-image-section {
            text-align: center;
            margin-bottom: 25px;
        }

        .profile-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 3px solid #ddd;
            object-fit: cover;
            display: block;
            margin: 0 auto 15px;
            background: #f5f5f5;
        }

        .upload-btn {
            display: inline-block;
            padding: 10px 18px;
            background: #d71920;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }


        .profile-image-section {
            text-align: center;
            margin-bottom: 25px;
        }

        .profile-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 3px solid #ddd;
            object-fit: cover;
            display: block;
            margin: 0 auto 15px;
            background: #f5f5f5;
        }

        .upload-btn {
            display: inline-block;
            padding: 10px 18px;
            background: #d71920;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .profile-image-section {
            text-align: center;
            margin-bottom: 25px;
        }

        .profile-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 3px solid #ddd;
            object-fit: cover;
            display: block;
            margin: 0 auto 15px;
            background: #f5f5f5;
        }

        .upload-btn {
            display: inline-block;
            padding: 10px 18px;
            background: #d71920;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .upload-btn:hover {
            background: #b51016;
        }

        #image {
            display: none;
        }
    </style>
</head>

<body>

    <div class="signup-wrapper">

        <div class="signup-box">

            <div class="header">
                <div class="logo">THE DAILY NEWS</div>
                <div class="subtitle-header">CREATE YOUR ACCOUNT</div>
            </div>

            <div class="form">

                <h1>Sign Up</h1>

                <p class="subtitle">
                    Create your account to continue.
                </p>

                <div id="message" class="message"></div>

                <form id="signupForm" method="POST" action="update_admins.php" enctype="multipart/form-data">

                    <div class="profile-image-section">

                        <img
                            src="./images/default.png"
                            alt="Default profile image"
                            class="profile-preview">

                        <label for="image" class="upload-btn">
                            Upload Profile Image
                        </label>

                        <input
                            type="file"
                            id="image"
                            name="image"
                            accept=".png,.jpg,.jpeg">

                    </div>

                    <input type="hidden" name="admin_id" value="<?= htmlspecialchars($admin_id ?? $resp['id'] ?? '') ?>">
                    <div class="input-group">

                        <label for="fullname">Full Name</label>

                        <input
                            type="text"
                            id="fullname"
                            name="name"
                            value="<?= htmlspecialchars($resp['sname'] ?? '') ?>"
                            placeholder="Enter your full name"
                            required>

                    </div>
                    <div class="input-group">

                        <label for="email">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?= htmlspecialchars($resp['email'] ?? '') ?>"
                            placeholder="Enter your email"
                            required>

                    </div>

                    <div class="input-group">

                        <label for="password">
                            Password
                        </label>

                        <div class="password-box">

                            <input
                                type="password"
                                id="password"
                                name="password"
                                value="<?= htmlspecialchars($resp['password'] ?? '') ?>"
                                placeholder="Create a password"
                                minlength="6"
                                required>

                            <!-- <button
                            type="button"
                            class="show-password"
                            onclick="togglePassword()"
                        >
                            Show
                        </button> -->

                        </div>

                    </div>

                    <button
                        href="update_admins.php"
                        type="submit"
                        class="signup-button"
                        name="update">
                        Update Account
                    </button>

                </form>

                <!-- <div class="login-text">
                    Already have an account?
                    <a href="login.php">Login</a>
                </div>

            </div> -->

            <div class="footer">
                © 2026 The Daily News
            </div>

        </div>

    </div>

    <script>




    </script>

</body>

</html>