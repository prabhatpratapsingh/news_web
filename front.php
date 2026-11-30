<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>The Daily News</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:Arial,sans-serif;background:#f5f5f5;color:#171717}
header{background:#111;color:white}
.top{max-width:1200px;margin:auto;padding:22px 20px;display:flex;justify-content:space-between;align-items:center}
.logo{font-family:Georgia,serif;font-size:32px;font-weight:bold}
.tag{color:#bbb}
nav{background:#d71920;overflow:auto}
nav div{max-width:1200px;margin:auto;display:flex}
nav a{color:white;text-decoration:none;padding:14px 18px;font-weight:bold;white-space:nowrap}
nav a:hover{background:#a90000}
.container{max-width:1200px;margin:25px auto;padding:0 20px}
.breaking{background:#d71920;color:white;padding:12px 15px;font-weight:bold;margin-bottom:25px}
.grid{display:grid;grid-template-columns:2fr 1fr;gap:25px}
.hero,.card{background:white;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px #0001}
.hero img,.card img{width:100%;height:260px;object-fit:cover}
.hero-content,.card-content{padding:18px}
h1{font-family:Georgia,serif;font-size:32px;margin-bottom:10px}
h2{font-family:Georgia,serif;margin-bottom:8px}
p{line-height:1.6;color:#555}
.news-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-top:25px}
.card img{height:170px}
.category{color:#d71920;font-size:13px;font-weight:bold;text-transform:uppercase}
.date{font-size:12px;color:#888;margin-top:10px}
.search{padding:10px 14px;border-radius:5px;border:0;width:220px}
footer{margin-top:40px;background:#111;color:#aaa;text-align:center;padding:30px}
@media(max-width:800px){
 .grid,.news-grid{grid-template-columns:1fr}
 .top{display:block;text-align:center}
 .search{margin-top:15px;width:100%}
 h1{font-size:25px}
}
.editor a{
    text-decoration:none;
    color:white;
    font-weight:bold;
}


.badge{
  background:#d71920;
  padding:8px 12px;
  border-radius:5px;
  font-size:13px;
}
.edit{
  height: 30px;
  width: 70px;
   background:#d71920;
  padding:8px 12px;
  border-radius:5px;
  font-size:13px;
  position:relative;
 left: 1100px;
  top: 20px;
}
</style>
</head>
<body>

<header>
  <div class="top">
    <div>
      <div class="logo">THE DAILY NEWS</div>
      <div class="tag">Truth. Facts. Every Day.</div>
    </div>
    <input class="search" id="search" placeholder="Search news..." onkeyup="searchNews()">
   <div class="badge editor"><a href="editor.php">Editor Login</a></div>
  </div>
  
  <nav>
    <div>
      <a href="front.php">Home</a>
      <a href="#">India</a>
      <a href="#">World</a>
      <a href="#">Business</a>
      <a href="#">Sports</a>
      <a href="#">Technology</a>
      <a href="#">Entertainment</a>
      <a href="articles.php">Articles</a>
    </div>
  </nav>
</header>

<main class="container">

<div class="breaking">🔴 BREAKING NEWS: Latest headlines and important updates</div>

<section class="grid">
  <article class="hero">
    <img src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=1200&q=80">
    <div class="hero-content">
      <div class="category">Top Story</div>
      <h1>Welcome to The Daily News</h1>
      <p>Your new destination for the latest news, stories and updates from India and around the world.</p>
      <div class="date">September 29, 2026</div>
    </div>
  </article>

  <article class="card">
    <img src="https://images.unsplash.com/photo-1521295121783-8a321d551ad2?auto=format&fit=crop&w=800&q=80">
    <div class="card-content">
      <div class="category">World</div>
      <h2>World News & Global Updates</h2>
      <p>Read the latest developments from around the world.</p>
    </div>
  </article>
</section>

<section class="news-grid" id="news">

<article class="card">
<img src="https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=800&q=80">
<div class="card-content">
<div class="category">Business</div>
<h2>Business & Economy</h2>
<p>Markets, companies, finance and economic news.</p>
<div class="date">Today</div>
</div>
</article>

<article class="card">
<img src="https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&fit=crop&w=800&q=80">
<div class="card-content">
<div class="category">Sports</div>
<h2>Latest Sports News</h2>
<p>Scores, events, teams and sporting stories.</p>
<div class="date">Today</div>
</div>
</article>

<article class="card">
<img src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=800&q=80">
<div class="card-content">
<div class="category">Technology</div>
<h2>Technology & Innovation</h2>
<p>Technology, AI, gadgets and digital trends.</p>
<div class="date">Today</div>
</div>
</article>

<article class="card">
<img src="https://images.unsplash.com/photo-1485846234645-a62644f84728?auto=format&fit=crop&w=800&q=80">
<div class="card-content">
<div class="category">Entertainment</div>
<h2>Entertainment News</h2>
<p>Movies, television, celebrities and culture.</p>
<div class="date">Today</div>
</div>
</article>

<article class="card">
<img src="https://images.unsplash.com/photo-1509099836639-18ba02c7c55a?auto=format&fit=crop&w=800&q=80">
<div class="card-content">
<div class="category">India</div>
<h2>India News</h2>
<p>Important news and stories from across India.</p>
<div class="date">Today</div>
</div>
</article>

<article class="card">
<img src="https://images.unsplash.com/photo-1495020689067-958852a7765e?auto=format&fit=crop&w=800&q=80">
<div class="card-content">
<div class="category">Latest</div>
<h2>Today's Top Headlines</h2>
<p>Stay updated with the day's important stories.</p>
<div class="date">Today</div>
</div>
</article>

</section>
</main>

<footer>
  <strong>THE DAILY NEWS</strong>
  <p>© 2026 The Daily News. All rights reserved.</p>
   <p> Register yourself to post your own articles </p>
   <div class="edit editor"><a href="register.php">Register</a></div>    

    

</div>


</footer>

<script>
function searchNews(){
  const q=document.getElementById("search").value.toLowerCase();
  document.querySelectorAll("#news .card").forEach(card=>{
    card.style.display=card.innerText.toLowerCase().includes(q)?"block":"none";
  });
}



</script>


</body>
</html>
