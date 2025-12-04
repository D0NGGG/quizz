<?php

$username = "Catacutan, Carlo J.";
$greetings = "Mabuhay! $username to Online putukan";
$offer = ["10% discount", 2, 80, 90];
$usual_price = $offer[1] * $offer[2];
$usual_price = $offer[1]  * $offer[3];

?>
<!DOCTYPE html> 
<html lang= "en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Fireworks Store - Checkout</title>
</head>
    <body>
        <?php include 'includes/header.php'; ?>


        <h1>PUTUKAN NA</h1>
        <h2><?$greetings ?></h2>
        <p>Buy atleast 2 Ballons to get a 10% discount</p>
        <p>(Usual price: <?= $usual_price?>)</p>
    </body>

<footer>
    <?php include 'includes/footer.php'; ?>
</footer>    
</htmt>