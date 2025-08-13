<?php 


$id = $_GET['id'] ?? null;
if(!$id) {
    header("Location: index.php");
    exit;
} 


$pdo = new PDO('mysql:host=localhost;dbname=products', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$statement = $pdo->prepare('SELECT * FROM products WHERE id = :id');
$statement->bindValue(':id', $id);
$statement->execute();
$product = $statement->fetch(PDO::FETCH_ASSOC);

echo '<pre>';
var_dump($product);
echo '</pre>';

?>