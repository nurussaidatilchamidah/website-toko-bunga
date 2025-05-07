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
    </ol>
    </nav>

    <?php echo "<h1>Hi! " . $_SESSION['username'] . "</h1>"; ?>

    <section id="date" class="date">
        <div class="container">
        <div class="row justify-content-center">
        <div class="col-3 text-center">
        <img src="logo.jpg" alt="foto" class="img-responsive rounded-circle" style="width: 210px;">
        </div>
        <div class="col-7">
            <h2>Contact Information</h2>
            <p>WhatsApp : +62 8233 4774 215</p>
            <p>Instagram / Tiktok : ab.florist</p>
            <p>Alamat : parengan, tuban, jawa timur</p>
            <a href="https://maps.app.goo.gl/uqWBznByN8WDFW4h7" class="btn btn-dark btn-sm my-3">alamat lebih jelasnyaa</a>

        </div>
        </div>
        </div>
    </section>
   
    <footer style="background: #333; color: #fff; text-align: center; padding: 0.5rem 0; position: fixed; left: 0; right: 0; width: 100%; bottom: 0;">
        <p>&copy; 2024 ab.florist. We are here with all our love for you.</p>
    </footer>

</body>
</html>
