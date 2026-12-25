<style>

.app-header__logo {
     font-family: fangsong;
     font-size:20px;
}
</style>

<!-- Navbar-->
    <header class="app-header"><a class="app-header__logo" href="dashboard">PAN SERVICE</a>
      <!-- Sidebar toggle button--><a class="app-sidebar__toggle" href="#" data-toggle="sidebar" aria-label="Hide Sidebar"></a>
      <!-- Navbar Right Menu-->
      <ul class="app-nav">
          <li class="app-search">
        <button type="button" class="btn btn-dark text-white"><?php
                if($userdata['usertype'] == "mainadmin"){ echo "Admin Balance"; }else{ echo "Balance";}?> : 
			 <?php echo walletbalancecount(); ?>
			  </button> 
        </li>
               <?php
                if($userdata['usertype'] == "mainadmin"){ ?> 
        <li class="app-search">
        <button type="button" class="btn btn-dark text-white">User Total Balance: 
			 <?php echo calculateNonAdminBalance(); ?>
			  </button> 
        </li>
             <?php
               } ?>    
        <!--Notification Menu-->
        <?php
// User ID from session or predefined variable
$userid = $userdata['id'];

// Query to fetch complaints with replies
$sql = "SELECT `id`, `subject`, `details`, `status`, `reply`, `date_time` 
        FROM `complaints` 
        WHERE `userid` = :userid AND `status` != 'In-Progress' AND `reply` IS NOT NULL ORDER BY `id` DESC LIMIT 7";
$stmt = $conn->prepare($sql);
$stmt->bindValue(':userid', $userid, PDO::PARAM_INT);
$stmt->execute();

// Fetch results
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

        <li class="dropdown">
    <a class="app-nav__item" href="#" data-toggle="dropdown" aria-label="Show notifications">
        <i class="fa fa-bell-o fa-lg"></i>
    </a>
    <ul class="app-notification dropdown-menu dropdown-menu-right">
        <li class="app-notification__title">
            <?php echo "You have " . count($notifications) . " new replies."; ?>
        </li>
        <div class="app-notification__content">
            <?php foreach ($notifications as $notification): 
                // Calculate time difference in minutes
                $now = new DateTime();
                $complaintTime = new DateTime($notification['date_time']);
                $interval = $now->diff($complaintTime);
                $minutesAgo = $interval->days * 24 * 60 + $interval->h * 60 + $interval->i;
            ?>
            <li>
                <a class="app-notification__item" href="list_of_complaint">
                    <span class="app-notification__icon">
                        <span class="fa-stack fa-lg">
                            <i class="fa fa-circle fa-stack-2x text-primary"></i>
                            <i class="fa fa-envelope fa-stack-1x fa-inverse"></i>
                        </span>
                    </span>
                    <div>
                        <p class="app-notification__message">
                            <?php echo htmlspecialchars($notification['subject']); ?>
                        </p>
                        <p class="app-notification__meta">
                            <?php echo $minutesAgo . " minutes ago"; ?>
                        </p>
                    </div>
                </a>
            </li>
            <?php endforeach; ?>
        </div>
        <li class="app-notification__footer">
            <a href="list_of_complaint">See all notifications.</a>
        </li>
    </ul>
</li>

        
        <!-- User Menu-->
        <li class="dropdown"><a class="app-nav__item <?php echo ($current_page == 'edit_profile.php') ? 'active' : ''; ?>" href="#" data-toggle="dropdown" aria-label="Open Profile Menu"><i class="fa fa-user fa-lg"></i></a>
          <ul class="dropdown-menu settings-menu dropdown-menu-right">
            <li><a class="dropdown-item" target="_blank" href="certificate"><i class="fa fa-cog fa-lg"></i> Certificate</a></li>
            <li><a class="dropdown-item" href="edit_profile"><i class="fa fa-user fa-lg"></i> Profile</a></li>
            <li><a class="dropdown-item" href="password_change"><i class="fa fa-key fa-lg"></i> Password Change</a></li>
            <li><a class="dropdown-item" href="google_authenticator"><i class="fa fa-mobile fa-lg"></i> Google 2FA</a></li>
            <li><a class="dropdown-item" href="login_notification"><i class="fa fa-bell fa-lg"></i> Login Notification</a></li>
            <li><a class="dropdown-item" href="logout.php"><i class="fa fa-sign-out fa-lg"></i> Logout</a></li>
          </ul>
        </li>
      </ul>
    </header>