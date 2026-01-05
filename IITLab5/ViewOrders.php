<html>
    <head>
        <title>Previous Orders</title>
        <link rel="stylesheet" href="Lab7Style.css" type="text/css"/>

    </head>
    <body>
        <?php
        $file = fopen("OrdersPlaced.csv", "r");
     $grandTotal = 0;   
while(($line = fgets($file)) !== false)
{
    $line = trim($line);
    $data = explode(",", $line);
    echo "<div class='orderbox'>";

$customerName = $data[0];
$customerAddress = $data[1];
$timeStamp = date("Y/m/d h:i A", $data[2]);
$fruitType = $data[3];
$fruitPrice = $data[4];
$quantity = $data[5];
$couponCode = $data[6];
$totalPrice = $data[7];
$grandTotal += $totalPrice;
 $totalPriceRounded = round($totalPrice, 2);
    $formattedTotalPrice = number_format($totalPriceRounded, 2);

echo "<img src='fruitpics/$fruitType.jpg' />";
echo "Customer Name: $customerName <br/>";
echo "Address: $customerAddress <br/>";
echo "Time: $timeStamp <br/>";
echo "Fruit: $fruitType <br/>";
echo "Price: $fruitPrice <br/>";
echo "Quantity: $quantity <br/>";
echo "Coupon Code: $couponCode <br/>";
echo "Total Price: $$formattedTotalPrice <br/>";

echo "</div>";

}
$grandTotalRounded = round($grandTotal, 2);
$formattedGrandTotal = number_format($grandTotalRounded, 2);
echo "<h3>Grand Total: $$formattedGrandTotal</h3>";
        
        ?>
    </body>
</html>