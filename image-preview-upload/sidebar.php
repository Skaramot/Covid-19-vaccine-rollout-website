<!DOCTYPE html>
<html>
	<head>
	<meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User|Dashboard</title>
    <link rel="stylesheet" href="adminlogin/css/tstyle.css" />
    <link rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
		<meta charset="UTF-8">
	</head>
	<body>
		<!--HEADER-->
		<header class="header"> 
        <div class="header_container">
            <img src="css/images/science.png" alt="" class="header_img">
            <a href="#" class="header_logo">user</a>

            <div class="header_search">
                <input type="search" placeholder="search" class="header_input">
                  <button type="submit" class="btn"><i class='bx bx-search-alt'></button>
            </div>
        </div>
    </header>

    <!--NAV-->
    <div class="nav" id=navbar>
        <nav class="nav_container">
           <div>
               <a href="#" class="nav_link nav_logo">
                   <i class='bx bxs-virus-block'></i>
                   <span>VACCINE ROLLOUT</span>
                </a>

                <div class="nav_list">
                    <div class="nav_items">
                        <h3 class="nav_subtitle">USER</h3>

                        <a href="userdash.php" class="nav_link">
                            <i class='bx bx-home nav_icon' ></i>
                            <span class="nav_name">Home</span>
                        </a>
                        <div class="nav_dropdown">
                            <a href="#" class="nav_link">
                                <i class='bx bx-user nav_icon' ></i>
                                <span class="nav_name">Profile</span>
                                <i class='bx bx-chevron-down nav_icon nav_dropdown-icon'></i>
                            </a>
                            <div class="nav_dropdown-collapse">
                                <div class="nav_dropdown-content">
                                    <a href="image-preview-upload/profiles.php" class="nav_dropdown-item">Photo</a>
                                    <a href="details.php" class="nav_dropdown-item">Details</a>
                                    <a href="password.php" class="nav_dropdown-item">Change Password</a>
                                    <a href="form.php" class="nav_dropdown-item">upload profile</a> 
                                    <a href="#" class="nav_dropdown-item">Mail</a>
                                </div>
                            </div>

                        </div>
                        <a href="comments.php" class="nav_link">
                            <i class='bx bx-comment-add nav_icon' ></i>
                            <span class="nav_name">Comments</span>
                        </a>
                    </div>
                    <div class="nav_items">
                        <h3 class="nav_subtitle">Menu</h3>
                        <a href="../quiz.php" class="nav_link">
                            <i class='bx bx-comment-add nav_icon' ></i>
                            <span class="nav_name">Quiz</span>
                        </a>

                        <a href="statistics.php" class="nav_link">
                            <i class='bx bx-line-chart nav_icon'></i>
                            <span class="nav_name">Statistics</span>
                        </a>
                        <a href="family_reg.php" class="nav_link">
                            <i class='bx bx-user-plus nav_icon'></i>
                            <span class="nav_name">Add family member</span>
                        </a>

                        
                    </div>
                </div>
           </div>
           <a href="log_out.php" class="nav_link  nav_logout">
                            <i class='bx bx-log-out '></i>
                            <span class="nav_name">Logout</span>
            </a>
        </nav>
    </div>