<html>
<head>
    <title>Food Order Form</title>
</head>

<body>

<h2>Online Food Order</h2>

<form method="post">

Customer Name:
<input type="text" name="name">

<br><br>

Phone Number:
<input type="text" name="phone">

<br><br>

Select Food:

<input type="checkbox" name="food1" value="Pizza"> Pizza
<input type="checkbox" name="food2" value="Burger"> Burger
<input type="checkbox" name="food3" value="Pasta"> Pasta

<br><br>

Quantity:
<input type="number" name="quantity">

<br><br>

Delivery Address:
<textarea name="address"></textarea>

<br><br>

Payment Method:

<input type="radio" name="payment" value="Cash"> Cash on Delivery

<input type="radio" name="payment" value="UPI"> UPI

<br><br>

<input type="submit" name="submit" value="Order Now">

</form>


<?php

if(isset($_POST["submit"]))
{
    echo "<h3>Order Details</h3>";

    echo "Customer Name: ".$_POST["name"]."<br>";
    echo "Phone Number: ".$_POST["phone"]."<br>";

    echo "Food Ordered: ";

    if(isset($_POST["food1"]))
        echo $_POST["food1"]." ";

    if(isset($_POST["food2"]))
        echo $_POST["food2"]." ";

    if(isset($_POST["food3"]))
        echo $_POST["food3"];

    echo "<br>Quantity: ".$_POST["quantity"]."<br>";
    echo "Address: ".$_POST["address"]."<br>";
    echo "Payment: ".$_POST["payment"];
}

?>

</body>
</html>