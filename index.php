<?php
// index.php
session_start();                 // start session so $_SESSION is available
// optional: you may have stored user id or username at login
$is_logged = isset($_SESSION['user_id']); // true/false

// If you prefer username:
// $username = $_SESSION['username'] ?? null;
?>
<!doctype html>
<html>
  <head>
    <meta charset="utf-8" />
    <title>Waste Management System</title> 
    <link rel="stylesheet" href="index.css" />
    <link rel="stylesheet" href="headerfooter.css" />
  </head>
  <body>
    <?php include_once "header.php"; ?>

    <div class="iconbox-top">
  <a href="garbagevan.php?van=1">
    <div class="icon-logo" id="logo1"></div>
    <div class="icon-title"><p>Track Your Garbage Van</p></div>
  </a>
</div>
        <div class="iconbox-top">
          <a href="dustbin.php">
            <div class="icon-logo" id="logo2"></div>
            <div class="icon-title"><p>LookOut For Dustbins</p></div>
          </a>
        </div>
      </section>

      <section class="bottom">
        <div class="iconbox-bottom">
          <!-- call checklogin() for pages that require login -->
          <a href="Complain.php" onclick="return checklogin(event)">
            <div class="icon-logo" id="logo3"></div>
            <div class="icon-title"><p>Report A Complain</p></div>
          </a>
        </div>

        <div class="iconbox-bottom">
          <a href="scrap_display.php" onclick="return checklogin(event)">
            <div class="icon-logo" id="logo4"></div>
            <div class="icon-title"><p>Wanna Sell Your Junk</p></div>
          </a>
        </div>
      </section>
    </div>

    <?php include_once "footer.php"; ?>

    <script>
      // render the PHP session boolean into JS safely
      const IS_LOGGED_IN = <?php echo $is_logged ? 'true' : 'false'; ?>;

      // checklogin: prevents navigation if user is not logged in
      // and redirects to login page (with optional redirect back)
      function checklogin(event) {
        if (!IS_LOGGED_IN) {
          event.preventDefault(); // stop the link from navigating
          // show friendly message then go to login page (with redirect back)
          alert('You are not logged in! Please log in to access this feature.');
          // optional: send user back to this page after login
          const returnTo = encodeURIComponent(window.location.pathname);
          window.location.href = 'login.html?redirect=' + returnTo;
          return false;
        }
        // allow the link when logged in
        return true;
      }
    </script>
  </body>
</html>
