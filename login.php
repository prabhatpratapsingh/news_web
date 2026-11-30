<?php
    session_start();
    require_once("connection.php");

    if(isset($_POST['login'])){
        $email = $_POST['email'];
        $password = $_POST['password'];

        $query = "SELECT * FROM `admin` WHERE `email`='$email' AND `password`='$password'";
        $result = mysqli_query($connection, $query);

        if(mysqli_num_rows($result) == 1){
            $_SESSION['email'] = $email;
            header("Location: editor.php");
           
            

        }else{
            echo "<script>alert('Invalid email or password. Please try again.');</script>";
        }
    }


?>



<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Editor Login - The Daily News</title>

<style>
*{
    box-sizing:border-box;
    margin:0;
    padding:0;
}

body{
    min-height:100vh;
    font-family:Arial, sans-serif;
    background:#f5f5f5;
    display:flex;
    align-items:center;
    justify-content:center;
}

.login-wrapper{
    width:100%;
    max-width:430px;
    padding:20px;
}

.login-box{
    background:#fff;
    border-radius:10px;
    box-shadow:0 5px 25px rgba(0,0,0,0.12);
    overflow:hidden;
}

.header{
    background:#111;
    color:white;
    text-align:center;
    padding:30px 20px;
}

.logo{
    font-family:Georgia,serif;
    font-size:30px;
    font-weight:bold;
}

.editor-label{
    margin-top:8px;
    color:#bbb;
    font-size:14px;
    letter-spacing:1px;
}

.form{
    padding:30px;
}

h1{
    font-family:Georgia,serif;
    text-align:center;
    margin-bottom:8px;
    color:#171717;
}

.subtitle{
    text-align:center;
    color:#777;
    margin-bottom:25px;
    font-size:14px;
}

label{
    display:block;
    font-weight:bold;
    margin-bottom:7px;
    color:#333;
}

.input-group{
    margin-bottom:20px;
}

input{
    width:100%;
    padding:14px;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:15px;
    outline:none;
}

input:focus{
    border-color:#d71920;
    box-shadow:0 0 0 2px rgba(215,25,32,0.1);
}

.password-row{
    position:relative;
}

.password-row input{
    padding-right:75px;
}

.show-password{
    position:absolute;
    right:12px;
    top:50%;
    transform:translateY(-50%);
    border:0;
    background:none;
    color:#d71920;
    font-weight:bold;
    cursor:pointer;
}

button.login{
    width:100%;
    padding:14px;
    background:#d71920;
    color:white;
    border:0;
    border-radius:6px;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
}

button.login:hover{
    background:#b51016;
}

.message{
    display:none;
    margin-top:18px;
    padding:12px;
    border-radius:6px;
    text-align:center;
    font-size:14px;
}

.error{
    display:block;
    background:#fee2e2;
    color:#991b1b;
}

.footer{
    text-align:center;
    padding:18px;
    background:#fafafa;
    color:#888;
    font-size:12px;
}

@media(max-width:500px){
    .login-wrapper{
        padding:15px;
    }

    .form{
        padding:25px 20px;
    }
}
</style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-box">

        <div class="header">
            <div class="logo">THE DAILY NEWS</div>
            <div class="editor-label">EDITOR LOGIN</div>
        </div>

        <div class="form">

            <h1>Welcome Back</h1>

            <p class="subtitle">
                Sign in to manage and publish articles.
            </p>

            <form id="loginForm" action="login.php" method="POST">

                <div class="input-group">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        placeholder="editor@example.com"
                        name="email"
                        required
                    >
                </div>

                <div class="input-group">

                    <label for="password">Password</label>

                    <div class="password-row">

                        <input
                            type="password"
                            id="password"
                            placeholder="Enter your password"
                            name="password"
                            required
                        >

                        <button
                            type="button"
                            class="show-password"
                            onclick="togglePassword()"
                        >
                            <!-- Show -->
                        </button>

                    </div>

                </div>

                <button
                    type="submit"
                    class="login"
                    name="login"
                >
                    Login
                </button>

                <div
                    id="message"
                    class="message"
                ></div>

            </form>

        </div>

        <div class="footer">
            © 2026 The Daily News
        </div>

    </div>

</div>





</body>
</html>
