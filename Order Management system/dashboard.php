<?php session_start();

$products = [
    [
        "name" => "Watch",
        "price" => 5000,
        "discount_percent" => 20, 
        "image" => "assets/images/img1.jpg"
    ],
    [
        "name" => "Headphones",
        "price" => 2000,
        "discount_percent" => 15, 
        "image" => "assets/images/img1.jpg"
    ],
    [
        "name" => "Sunglasses",
        "price" => 1500,
        "discount_percent" => 10, 
        "image" => "assets/images/img1.jpg"
    ],
    [
        "name" => "laptop",
        "price" => 50000,
        "discount_percent" => 20,
        "image" => "assets/images/laptop.jpg"
    ],
    [
        "name" => "laptop",
        "price" => 50000,
        "discount_percent" => 20,
        "image" => "assets/images/laptop.jpg"
    ],
    [
        "name" => "Watch",
        "price" => 9000,
        "discount_percent" => 30, 
        "image" => "assets/images/img1.jpg"
    ],
    [
        "name" => "Watch",
        "price" => 10000,
        "discount_percent" => 25, 
        "image" => "assets/images/img1.jpg"
    ],
    [
        "name" => "Watch",
        "price" => 3000,
        "discount_percent" => 20, 
        "image" => "assets/images/img1.jpg"
    ],
    [
        "name" => "Watch",
        "price" => 6000,
        "discount_percent" => 15, 
        "image" => "assets/images/img1.jpg"
    ],
    
];
 ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order-management</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">


    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;

        }

        body {
            background: #f4f6fb;
            color: #222;
        }


        .container {
            display: flex;
            min-height: 100vh;
            background-color: white;
        }

        .dashboard {
            background-color: white;
            margin: 0 auto;
        }

        .dashboard h1 {
            margin: 41px;
        }

        .icon {
            display: flex;
            justify-content: space-between;
            gap: 25px;
        }

        .icon img {
            width: 60px;
            margin-top: 40px;
            margin-left: 40px;
        }

        .button {
            text-align: center;
        }

        .button button {
            padding: 15px;
            border-radius: 25px;
            border: none;
            color: white;
            background: linear-gradient(180deg, #6C63FF, #FF6584);
            cursor: pointer;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
            overflow: scroll;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            margin-top: 50px;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        h2 {
            text-align: center;
            margin: 20px;
        }

        .products-cards1 {
            display: flex;
            gap: 20px;
            padding: 20px;
        }

        .products-cards2 {
            display: flex;
            gap: 20px;
            padding: 20px;
        }

        .cards1 {
            background: #c564b457;
            border-radius: 20px;
            text-align: center;
            border: 1px solid #eac9e4;
        }

        .price-discounts {
            display: flex;
            gap: 20px;
            padding: 20px;
        }

        .discounts span {
            color: green;
            padding-left: 51px;
        }

        .cards1 button {
            padding: 15px;
            border-radius: 25px;
            border: none;
            color: white;
            background: linear-gradient(180deg, #6C63FF, #FF6584);
            cursor: pointer;
            margin-bottom: 20px;
        }

        p.price {
            text-decoration: line-through;
            color: red;
        }

        .cart-item {
            display: grid;
            justify-content: center;
            gap: 20px;
        }

        .cart-container {
            overflow: scroll;
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="dashboard">
            <div class="icon">
                <h1>Products</h1>
                <a href="cart.php" id="cart-link"><img src="assets/images/shopping-cart.png"></a>
            </div>
            <div class="product-container" style="display: grid; gap: 20px;grid-template-columns: auto auto auto;">
            <?php foreach ($products as $product): 
                $originalPrice = $product['price'];
                $discountAmount = ($originalPrice * $product['discount_percent']) / 100;
                $finalPrice = $originalPrice - $discountAmount;
            ?>
            <form method="POST" action="cart.php" class="cards1">
                <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                
                <h3 class="name"><?php echo $product['name']; ?></h3>
                
                <div class="price-discounts">
                    <p class="discounts">
                        <span>$<?php echo number_format($finalPrice, 2); ?></span>
                    </p>
                    <p class="price" style="text-decoration: line-through;">
                        $<?php echo number_format($originalPrice, 2); ?>
                    </p>
                    <small><?php echo $product['discount_percent']; ?>% OFF</small>
                </div>

                <input type="hidden" name="product_name" value="<?php echo $product['name']; ?>">
                <input type="hidden" name="product_price" value="<?php echo $finalPrice; ?>">
                <input type="hidden" name="product_image" value="<?php echo $product['image']; ?>">
                <input type="hidden" name="discount" value="<?php echo $product['discount_percent']; ?>%">
                
                <button type="submit" name="add_to_cart">Add To Cart</button>
            </form>
    <?php endforeach; ?>
</div>

            
        </div>


    </div>



</body>

</html>