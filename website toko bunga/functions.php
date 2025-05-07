<?php
function pdo_connect_mysql() {
    $DATABASE_HOST = 'localhost';
    $DATABASE_USER = 'root';
    $DATABASE_PASS = '';
    $DATABASE_NAME = 'data_saya';
    try {
    	return new PDO('mysql:host=' . $DATABASE_HOST . ';dbname=' . $DATABASE_NAME . ';charset=utf8', $DATABASE_USER, $DATABASE_PASS);
    } catch (PDOException $exception) {
    	// If there is an error with the connection, stop the script and display the error.
    	exit('Failed to connect to database!');
    }
}
function template_header($title) {
echo <<<EOT

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <link rel="stylesheet" type="text/css" href="style2.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css">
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

EOT;
}
function template_footer() {
echo <<<EOT
    </body>
</html>
EOT;
}
?>