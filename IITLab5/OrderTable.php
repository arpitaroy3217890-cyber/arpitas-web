<html>
<head>
    <title>Orders Table</title>
    <link rel="stylesheet" href="Lab7Style.css" type="text/css"/>
</head>
<body>

<?php
$file = fopen("OrdersPlaced.csv", "r");
$grandTotal = 0;

// Start table
echo "<table>";
echo "<tr>
        <th>Customer Name</th>
        <th>Address</th>
        <th>Time</th>
        <th>Fruit</th>
        <th>Price per Box</th>
        <th>Quantity</th>
        <th>Coupon Code</th>
        <th>Total Price</th>
      </tr>";

while(($line = fgets($file)) !== false)
{
    $line = trim($line);
    $data = explode(",", $line);

    $customerName    = $data[0];
    $customerAddress = $data[1];
    $timeStamp       = date("Y/m/d h:i A", $data[2]);
    $fruitType       = $data[3];
    $fruitPrice      = $data[4];
    $quantity        = $data[5];
    $couponCode      = $data[6];
    $totalPrice      = $data[7];

    $grandTotal += $totalPrice;

    // Task 8 logic reused
    $totalPriceRounded   = round($totalPrice, 2);
    $formattedTotalPrice = number_format($totalPriceRounded, 2);

    echo "<tr>";
    echo "<td>$customerName</td>";
    echo "<td>$customerAddress</td>";
    echo "<td>$timeStamp</td>";
    echo "<td>$fruitType</td>";
    echo "<td>$$fruitPrice</td>";
    echo "<td>$quantity</td>";
    echo "<td>$couponCode</td>";
    echo "<td>$$formattedTotalPrice</td>";
    echo "</tr>";
}

echo "</table>";

// Grand total
$grandTotalRounded   = round($grandTotal, 2);
$formattedGrandTotal = number_format($grandTotalRounded, 2);

echo "<h3>Grand Total: $$formattedGrandTotal</h3>";

fclose($file);
?>

</body>
</html>
