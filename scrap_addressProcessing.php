<?php
require_once "1)config.php";

// Get form data
$fname = $_POST['firstName'];
$lname = $_POST['lastName'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$address = $_POST['address'];
$payment = $_POST['pay'];
$appointment = $_POST['appointment'] ?? NULL;

// Get item info from hidden fields
$itemId = intval($_POST['itemId']);
$quantity = floatval($_POST['quantity']);
$unitPrice = floatval($_POST['unitPrice']);
$totalCost = floatval($_POST['totalCost']);

// Fetch item name and unit from scrap table
$itemQuery = "SELECT sname, category FROM scrap WHERE id='$itemId'";
$itemResult = mysqli_query($connection, $itemQuery);
$itemRow = mysqli_fetch_assoc($itemResult);

$itemName = $itemRow['sname'] ?? 'Unknown Item';
$unit = ($itemRow['category'] == 'glass') ? 'pc' : 'kg';

// Prepare items array
$itemsArray = [
    [
        'id' => $itemId,
        'name' => $itemName,
        'quantity' => $quantity,
        'unitPrice' => $unitPrice,
        'unit' => $unit
    ]
];

// Convert items to JSON
$itemsJson = json_encode($itemsArray);

// Insert into database
$insertQuery = "INSERT INTO cart 
(firstname, lastname, phone, email, address, appointment, payment, items, total_cost, created_at)
VALUES (
'$fname', '$lname', '$phone', '$email', '$address', 
".($appointment ? "'$appointment'" : "NULL").", 
'$payment', '$itemsJson', '$totalCost', NOW()
)";

if(mysqli_query($connection, $insertQuery)){
    echo '<script>
        alert("Your Order Has Been Successfully Placed!");
        window.location.replace("scrap_display.php");
    </script>';
}else{
    die("Error inserting order: " . mysqli_error($connection));
}
?>
