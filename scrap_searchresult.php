<?php 
// Add these lines for security and page structure
require_once 'auth_check.php'; 
require_once "1)config.php";
include_once "header.php";
?>

<link rel="stylesheet" href="scrap_display.css" />
<link rel="stylesheet" href="headerfooter.css" />

<!-- This container will help style the page -->
<div class="search-page-container">

    <br>
    <!-- Your original form -->
    <form action="scrap_searchresult.php" method="POST" class="search-form">
      <input type="text" name="result" placeholder="Search anything">
      <button type="submit"> <img src="icons/search.png" id="image"> </button>
    </form>
    <br><br><br>
    
    <?php
    // Check if a search was actually performed
    if (isset($_POST["result"])) {
        $res = $_POST["result"];

        // --- FIX 1: Use prepared statements (more secure) and LIKE (better search) ---
        $query = "SELECT * FROM scrap WHERE sname LIKE ?";
        
        if ($stmt = mysqli_prepare($connection, $query)) {
            
            $likeTerm = "%" . $res . "%";
            mysqli_stmt_bind_param($stmt, "s", $likeTerm);
            mysqli_stmt_execute($stmt);
            
            $result = mysqli_stmt_get_result($stmt);
            $rows = mysqli_num_rows($result);

            ?>
            <span class="search-title"><?php echo $rows; ?> items found for "<?php echo htmlspecialchars($res); ?>"</span> 
            <br><br><br>

            <?php
            if ($rows > 0) {
                echo '<div class="row">'; // Start a row container
                while($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <a class="link" href="scrap_details.php?id=<?php echo $row['id']; ?>">
                      <div class="box">
                        <div class="image">
                          <!-- --- FIX 2: Correct image path --- -->
                          <span><img src="scrap/<?php echo htmlspecialchars($row["simage"]); ?>" height="240px" width="220px"></span> <br><br>
                        </div>
                        <div class="details">
                          <span class="title"> 
                            <?php echo htmlspecialchars($row["sname"]); ?> <br> 
                          </span>
                          <span class="price">
                            Rs. <?php 
                              echo htmlspecialchars($row["sprice"]); 
                              $category = $row["category"];
                              echo ($category === "glass") ? "/pc" : "/kg";
                            ?><br>
                          </span>
                        </div>
                        <br><br>
                      </div>
                    </a>
                    <?php 
                }
                echo '</div>'; // End the row container
            } else {
                // This is your original 'if ($rows == 0)' message, just styled better
                echo "<p class='search-subtitle'>No result for the search '" . htmlspecialchars($res) . "'</p>";
                echo "<p class='search-subtitle'>Please recheck your search term or Search another item.</p>";
            }
            
            mysqli_stmt_close($stmt);
        } else {
            echo "Error preparing the search.";
        }
    } else {
        // This happens if the page is loaded without a search
        echo "<h2 class='search-title'>Please enter a search term.</h2>";
    }
    ?>

    <br><br>
    <a href="scrap_display.php" class="back-link">← Back to All Scrap Items</a>

</div> <!-- End of search-page-container -->

<?php
include_once "footer.php";
?>

<!-- Added styles to make the page look good -->
<style>
    .search-page-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }
    .search-form {
        display: flex;
        justify-content: center;
        margin-bottom: 20px;
    }
    .search-form input[type="text"] {
        font-size: 16px;
        padding: 10px;
        width: 300px;
        border: 2px solid #ddd;
        border-radius: 5px 0 0 5px;
    }
    .search-form button {
        padding: 8px 12px;
        border: 2px solid #2E8B57;
        background-color: #2E8B57;
        color: white;
        cursor: pointer;
        border-radius: 0 5px 5px 0;
        margin-left: -2px; /* Fix border overlap */
    }
    .search-form button #image {
        height: 20px;
        width: 20px;
        filter: brightness(0) invert(1);
    }
    .search-title {
        font-size: 28px;
        font-weight: 600;
        color: #333;
        text-align: center;
        margin-bottom: 10px;
    }
    .search-subtitle {
        font-size: 18px;
        color: #555;
        text-align: center;
        margin-bottom: 30px;
    }
    .back-link {
        display: block;
        text-align: center;
        font-size: 16px;
        color: #2E8B57;
        font-weight: 600;
        text-decoration: none;
        margin-top: 30px;
    }
    .back-link:hover {
        text-decoration: underline;
    }
    /* Make the .row and .box styles from scrap_display.css apply */
    .row {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
    }
</style>