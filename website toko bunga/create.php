<?php
include 'functions.php';
$pdo = pdo_connect_mysql();
$msg = '';
// Check if POST data is not empty
if (!empty($_POST)) {
    // Post data not empty insert a new record
    // Set-up the variables that are going to be inserted, we must check if the POST variables exist if not we can default them to blank
    $id = isset($_POST['id']) && !empty($_POST['id']) && $_POST['id'] != 'auto' ? $_POST['id'] : NULL;
    // Check if POST variable "name" exists, if not default the value to blank, basically the same for all variables
    $nama = isset($_POST['nama']) ? $_POST['nama'] : '';
    $harga = isset($_POST['harga']) ? $_POST['harga'] : '';
    $stok = isset($_POST['stok']) ? $_POST['stok'] : '';

    // Insert new record into the contacts table
    $stmt = $pdo->prepare('INSERT INTO product VALUES (?, ?, ?, ?)');
    $stmt->execute([$id, $nama, $harga, $stok]);
    // Output message
    $msg = 'membuat data produk berhasilll!';
}
?>

<?=template_header('Create')?>

<div class="content update">
	<h2>Create product</h2>
    <form action="create.php" method="post">
        <label for="id">ID</label>
        <input type="number" name="id" value="auto" id="id">
        <label for="nama">Nama</label>
        <input type="text" name="nama" id="nama">
        <label for="harga">harga</label>
        <input type="text" name="harga" id="harga">
        <label for="stok">stok</label>
        <input type="number" name="stok" id="stok">
        <input type="submit" value="Create">
    </form>
    <?php if ($msg): ?>
    <p><?=$msg?></p>
    <?php endif; ?>
</div>

<?=template_footer()?>