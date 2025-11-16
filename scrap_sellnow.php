<?php 
require_once "1)config.php"; 

$id = $_GET['id'];
$query = "SELECT * FROM scrap WHERE id= '$id'";
$data = mysqli_query($connection, $query);
$row = mysqli_fetch_array($data);

$category = $row['category'];
$cookie = $_COOKIE['quantity'];
?>

<style>
/* Your CSS as before */
body { margin-left: 10%; margin-right: 10%; background-color: lightgreen; }
#productbox{ width:100%; height:450px; outline:1px solid black; padding:10px; margin-top:10%; float:left; background-color: cornsilk; }
.details{ float:left; font-size:32px; margin:10px; margin-top:30px; margin-left:20%; }
.pickup{ height:100px; width:200px; outline:1px solid black; margin-top:150px; font-size:20px; padding:5px; text-align:center; background-color:green; }
.sell{ margin-top:30px; float:right; font-size:20px; }
button{ height:40px; width:200px; float:right; margin-top:10px; background-color:green; }
.button{ font-size:16px; }
</style>

<div id="productbox">
    <p style="font-size:24px;"> Sell Now </p>

    <div class="image" style="float:left;">
        <img src="scrap/<?php echo $row['simage']; ?>" height='100px' width='100px' style="object-fit:contain;">
    </div>

    <div class="details">  
        <?php echo $row["sname"]; ?> 
    </div>
    <div class="details">
        Qty: <?php 
        echo $cookie;
        echo ($category == "glass") ? "/pc" : "/kg";
        ?>
    </div>
    <div class="details">
        Rs: <?php echo $row['sprice']; ?>
    </div>

    <div class="pickup">
        <p>Standard PickUp</p>
        <p>Free</p>   
    </div>

    <div class="sell">
        SubTotal: Rs. <?php echo ($cookie * $row['sprice']); ?>
        <br>
        <!-- Pass values via GET -->
        <a class="button" href="scrap_address.php?id=<?php echo $id; ?>&qty=<?php echo $cookie; ?>&price=<?php echo $row['sprice']; ?>">Confirm Sell</a>
    </div>
</div>
