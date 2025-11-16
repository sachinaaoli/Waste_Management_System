<?php
require_once "1)config.php";

// Get data from Sell Now page
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$qty = isset($_GET['qty']) ? intval($_GET['qty']) : 1;
$price = isset($_GET['price']) ? floatval($_GET['price']) : 0;

// Fetch scrap item details
$query = "SELECT * FROM scrap WHERE id='$id'";
$result = mysqli_query($connection, $query);
$item = mysqli_fetch_assoc($result);

// Calculate total cost
$totalCost = $qty * $price;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enter Your Details</title>
    <style>
        body { font-family: Arial, sans-serif; background-color:#e0ffe0; margin:0; padding:0; }
        .main { width:50%; margin:50px auto; padding:20px; background-color:cornsilk; border:1px solid #ccc; border-radius:10px; }
        label { font-weight:bold; }
        input[type="text"], input[type="date"] { width:95%; padding:8px; margin-bottom:15px; border-radius:5px; border:1px solid #aaa; }
        input[type="submit"] { padding:10px 20px; font-size:16px; background-color:green; color:white; border:none; cursor:pointer; border-radius:5px; }
        input[type="submit"]:hover { background-color:darkgreen; }
        input[type="radio"] { all:unset; display:inline; -webkit-appearance:radio; margin-left:40px; margin-top:10px; position:absolute; transform:scale(1.3); }
        .lb { all:unset; display:inline; position:absolute; margin-left:70px; margin-top:5px; }
        .total-cost { margin-top:20px; font-size:18px; font-weight:bold; color:green; padding:10px; background-color:#f0fff0; border-radius:5px; }
    </style>
</head>
<body>
<div class="main">
    <center><h2>Enter Your Details Here</h2></center>
    <form id="form" action="scrap_addressProcessing.php" method="POST">
        <label>First name</label><br>
        <input type="text" name="firstName" placeholder="Your First name" pattern="[a-zA-Z]+" title="Alphabets only" required /><br>

        <label>Last name</label><br>
        <input type="text" name="lastName" placeholder="Your Last name" pattern="[A-Za-z]+" title="Alphabets only" required /><br>

        <label>Phone</label><br>
        <input type="text" name="phone" placeholder="Phone number" pattern="[0-9]+" title="Numbers only" required /><br>

        <label>Email</label><br>
        <input type="text" name="email" placeholder="Email" pattern="^[a-zA-Z0-9_.+-]+@[a-zA-Z0-9-]+\.[a-zA-Z0-9-.]+$" required /><br>

        <label>PickUp Address</label><br>
        <input type="text" name="address" placeholder="Your locality" pattern="[A-Za-z0-9 ]+" required /><br>

        <label>Appointment Date (Saturday or Sunday)</label><br>
        <input type="date" name="appointment" id="appointment" required><br><br>

        <label>Payment Method</label><br><br>
        <input type="radio" name="pay" value="COD" checked>
        <label class="lb"> Cash On PickUp </label><br><br>

        <!-- Total Cost Display -->
        <div class="total-cost">
            Item: <?php echo htmlspecialchars($item['sname']); ?> <br>
            Quantity: <?php echo $qty; ?> <?php echo ($item['category']=='glass') ? '/pc' : '/kg'; ?> <br>
            Unit Price: Rs. <?php echo number_format($price, 2); ?> <br>
            Total Cost: Rs. <?php echo number_format($totalCost, 2); ?>
        </div>

        <!-- Hidden fields -->
        <input type="hidden" name="itemId" value="<?php echo $id; ?>">
        <input type="hidden" name="quantity" value="<?php echo $qty; ?>">
        <input type="hidden" name="unitPrice" value="<?php echo $price; ?>">
        <input type="hidden" name="totalCost" value="<?php echo $totalCost; ?>">

        <input type="submit" value="Send"/>
    </form>
</div>

<script>
const appointmentInput = document.getElementById('appointment');
appointmentInput.addEventListener('input', function() {
    const selectedDate = new Date(this.value);
    const day = selectedDate.getDay();
    if(day !== 0 && day !== 6){
        alert("Appointments can only be made on Saturday or Sunday.");
        this.value = '';
    }
});
</script>
</body>
</html>
