<?php
include 'functions.php';
$pdo = pdo_connect_mysql();
$msg = '';
// Check if the contact id exists, for example update.php?id=1 will get the contact with the id of 1
if (isset($_GET['id'])) {
    if (!empty($_POST)) {
        // This part is similar to the create.php, but instead we update a record and not insert
        $id = isset($_POST['id']) ? $_POST['id'] : NULL;
        $nama = isset($_POST['nama']) ? $_POST['nama'] : '';
        $harga = isset($_POST['harga']) ? $_POST['harga'] : '';
        $stok = isset($_POST['stok']) ? $_POST['stok'] : '';

        // Update the record
        $stmt = $pdo->prepare('UPDATE product SET id = ?, nama = ?, harga = ?, stok = ? WHERE id = ?');
        $stmt->execute([$id, $nama, $harga, $stok, $_GET['id']]);
        $msg = 'update data produk telah berhasill!';
    }
    // Get the contact from the contacts table
    $stmt = $pdo->prepare('SELECT * FROM product WHERE id = ?');
    $stmt->execute([$_GET['id']]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$product) {
        exit('product doesn\'t exist with that ID!');
    }
} else {
    exit('No ID specified!');
}
?>

<?=template_header('product')?>

<div class="content update">
	<h2>Update product #<?=$product['id']?></h2>
    <form action="update.php?id=<?=$product['id']?>" method="post">
        <label for="id">ID</label>        
        <input type="number" name="id" value="<?=$product['id']?>" id="id">
        <label for="nama">Nama</label>
        <input type="text" name="nama" value="<?=$product['nama']?>" id="nama">
        <label for="harga">harga</label>        
        <input type="text" name="harga" value="<?=$product['harga']?>" id="harga">
        <label for="stok">stok</label>
        <input type="number" name="stok" value="<?=$product['stok']?>" id="stok">
        <input type="submit" value="Update">
    </form>
    <?php if ($msg): ?>
    <p><?=$msg?></p>
    <?php endif; ?>
</div>

<?=template_footer()?>