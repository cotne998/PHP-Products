<?php 

    $pdo = new PDO('mysql:host=localhost;dbname=products', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // echo '<pre>';
    // var_dump($_SERVER);
    // echo '</pre>';


    $errors = [];

    $title = '';
    $description = '';
    $price = '';

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $image = $_FILES['image'] ?? null;
        $imagePath = '';

        if(!is_dir('images')) {
            mkdir('images');
        }

        if($image) {
            $imagePath = 'images/'.randomString(8).'/'.$image['name'];
            mkdir(dirname($imagePath), 0777, true);
            move_uploaded_file($image['tmp_name'], $imagePath);
        }

         if(!$title) {
        $errors[] = "Product title is required";
        }

        if(!$price) {
            $errors[] = "Product price is not valid";
        }

        if(empty($errors)) {
            $statement = $pdo->prepare("INSERT INTO products (title, image, description, price, create_date)
            VALUES (:title, :image, :description, :price, :date)");

            $statement->bindValue(':title', $title);
            $statement->bindValue(':image', $imagePath);
            $statement->bindValue(':description', $description);
            $statement->bindValue(':price', $price);
            $statement->bindValue(':date', date('Y-m-d H:i:s'));

            $statement->execute();
            header('Location: index.php');
        }
    }

    function randomString($n)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*()_+-=[]{}|;:\",.<>?/';
        $str = '';
        
        for ($i = 0; $i < $n; $i++) {
            $index = rand(0, strlen($characters) - 1);
            $str .= $characters[$index];
        }
        
        return $str;
    }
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
    <h1>Add new product</h1>

    <?php if(!empty($errors)): ?>
        <div class="error-div">
            <?php foreach($errors as $error): ?>
            <p class="error-text"> <?php echo $error ?> </p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

   

    <form method="post" enctype="multipart/form-data">
        <div class="input-div">
            <label>Product Image</label>
            <input class="file-input" name="image" type="file">
        </div>
        <div class="input-div">
            <label>Product title</label>
            <input class="title-input" name="title" type="text"  value="<?php echo $title ?>">
        </div>
        <div class="input-div">
            <label>Product description</label>
            <textarea class="text-input" name="description" value="<?php echo $description ?>"></textarea>
        </div>
         <div class="input-div">
            <label>Product price</label>
            <input class="title-input" type="number" name="price" value="<?php echo $price ?>">
        </div>
        <button class="submit-button" type="submit">Submit</button>
    </form>
</body>
</html>