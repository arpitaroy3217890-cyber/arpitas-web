<!doctype html>
<html>
<body>

<?php

// Check form data
if (isset($_GET['customerName'], $_GET['address'], $_GET['fruit'], $_GET['quantity'], $_GET['couponCode']))
{
    // Get form values
    $custName   = $_GET['customerName'];
    $custAddr   = $_GET['address'];
    $fruit      = $_GET['fruit'];
    $quantity   = $_GET['quantity'];
    $couponCode = $_GET['couponCode'];

    // Price per box (simple version for Lab 7)
    if ($fruit == "Apple") {
        $pricePerBox = 18;
    } elseif ($fruit == "Lemon") {
        $pricePerBox = 20;
    } else {
        $pricePerBox = 15; // Orange
    }

    // Calculate total
    $totalPrice = $quantity * $pricePerBox;

    // Apply coupon (if any)
    if ($couponCode === "10%2018") {
        $totalPrice = $totalPrice * 0.9;
    }

    // Current timestamp
    $timeStamp = time();

    // 🔹 TASK 10: WRITE TO CSV (APPEND MODE)
    $file = fopen("OrdersPlaced.csv", "a");
    fwrite($file, "\r\n");
    fwrite($file, $custName);
    fwrite($file, ",");
    fwrite($file, $custAddr);
    fwrite($file, ",");
    fwrite($file, $timeStamp);
    fwrite($file, ",");
    fwrite($file, $fruit);
    fwrite($file, ",");
    fwrite($file, $pricePerBox);
    fwrite($file, ",");
    fwrite($file, $quantity);
    fwrite($file, ",");
    fwrite($file, $couponCode);
    fwrite($file, ",");
    fwrite($file, $totalPrice);

    fclose($file);

    // Display confirmation
    echo "<div style='border:1px solid black; padding:10px; width:300px;'>";
    echo "Customer Name: $custName <br/>";
    echo "Address: $custAddr <br/>";
    echo "Product Ordered: $fruit <br/>";
    echo "Price per box: $$pricePerBox <br/>";
    echo "Quantity: $quantity <br/>";
    echo "Total Price: $$totalPrice <br/>";
    echo "</div><br/>";

    echo "<img src='fruitpics/$fruit.jpg' width='200'><br/><br/>";
    echo "<a href='page1.html'>Back to homepage</a>";
}
else
{
    echo "You did not provide any data";
}

?>

</body>
</html>
