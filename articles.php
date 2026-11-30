<?php

// session_start();
require_once "connection.php";
// if (!isset($_SESSION['email'])) {
//     header("Location: login.php");
//     exit();
// }

$query = "SELECT * FROM articles";
$result = mysqli_query($connection, $query);

if (!$result) {
    die("Database query failed: " . mysqli_error($connection));
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Articles - The Daily News</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #171717;
        }

        header {
            background: #111;
            color: white;
            padding: 20px;
        }

        .header {
            max-width: 1100px;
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
            margin-left: 20px;
            font-size: 14px;
        }

        .nav a:hover {
            color: #d71920;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-title {
            font-family: Georgia, serif;
            font-size: 36px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 30px;
        }

        .articles {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .article-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 15px #0001;
            transition: transform 0.2s;
        }

        .article-card:hover {
            transform: translateY(-4px);
        }

        .article-image {
            width: 100%;
            height: 210px;
            object-fit: cover;
            background: #ddd;
        }

        .article-content {
            padding: 20px;
        }

        .category {
            display: inline-block;

            background: #d71920;
            color: white;

            padding: 5px 9px;

            border-radius: 4px;

            font-size: 12px;
            font-weight: bold;

            margin-bottom: 10px;
        }

        .article-title {
            font-family: Georgia, serif;
            font-size: 23px;
            margin-bottom: 10px;
            line-height: 1.3;
        }

        .author {
            color: #777;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .article-text {
            color: #444;
            line-height: 1.6;

            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* READ MORE BUTTON */

        .read-more {
            display: inline-block;

            margin-top: 15px;

            color: #d71920;

            background: none;
            border: none;

            font-weight: bold;
            font-size: 16px;

            cursor: pointer;

            padding: 0;
        }

        .read-more:hover {
            color: #a90000;
        }

        .no-articles {
            background: white;
            padding: 40px;
            text-align: center;
            border-radius: 10px;
            color: #777;
        }

        @media(max-width: 900px) {

            .articles {
                grid-template-columns: repeat(2, 1fr);
            }

        }

        @media(max-width: 600px) {

            .articles {
                grid-template-columns: 1fr;
            }

            .header {
                flex-direction: column;
                gap: 15px;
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

            <div class="nav">

                <a href="front.php">Home</a>
                <a href="articles.php">Articles</a>
                <a href="editor.php">Editor</a>
                <a href="admin_panel.php">Admin Panel</a>

            </div>

        </div>

    </header>


    <main class="container">

        <h1 class="page-title">
            Latest Articles
        </h1>

        <p class="subtitle">
            Stay updated with the latest news and stories.
        </p>

 <!-- <form action="articles_profile.php" method="POST" enctype="multipart/form-data">
     -->
 

        <?php if (mysqli_num_rows($result) > 0): ?>

            <div class="articles">

                <?php while ($article = mysqli_fetch_assoc($result)): ?>

                    <article class="article-card">

                        <?php if (!empty($article['image_url'])): ?>

                            <img src="<?= htmlspecialchars($article['image_url']) ?>" alt="Article image" class="article-image">



                        <?php else: ?>

                            <div class="article-image"></div>

                        <?php endif; ?>


                        <div class="article-content">

                            <span class="category">
                                <?= htmlspecialchars($article['category']) ?>
                            </span>


                            <h2 class="article-title">
                                <?= htmlspecialchars($article['headline']) ?>
                            </h2>


                            <div class="author">
                                By <?= htmlspecialchars($article['author']) ?>
                            </div>


                            <p class="article-text">
                                <?= htmlspecialchars($article['content']) ?>
                            </p>


                            <!-- SAVE ARTICLE ID IN SESSION -->

                       
    <!-- PASS ARTICLE ID USING POST -->

<form action="articles_profile.php" method="POST">

    <input type="hidden" name="article_id"
           value="<?= (int)$article['id'] ?>">

    <button type="submit" class="read-more">
        Read Full Article →
    </button>

</form>

                        </div>

                    </article>

                <?php endwhile; ?>

            </div>

        <?php else: ?>

            <div class="no-articles">

                <h2>
                    No articles published yet.
                </h2>

                <p>
                    Articles will appear here once they are published.
                </p>

            </div>

        <?php endif; ?>

    </main>

</body>

</html>