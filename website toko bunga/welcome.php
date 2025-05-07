<?php
include 'functions.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #a2666f;">
  <div class="container">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item  me-4">
          <a class="nav-link" href="index.php" style="font-size: 25px; font-weight: bold;">home</a>
        </li>
        <li class="nav-item me-4">
          <a class="nav-link" href="product.php" style="font-size: 25px; font-weight: bold;">product</a>
        </li>
        <li class="nav-item me-4">
          <a class="nav-link" href="products.html" style="font-size: 25px; font-weight: bold;">display products</a>
        </li>
        <li class="nav-item me-4">
          <a class="nav-link" href="contact.php" style="font-size: 25px; font-weight: bold;">contact</a>
        </li>
        <li class="nav-item me-4">
          <a class="nav-link" href="logout.php" style="font-size: 25px; font-weight: bold;">logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

    <div class="container mt-5">
    <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
    <li class="breadcrumb-item active" aria-current="page">Home</li>
    </ol>
    </nav>

    <?php echo "<h1>Hi! " . $_SESSION['username'] . "</h1>"; ?>


<div class="text-center">
<h3 class="module-title ">&nbsp;</h3>
<h3 class="module-title m-4"><span class="title-left">Selamat Datang di </span><span class="title-right">𝑎𝑏.𝑓𝑙𝑜𝑟𝑖𝑠𝑡 ✿</span></h3>
<p class="text-center">ab.florist menjual berbagai macam bunga asli, bunga buatan (artificial flower), 
serta melayani pembuatan buket bunga. kami memiliki beberapa bunga yang selalu ready stok seperti : bunga mawar, 
bunga sedap malam, bunga pikok, bunga edelweis, dan bunga krisan. dipastikan kami melayani dengan ramah, serta 
respon yang cepat, dan hasil pekerjaan yang super kreatif dan rapi. 
</p>
</div>
<img class="position-center">
    <img class="img-fluid" src="mawar.jpeg" style="width: 14%; height: auto;">
    <img class="img-fluid" src="sedapmalam.jpeg" style="width: 14%; height: auto;">
    <img class="img-fluid" src="pikok.jpeg" style="width: 14%; height: auto;">
    <img class="img-fluid" src="edelweis.jpeg" style="width: 14%; height: auto;">
    <img class="img-fluid" src="krisan.jpeg" style="width: 14%; height: auto;">
    <img class="img-fluid" src="artificial.jpeg" style="width: 14%; height: auto;">
    <img class="img-fluid" src="buket.jpeg" style="width: 13%; height: auto;">
</img>

<footer style="background: #333; color: #fff; text-align: center; padding: 0.5rem 0; position: fixed; left: 0; right: 0; width: 100%; bottom: 0;">
        <p>&copy; 2024 ab.florist. We are here with all our love for you.</p>
    </footer>

</div>
</body>
</html>
