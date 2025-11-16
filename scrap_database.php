<?php
require_once "1)config.php";
?>

<style>
body {
    font-family: 'Arial', sans-serif;
    background-color: #f0f9f0; /* light green background */
    margin: 0;
    padding: 0;
}

h1 {
    color: #2e7d32; /* deep green for eco feel */
    text-shadow: 1px 1px 1px #a5d6a7;
}

table {
    border-collapse: collapse;
    width: 90%;
    margin: 20px auto;
    background-color: #ffffff;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    border-radius: 10px;
    overflow: hidden;
}

th, td {
    border: 1px solid #66bb6a;
    padding: 10px 15px;
    text-align: center;
    vertical-align: middle;
}

th {
    background-color: #81c784;
    color: #ffffff;
    font-weight: bold;
    text-transform: uppercase;
}

td {
    background-color: #e8f5e9;
}

tr:nth-child(even) td {
    background-color: #dcedc8; /* alternating row color */
}

tr:hover td {
    background-color: #c5e1a5; /* hover effect */
    transition: 0.3s;
}

.center {
    margin-left: auto;
    margin-right: auto;
}

@media screen and (max-width: 768px) {
    table, th, td {
        font-size: 14px;
        padding: 8px;
    }
}
</style>

<center><h1>All Scrap Orders</h1></center><br><br>

<table class="center">
<tr>
    <th>SN</th>
    <th>First Name</th>
    <th>Last Name</th>
    <th>Phone</th>
    <th>Email</th>
    <th>Address</th>
    <th>Appointment</th>
    <th>Payment</th>
    <th>Items</th>
    <th>Total Cost</th>
    <th>Created At</th>
</tr>

<?php
$query = "SELECT * FROM cart ORDER BY id DESC";
$result = mysqli_query($connection, $query);
$sn = 1;

while($row = mysqli_fetch_assoc($result)){
    $itemsJson = $row['items'];
    $items = json_decode($itemsJson, true); // decode JSON
    ?>

    <tr>
        <td><?php echo $sn++; ?></td>
        <td><?php echo htmlspecialchars($row['firstname']); ?></td>
        <td><?php echo htmlspecialchars($row['lastname']); ?></td>
        <td><?php echo htmlspecialchars($row['phone']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
        <td><?php echo htmlspecialchars($row['address']); ?></td>
        <td><?php echo htmlspecialchars($row['appointment']); ?></td>
        <td><?php echo htmlspecialchars($row['payment']); ?></td>
        <td>
            <?php
            if(!empty($items)){
                foreach($items as $item){
                    echo htmlspecialchars($item['name'])." - ".$item['quantity']." ".$item['unit']." @ Rs.".number_format($item['unitPrice'],2)."<br>";
                }
            }else{
                echo "No items";
            }
            ?>
        </td>
        <td>Rs. <?php echo number_format($row['total_cost'],2); ?></td>
        <td><?php echo $row['created_at']; ?></td>
    </tr>

<?php } ?>
</table>
