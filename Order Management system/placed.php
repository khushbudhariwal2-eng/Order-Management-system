<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Placed Order - Congrlutaion</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
   <style>
     * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;

        }
        .container-box {
            text-align: center;
        }
        h3 {
            color: green;
        }
        .button {
            margin: 20px;
        }
        .text-icon {
            display: flex;
            justify-content: center;
            gap: 10px;
            align-items: center;
        }
        a#back-home-button {
            text-decoration: none;
            padding: 12px;
            background: linear-gradient(180deg, #6C63FF, #FF6584);
            color: white;
            border-radius: 20px;
        }
        button {
            border: none;
        }
        a#forward-home-button {
            text-decoration: none;
            background: green;
            color: white;
            border-radius: 20px;
            padding: 12px;
        }
   </style>
</head>
<body>
    <div class="container">
        <div class="container-box">
            <img src="assets/images/placed.jpg">
            <div class="text-icon">
            <img src="assets/images/check.gif">
            <h3>Order Placed Successfully!</h3>
            </div>
            <p>Congratulations ! Your Order Has been Placed.</p>
            <div class="button">
              <button><a href="dashboard.php" class="back-button" id="back-home-button">Continue Shopping</a></button>
              <button><a href="#" class="forward-button" id="forward-home-button">Track Order</a></button>


            </div>
        </div>
    </div>
</body>
</html>