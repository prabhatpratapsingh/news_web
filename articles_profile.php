<?php
require_once "connection.php";

// session_start();

// if (!isset($_SESSION['email'])) {
//     header("Location: login.php");
//     exit();
// }

if (!isset($_POST['article_id'])) {
    die("No article selected.");
}

$article_id = (int) $_POST['article_id'];

$query = "SELECT * FROM articles WHERE id = $article_id";

$result = mysqli_query($connection, $query);

if (!$result) {
    die("Database error: " . mysqli_error($connection));
}

if (mysqli_num_rows($result) == 0) {
    die("Article not found.");
}

$article = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($article['headline']) ?> - The Daily News
    </title>
    <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #171717;
        }


        /* =========================
           HEADER
        ========================= */

        header {
            background: #111;
            color: white;
            padding: 20px 0;
        }


        .header {
            width: 90%;
            max-width: 1200px;
            margin: auto;

            display: flex;
            justify-content: space-between;
            align-items: center;
        }


        .logo {
            font-family: Georgia, serif;
            font-size: 28px;
            font-weight: bold;
        }


        .nav a {
            color: white;
            text-decoration: none;
            margin-left: 25px;
            font-size: 14px;
        }


        .nav a:hover {
            color: #d71920;
        }


        /* =========================
           ARTICLE CONTAINER
        ========================= */

        .article-container {
            width: 90%;
            max-width: 1000px;

            margin: 50px auto;
        }


        /* =========================
           ARTICLE HEADER
        ========================= */

        .article-header {
            text-align: center;
            margin-bottom: 35px;
        }


        .category {
            display: inline-block;

            background: #d71920;
            color: white;

            padding: 7px 14px;

            border-radius: 4px;

            font-size: 12px;
            font-weight: bold;

            text-transform: uppercase;

            margin-bottom: 8px;
        }


        .headline {
            font-family: Georgia, serif;

            font-size: clamp(38px, 6vw, 64px);

            line-height: 1.1;

            margin-bottom: 5px;
        }


        .author {
            color: #777;
            font-size: 14px;
        }


        .author strong {
            color: #222;
        }


        /* =========================
           ARTICLE IMAGE
        ========================= */

        .article-image-container{
            height: 500px;
            width: 100%;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .article-image {
            width: 50%;

            max-height: 400px;

            object-fit:unset;

            display: block;

            border-radius: 8px;

            margin-bottom: 0px;
            margin-top: -10%;
            padding: 10px;
        }


        /* =========================
           ARTICLE CONTENT
        ========================= */

        .article-box {
            background: white;

            padding: 10px;

            border-radius: 8px;

            box-shadow: 0 3px 20px rgba(0,0,0,0.08);
        }


        .article-content {
            font-family: Georgia, serif;

            font-size: 20px;

            line-height: 1.9;

            color: #333;

            white-space: pre-line;
        }


        /* =========================
           FOOTER
        ========================= */

        .article-footer {
            margin-top: 45px;

            padding-top: 25px;

            border-top: 1px solid #ddd;

            display: flex;

            justify-content: space-between;

            align-items: center;
        }


        .written-by {
            color: #777;
            font-size: 14px;
        }


        .written-by strong {
            color: #222;
        }


        .back-button {
            background: #d71920;

            color: white;

            text-decoration: none;

            padding: 12px 20px;

            border-radius: 5px;

            font-weight: bold;

            transition: 0.2s;
        }



        .back-button:hover {
            background: #a90000;
        }
         .delete-button {
            background: #d71920;

            color: white;

            text-decoration: none;

            padding: 12px 20px;

            border-radius: 5px;

            font-weight: bold;

            transition: 0.2s;
        }
         .delete-button:hover {
            background: #a90000;
        }



       

        @media(max-width: 700px) {

            .header {
                flex-direction: column;
                gap: 15px;
            }


            .nav a {
                margin: 0 8px;
            }


            .article-container {
                width: 94%;
                margin: 30px auto;
            }


            .headline {
                font-size: 38px;
            }


            .article-box {
                padding: 25px;
            }


            .article-content {
                font-size: 18px;
                line-height: 1.7;
            }


            .article-footer {
                flex-direction: column;

                align-items: flex-start;

                gap: 20px;
            }

        }

    </style>

</head>


<body>




<header>

    <div class="header">

        <div class="logo">
            THE DAILY NEWS
        </div>


        <nav class="nav">

            <a href="front.php">
                Home
            </a>

            <a href="articles.php">
                Articles
            </a>

            <a href="editor.php">
                Editor
            </a>

        </nav>

    </div>

</header>






<main class="article-container">


    <div class="article-header">

        <!-- CATEGORY -->

        <span class="category">

            <?= htmlspecialchars($article['category']) ?>

        </span>


        <!-- HEADLINE -->

        <h1 class="headline">

            <?= htmlspecialchars($article['headline']) ?>

        </h1>


        <!-- AUTHOR -->

        <div class="author">

            By

            <strong>
                <?= htmlspecialchars($article['author']) ?>
            </strong>

        </div>

    </div>



    <!-- IMAGE -->

   <div class="article-image-container">

        <?php if (!empty($article['image_url'])): ?>

            <img src="<?= htmlspecialchars($article['image_url']) ?>" alt="Article image" class="article-image">

        <?php endif; ?>
   </div>


    <!-- ARTICLE BODY -->

    <div class="article-box">

        <div class="article-content">

            <?= htmlspecialchars($article['content']) ?>

        </div>



        <!-- ARTICLE FOOTER -->

        <div class="article-footer">

            <div class="written-by">

                Written by

                <strong>
                    <?= htmlspecialchars($article['author']) ?>
                </strong>

            </div>


            <div class="actions">

                <a href="articles.php" class="back-button">
                    Back to Articles
                </a>

            </div>
               <form action="delete_article.php" method="POST">

    <input type="hidden" name="article_id"
           value="<?php echo $article['id']; ?>">

    <button type="submit" class="delete-button">
        Delete Article <i class="bi bi-trash"></i>
    </button>

</form>

        </div>

    </div>


</main>


</body>

</html>
