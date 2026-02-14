<?php
session_start();
if (isset($_GET['remove'])) {
    $id_to_remove = $_GET['remove'];
    
    if (isset($_SESSION['cart'][$id_to_remove])) {
        unset($_SESSION['cart'][$id_to_remove]);
        
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    
    header("Location:cart.php");
    exit();
}

if (isset($_POST['add_to_cart'])) {
    $newItem = [
        'name'  => $_POST['product_name'],
        'price' => $_POST['product_price'],
        'image' => $_POST['product_image']
    ];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    $_SESSION['cart'][] = $newItem;
}
if (isset($_GET['empty'])) {
    unset($_SESSION['cart']);
    header("Location: dashboard.php");
}
?>
<style>
        body {
        text-align: center;
    }
    .cart-container {
    display: grid;
    gap: 20px;
    grid-template-columns: auto auto auto auto;
    max-width: 700;
    margin: 0 auto;
    }
        .cart-price {
        display: grid;
        gap: 20px;
        margin: 20px;
    }
        .cart-item {
        background: #c564b457;
        border-radius: 20px;
        margin: 0 auto;
        padding: 20px;
        } 
        .short {
            padding-left: 253px;
        }
        a {
            text-decoration: none;
            background: linear-gradient(180deg, #6C63FF, #FF6584);
            padding: 10px;
            border-radius: 25px;
            color: white;
        }
        button {
            outline: none !important;
            border: none;
            background: white;
        }
        a#place-order-unique {
            padding: 12px;
            background: green;
            text-decoration: none;
        }
        
    </style>

<h2>Your Shopping Cart</h2>
<div class="cart-container">
    <?php if (!empty($_SESSION['cart'])): ?>
        <?php 
            $total = 0; 
            foreach ($_SESSION['cart'] as $key => $item): 
                $total += $item['price']; 
        ?>
            <div class="cart-item">
                <img src="<?php echo $item['image']; ?>" width="100">
                <div class="cart-price">
                    <span><?php echo htmlspecialchars($item['name']); ?></span>
                    <span>$<?php echo htmlspecialchars($item['price']); ?></span>
                </div>
                 <a href="cart.php?remove=<?php echo $key; ?>" class="remove-btn">Remove</a>
            </div>
        <?php endforeach; ?>

        
    <?php else: ?>
        <div class="short">
        <p>Your cart is empty.</p>
        <p><a href="dashboard.php">Go to Products</a></p>
       </div>
    <?php endif; ?>
</div>
<p><a href="dashboard.php">Add More items</a></p>
    <div class="cart-summary" style="margin-top: 20px; border-top: 1px solid #ccc; padding-top: 10px;">
         <h3>Total Amount: $<?php echo number_format($total, 2); ?></h3>
            <div class="order-button">
               <button><a href="order.php" class="order-button" id="place-order-unique">Place Order</a></button>

            </div>
    </div>

