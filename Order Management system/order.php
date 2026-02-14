<?php 
session_start();

$cartItems = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$totalPrice = 0; 
$totalDiscount = 0; 
$finalPrice = 0; 

foreach ($cartItems as $item) {

    $pricePerUnit = $item['price'];
    $quantity = $item['products'] ?? 1; 

    $discountPercent = $item['discount_percent'] ?? 0;

    $itemTotalBeforeDiscount = $pricePerUnit * $quantity;
    $discountAmountPerItem = ($itemTotalBeforeDiscount * $discountPercent) / 100;

    $totalPrice += $itemTotalBeforeDiscount; 
    $totalDiscount += $discountAmountPerItem; 
}

$totalDiscount = ($itemTotalBeforeDiscount * $discountPercent) / 100;
$_SESSION['total'] =$totalDiscount;

$finalPrice = $totalPrice - $totalDiscount;

$_SESSION['total'] = $finalPrice;

$fnameErr = $lnameErr = $selectionErr = $houseaddErr = $cityErr = $zipErr = $numberErr = $emailErr ="";
$fname = $lname = $selection =$houseadd = $city =$zip = $number =$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (empty($_POST["fname"])) {
    $fnameErr = "first Name is required";
  } else {
    $name = test_input($_POST["fname"]);
  }

 if (empty($_POST["lname"])) {
    $lnameErr ="last Name is required";
  }

  if (empty($_POST["selection"])) {
    $selectionErr =" Select any State";
  } 

  if (empty($_POST["houseadd"])) {
    $houseaddErr ="House Address is Required";
  } 
  if (empty($_POST["city"])) {
    $cityErr ="City is required";
  } 
  if (empty($_POST["zip"])) {
    $zipErr ="Zip Code is required";
  } 
  if (empty($_POST["number"])) {
    $numberErr ="Number is required";
  } 
  
  
  if (empty($_POST["email"])) {
    $emailErr = "Email is required";
  } else {
    $email = test_input($_POST["email"]);
  }
    if (
        empty($fnameErr) && empty($lnameErr) && empty($selectionErr) &&
        empty($houseaddErr) && empty($cityErr) && empty($zipErr) &&
        empty($numberErr) && empty($emailErr)
    ) {
        header("Location: placed.php");
        exit();
    }
}

function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}

?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;

        }

        body {
            color: #222;
            text-align: center;
            padding-top: 20px;
        }



        .container {
            width: 100%;
            padding-right: 15px;
            padding-left: 15px;
            margin-right: auto;
            margin-left: auto;
        }

        @media (min-width: 1200px) {
            .container {
                max-width: 1140px;
            }
        }

        .d-flex {
            display: flex;
            flex-direction: row;
            background: #f7f7f7;
            border-radius: 0 0 5px 5px;
            padding: 25px;
        }

        form {
            flex: 4;
        }

        .Yorder {
            flex: 2;
        }

        .title {
            background: #318731;
            border-radius: 5px 5px 0 0;
            padding: 20px;
            color: #f6f6f6;
        }

        h2 {
            margin: 0;
            padding-left: 15px;
        }

        .required {
            color: red;
        }
        span.error {
            color: red;
        }

        label,
        table {
            display: block;
            margin: 15px;
        }

        label>span {
            float: left;
            width: 25%;
            margin-top: 12px;
            padding-right: 10px;
        }

        input[type="text"],
        input[type="tel"],
        input[type="email"],
        select {
            width: 70%;
            height: 30px;
            padding: 5px 10px;
            margin-bottom: 10px;
            border: 1px solid #dadada;
            
        }

        select {
            width: 72%;
            height: 45px;
            padding: 5px 10px;
            margin-bottom: 10px;
        }

        .Yorder {
            margin-top: 15px;
            height: 600px;
            padding: 20px;
            border: 1px solid #dadada;
        }

        table {
            margin: 0;
            padding: 0;
        }

        th {
            border-bottom: 1px solid #dadada;
            padding: 10px 0;
        }

        tr>td:nth-child(1) {
            text-align: left;
            color: #2d2d2a;
        }

        tr>td:nth-child(2) {
            text-align: right;
            color: #318731;
        }

        td {
            border-bottom: 1px solid #dadada;
            padding: 25px 25px 25px 0;
        }

        p {
            display: block;
            color: #888;
            margin: 0;
            padding-left: 25px;
        }

        .Yorder>div {
            padding: 15px 0;
        }

        button {
            width: 50%;
            margin-top: 10px;
            padding: 10px;
            border: none;
            border-radius: 30px;
            background: #318731;
            color: #fff;
            font-size: 15px;
            font-weight: bold;
        }

        button:hover {
            cursor: pointer;
            background: #0c5a0c;
        }
         .back-button {
            margin: 20px;
        }
        .back-button button {
            width: 20%;
        }

        a#back-home-button {
            text-decoration: none;
            color: white;
        }
        a#forward-home-button{
             text-decoration: none;
            color: white;
        }
        
    </style>
</head>

<body>
    <div class="container">
        <h1>Place Your Order</h1>
        <div class="container">
            <div class="title">
                <h2>Fill Your Information</h2>
            </div>
            <div class="d-flex">
                <form action="order.php" method="POST">
                    <label>
                        <span class="fname">First Name <span class="required">*</span></span>
                        <input type="text" name="fname" placeholder="Enter Your First Name">
                         
                    </label>
                    <span class="error"><?php echo $fnameErr;?></span>
                    <label>
                        <span class="lname">Last Name <span class="required">*</span></span>
                        <input type="text" name="lname" placeholder="Enter Your Last Name">
                         
                    </label>
                    <span class="error"><?php echo $lnameErr;?></span>
                    <label>
                        <span>State <span class="required">*</span></span>
                        <select name="selection">
                            <option value="select">Select a State...</option>
                            <option value="PUN">Punjab</option>
                            <option value="CHD">Chandigarh</option>
                            <option value="HP">Himchal Pardesh</option>
                            <option value="HR">Haryana</option>

                        </select>
                        
                    </label>
                    <span class="error"><?php echo $selectionErr;?></span>
                    <label>
                        <span>Street Address <span class="required">*</span></span>
                        <input type="text" name="houseadd" placeholder="House number and street name">
                         
                    </label>
                    <span class="error"><?php echo $houseaddErr;?></span>
                    <label>
                        <span>City <span class="required">*</span></span>
                        <input type="text" name="city" placeholder="Enter Your City">
                        
                    </label>
                     <span class="error"> <?php echo $cityErr;?></span>

                    <label>
                        <span> ZIP Code <span class="required">*</span></span>
                        <input type="text" name="zip" placeholder="Enter Your Zip Code">
                        
                    </label>
                    <span class="error"> <?php echo $zipErr;?></span>
                    <label>
                        <span>Phone <span class="required">*</span></span>
                        <input type="tel" name="number" placeholder="Enter Your Phone Number">
                         
                    </label>
                    <span class="error"> <?php echo $numberErr;?></span>
                    <label>
                        <span>Email Address <span class="required">*</span></span>
                        <input type="email" name="email" placeholder="Enter Your Email">
                         
                    </label>
                    <span class="error"><?php echo $emailErr;?></span>
                    <div class="btn-button">
                        <button type="submit">Placed Order</button>
                    </div>
                </form>
                <div class="Yorder">
                    <table>
                        <tr>
                            <th colspan="2">Your order</th>
                        </tr>
                        <?php if (!empty($cartItems)): ?>
                        <?php foreach ($cartItems as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td>$<?php echo htmlspecialchars($item['price']); ?></td>

                        </tr>
                        <?php endforeach; ?>
                        
                        <tr>
                            <td>Discount</td>
                           
                            <td>-$<?php echo number_format($totalDiscount, 2); ?></td> 
                        </tr>
                        <tr>
                            <td><strong>Total Amount</strong></td>
                            
                            <td><strong>$<?php echo number_format($finalPrice, 2); ?></strong></td>
                        </tr>
                        <?php else: ?>
                        <tr>
                            <td colspan="2">Your cart is empty.</td>
                        </tr>
                        <?php endif; ?>
                    </table>
                    
                    <div>
                        <input type="radio" name="dbt" value="cd" checked> Cash on Delivery
                    </div>
                    <div>
                        <input type="radio" name="dbt" value="cd"> Paypal
                    </div>
                    

                </div>
            </div>
        </div>
    </div>
    <div class="back-button">
        <button><a href="dashboard.php" class="back-button" id="back-home-button">Go To Products</a></button>
    </div>

</body>

</html>