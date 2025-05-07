<?php
include 'functions.php';
// Connect to MySQL database
$pdo = pdo_connect_mysql();
// Get the page via GET request (URL param: page), if non exists default the page to 1
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
// Number of records to show on each page
$records_per_page = 5;

// Prepare the SQL statement and get records from our contacts table, LIMIT will determine the page
$stmt = $pdo->prepare('SELECT * FROM product ORDER BY id LIMIT :current_page, :record_per_page');
$stmt->bindValue(':current_page', ($page-1)*$records_per_page, PDO::PARAM_INT);
$stmt->bindValue(':record_per_page', $records_per_page, PDO::PARAM_INT);
$stmt->execute();
// Fetch the records so we can display them in our template.
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get the total number of contacts, this is so we can determine whether there should be a next and previous button
$num_products = $pdo->query('SELECT COUNT(*) FROM product')->fetchColumn();
?>

<?=template_header('product')?>

<div class="content product">
	<h2>page to create products</h2>
	<a href="create.php" class="create-product" style="font-size: 15px">create product</a>
	<table style="width: 100%; padding-top: 30px; border-collapse: collapse;">
        <thead style="background-color: #fcb9b2; border-bottom: 1px solid #d3dae0;">
            <tr>
                <td style="padding: 10px; font-weight: bold; color: black; font-size: 18px;">id</td>
                <td style="padding: 10px; font-weight: bold; color: black; font-size: 18px;">nama</td>
                <td style="padding: 10px; font-weight: bold; color: black; font-size: 18px;">harga</td>
                <td style="padding: 10px; font-weight: bold; color: black; font-size: 18px;">stok</td>
                <td style="padding: 10px; font-weight: bold; color: black; font-size: 18px;"></td>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
            <tr style="border-bottom: 1px solid #d3dae0;">
                <td style="padding: 10px;"><?=$product['id']?></td>
                <td style="padding: 10px;"><?=$product['nama']?></td>
                <td style="padding: 10px;"><?=$product['harga']?></td>
                <td style="padding: 10px;"><?=$product['stok']?></td>
                <td class="actions" style="padding: 8px;">
                <a href="update.php?id=<?=$product['id']?>" class="edit" style="padding: 10px 12px; background-color: grey"><i class="fas fa-pen fa-xs"></i></a>
                <a href="delete.php?id=<?=$product['id']?>" class="trash" style="padding: 10px 12px; background-color: grey"><i class="fas fa-trash fa-xs"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
	<div class="pagination">
		<?php if ($page > 1): ?>
		<a href="product.php?page=<?=$page-1?>"><i class="fas fa-angle-double-left fa-sm"></i></a>
		<?php endif; ?>
		<?php if ($page*$records_per_page < $num_products): ?>
		<a href="product.php?page=<?=$page+1?>"><i class="fas fa-angle-double-right fa-sm"></i></a>
		<?php endif; ?>
	</div>
</div>

<?=template_footer()?>

<footer style="background: #333; color: #fff; text-align: center; padding: 0.5rem 0; position: fixed; left: 0; right: 0; width: 100%; bottom: 0;">
        <p>&copy; 2024 ab.florist. We are here with all our love for you.</p>
    </footer>