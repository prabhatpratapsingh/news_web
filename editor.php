<?php
require_once "connection.php";

session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editor Panel - The Daily News</title>

<style>
*{box-sizing:border-box;margin:0;padding:0}

body{
  font-family:Arial,sans-serif;
  background:#f3f4f6;
  color:#171717;
}

header{
  background:#111;
  color:white;
  padding:20px;
}

.header{
  max-width:1000px;
  margin:auto;
  display:flex;
  justify-content:space-between;
  align-items:center;
}

.logo{
  font-family:Georgia,serif;
  font-size:28px;
  font-weight:bold;
}

.badge{
  background:#d71920;
  padding:8px 12px;
  border-radius:5px;
  font-size:13px;
}

.container{
  max-width:1000px;
  margin:35px auto;
  padding:0 20px;
}

.panel{
  background:white;
  padding:30px;
  border-radius:10px;
  box-shadow:0 3px 15px #0001;
}

h1{
  font-family:Georgia,serif;
  margin-bottom:8px;
}

.subtitle{
  color:#777;
  margin-bottom:25px;
}

label{
  display:block;
  font-weight:bold;
  margin:18px 0 7px;
}

input,select,textarea{
  width:100%;
  padding:13px;
  border:1px solid #ccc;
  border-radius:6px;
  font-size:15px;
}

textarea{
  min-height:300px;
  resize:vertical;
  line-height:1.6;
}

.row{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:20px;
}

button{
  margin-top:25px;
  background:#d71920;
  color:white;
  border:0;
  padding:14px 25px;
  border-radius:6px;
  font-size:16px;
  font-weight:bold;
  cursor:pointer;
}

button:hover{
  background:#b51016;
}

.message{
  margin-top:20px;
  padding:14px;
  display:none;
  border-radius:6px;
}

.success{
  display:block;
  background:#dcfce7;
  color:#166534;
}

@media(max-width:700px){
  .row{
    grid-template-columns:1fr;
  }
}
.logout a{
    text-decoration:none;
    color:white;
    font-weight:bold;
}
.badge a{
    text-decoration:none;
    color:white;
    font-weight:bold;
}
</style>
</head>

<body>

<header>
  <div class="header">
    <div class="logo">THE DAILY NEWS</div>
    <div class="badge"><a href="articles.php">Articles</a></div>
    <div class="badge logout"><a href="logout.php">LOG OUT</a></div>
  </div>
</header>

<main class="container">

<div class="panel">

<h1>Publish New Article</h1>
<p class="subtitle">
Write your article below. Published articles will appear on the newspaper homepage.
</p>

<form id="articleForm" method="POST" action="submit_article.php" enctype="multipart/form-data"  >

<label>Article Headline</label>
<input
  type="text"
  id="title"
  placeholder="Enter article headline"
  name="headline"
  required
>

<div class="row">

<div>
<label>Category</label>
<select id="category" name="category" required>
<option value="" selected disabled>Select category</option>
<option>India</option>
<option>World</option>
<option>Business</option>
<option>Sports</option>
<option>Technology</option>
<option>Entertainment</option>
<option>Politics</option>
<option>Health</option>
</select>
</div>

<div>
<label>Author</label>
<input
  type="text"
  id="author"
  placeholder="Author name"
  name="author"
  required
>
</div>

</div>

<label>Article Image</label>
<input
  type="file"
  id="image"
  placeholder="https://example.com/image.jpg"
  name="image_url"
>

<label>Article Content</label>
<textarea
  id="content"
  placeholder="Write your complete article here..."
  name="content"
  required
></textarea>

<button type="submit" name="publish">🚀 Publish Article</button>

<div id="message" class="message"></div>

</form>

</div>

</main>

</body>


</html>
