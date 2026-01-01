<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="description" content="Online Railway Reservation System">
    <meta name="keywords" content="HTML, CSS, JavaScript, PHP, MySQL">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OR2S | <?php echo isset($title) ? $title : 'Home'; ?></title>
    <!-- Adjust paths to match your public directory structure -->
    <link rel="icon" type="image/x-icon" href="/or2s/User/images/logo/favicon.png">
    <link rel="stylesheet" type="text/css" href="/or2s/User/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">
</head>
<body>

    <!-- Header Section -->
    <header class="header">
        <div class="header" id="myHeader">
            <span class="logo" style="margin-top: 20px;"><a href="/or2s/User/index.php">
                <img src="/or2s/User/images/logo/or2s_black.png" width="150px">
            </a></span>
            <div class="menu">
                <ul>
                    <li><a href="/or2s/User/index.php" class="<?php echo ($activePage == 'home') ? 'active' : ''; ?>"><i class="fa fa-home"></i> HOME</a></li>
                    <li><a href="/or2s/User/pages/about.php"><i class="fa fa-users"></i> ABOUT US</a></li>
                    <li><a href="/or2s/User/pages/schedule.php"><i class="fa fa-train"></i> TRAIN SCHEDULE</a></li>
                    <li><a href="/or2s/User/index.php"><i class="fa fa-table"></i> TRAIN LIST</a></li>
                    <li><a href="/or2s/User/pages/pnr.php"><i class="fa fa-address-card"></i> PNR STATUS</a></li>
                    <li><a href="/or2s/User/pages/contact.php"><i class="fa fa-phone"></i> CONTACT US</a></li>
                    
                    <li class="user">
                        <?php 
                        // Assuming session is user_data passed from controller
                        if(isset($_SESSION['id']) && isset($user)) {
                            echo '<li><a href="/or2s/User/booking/myticket.php" class=""><i class="fa fa-ticket"></i> MY TICKETS</a></li><li><i class="fa fa-user"></i><b> Welcome, </b>'.$user['f_name']. ' '.$user['l_name'].'</li>';
                        ?>
                    </li>
                    <div class="logoutbtn">
                        <li><a href="/or2s/User/auth/logout.php" class="logout"><i class="fa fa-sign-out"></i> LOGOUT</a></li>
                    </div>
                    <?php }else { ?>
                        <div class="button">
                            <li><a href="/or2s/User/auth/login.php" class="login"><i class="fa fa-sign-in"></i> LOGIN</a></li>
                            <li><a href="/or2s/User/auth/register.php" class="register"><i class="fa fa-user"></i> REGISTER</a></li>
                        </div>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </header>

    <!-- Main Content Injection -->
    <?php echo $content; ?>

    <!-- Footer Section -->
    <footer>
        <div id="last" style="background-color: darkgray">
            <div class="footer-bottom">
                 <a target="_blank" rel="noopener" href="/or2s/User/images/footerimage/fresher.jpg">
                    <img src="/or2s/User/images/footerimage/sponsor.png" width="300" height="50" alt="Sponsor">
                </a>
                <p>OR2S | &copy; 2023 | All Rights Reserved | Developed by Rakesh Mondal
                    <a target="_blank" rel="noopener" href="https://www.facebook.com"><img src="/or2s/User/images/footerimage/facebook.png" width="20" height="20"></a>
                    <a target="_blank" rel="noopener" href="https://instagram.com"><img src="/or2s/User/images/footerimage/insta.png" width="20" height="20"></a>
                </p>
            </div>
        </div>
    </footer>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script type="text/javascript">
        window.onscroll = function() {myFunction()};
        var header = document.getElementById("myHeader");
        var sticky = header.offsetTop;
        function myFunction() {
          if (window.pageYOffset > sticky) {
            header.classList.add("sticky");
          } else {
            header.classList.remove("sticky");
          }
        }
    </script>
</body>
</html>
