<?php

$username_visitor = "AromatherapyFan"; 


$pagbati = "Hello, " . $username_visitor . "!";


$oil_offer = [ 
"Lavender Essential Oil (10ml)",
2,
25.00,
20.50
];

$reg_price = $oil_offer[1] * $oil_offer[2];
$usual_price = $reg_price;


$offer_price = $oil_offer[1] * $oil_offer[3];


$saving = $usual_price - $offer_price;


$casual_price = $reg_price;


require('header.php');
?>

<h2><?= $pagbati ?></h2>

<div class="savings-tag">
SAVE <br> NOW <br> $<?= number_format($saving, 2) ?>
</div>

<h1>Wellness Bundle Deal!</h1>

<img src="oil.jpg" alt="Lavender Essential Oil Bottle" class="product-photo">

<p style="font-size: 1.1em; font-style: italic;">
Purchase
<strong><?= $oil_offer[1] ?></strong> bottles of our signature
<strong><?= $oil_offer[0] ?></strong> and receive an instant discount today!
</p>

<h3 style="color: #ff6347;">
Your Special Price: $<?= number_format($offer_price, 2) ?>
</h3>

<p>
<span style="text-decoration: line-through; color: #a9a9a9;">
Retail Value: $<?= number_format($casual_price, 2) ?>
</span>
</p>

<?php
include('footer.php');
?>
