<header>

         <!-- header inner -->
         <div class="header">
            <div class="container">
               <div class="row">
                  <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col logo_section">
                     <div class="full">
                        <div class="center-desk">
                           <div class="logo">
                              <a href="index.php"><img src="images/logo.png" alt="#" /></a>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-9 col-lg-9 col-md-9 col-sm-9">
                     <nav class="navigation navbar navbar-expand-md navbar-dark ">
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExample04" aria-controls="navbarsExample04" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                        </button>
					
                        <div class="collapse navbar-collapse" id="navbarsExample04">
						 
                           <ul class="navbar-nav mr-auto">
                              <li class="nav-item active">
                                 <a class="nav-link" href="index.php">Home</a>
                              </li>
                              <!--<li class="nav-item">
                                 <a class="nav-link" href="about.php">About</a>
                              </li>-->
                              <li class="nav-item">
                                 <a class="nav-link" href="hotel.php">Hotel</a>
                              </li>
                              <li class="nav-item">
                                 <a class="nav-link" href="my_booking.php">Booking</a>
                              </li>
                              <!-- <li class="nav-item">
                                 <a class="nav-link" href="blog.php">Blog</a>
                              </li> -->
                              <li class="nav-item">
                                 <a class="nav-link" href="contact.php">Contact</a>
                              </li>
							  <li class="nav-item">
                                 <a class="nav-link" href="custome_profile.php">Profile</a>
                                 <!-- <a class="nav-link" href="profile.php">Profile</a> -->
                              </li>
							  <b class="btn btn-success">Welcome To Customer -  </b> <b class="btn btn-primary"><?php echo $fname; ?> <?php echo $lname; ?>  </b>
							   <li class="nav-item">
                                 <a class="btn btn-danger" href="logout.php">Logout </a>
                              </li>
                           </ul>
                        </div>
                     </nav>
                  </div>
               </div>
            </div>
         </div>
      </header>