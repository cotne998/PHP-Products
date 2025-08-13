<?php 

$pdo = new PDO('mysql:host=localhost;dbname=products', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


$statement = $pdo->prepare('SELECT * FROM products');
$statement->execute();
$products = $statement->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>products</title>
</head>
<body>
    <h1>PRODUCTS</h1>

        <a class="add-button" type="button" href="/products/create.php">Add new product</a>
        <section class="products">
            <div class="products-header">
                <div>IMAGE</div>
                <div>NAME</div>
                <div>DESCRIPTION</div>
                <div>PRICE</div>
                <div>DATE</div>
            </div>
            <?php foreach($products as $product) { ?>
                <div class="product-box">
                    <div>
                        <?php if($product['image']): ?>
                            <img class="product-image" src="<?php echo $product['image'] ?>" alt="<?php echo $product['title'] . " image" ?>">
                        <?php endif ?>
                    </div>
                    <div><?php echo $product['title'] ?></div>
                    <div><?php echo $product['description'] ?></div>
                    <div><?php echo $product['price'] ?></div>
                    <div><?php echo $product['create_date'] ?></div>
                    <div class="buttons-div">
                        <a href="update.php?id=<?php $product['id'] ?>" class="edit-button">EDIT</a>
                        <form method="post" action="delete.php">
                            <input type="hidden" name="id" value="<?php echo $product['id'] ?>">
                            <button type="submit" class="delete-button">DELETE</a>
                        </form>
                    </div>
                </div>
            <?php } ?>
    </section>
</body>
</html>