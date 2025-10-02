<?php 
// Initialize session and user authentication
session_start();
require_once("scripts/functions.inc");

// Initialize user object
$user = new User;
$user_id = isset($_SESSION['id']) ? $_SESSION['id'] : null;
?>
                <!-- Page Heading -->
                <div class="row">
                    <div class="col-lg-12">
                        <h1 class="page-header">
                          Login
                           
                        </h1>
                        <ol class="breadcrumb">
                            <li>
                                <i class="fa fa-dashboard"></i>  <a href="dashboard.php">Dashboard</a>
                            </li>
                            <li class="active">
                                <i class="fa fa-lock"></i>Login
                            </li>
                        </ol>
                    </div>
                </div>

                <div class="row">    
                    <div class="col-lg-6">
                                    <!--login-->
                           <?php

                           if($user && $user_id){
                                echo "You are already logged in as <b>" . htmlspecialchars($user->name) . "</b>";

                           }else{
                                                 
                            $form = '<form class="form  center-block" action="./login.php" method="post">
                                    <div class="form-group">
                                      <input type="text" class="form-control input-lg" placeholder="Email" name="email">
                                    </div>
                                    <div class="form-group">
                                      <input type="password" class="form-control input-lg" placeholder="Password" name="password">
                                    </div>
                                    <div class="form-group">
                                      <input type="submit"  name="loginbtn" class="btn btn-primary btn-lg btn-block">
                                      <span class="pull-right"><a href="register.php">Register</a></span><span><a href="forgot.php">Forgot password</a></span>
                                    </div>
                                  </form>';

                                  if($_POST['loginbtn']){
                                      $user = $_POST['email'];
                                      $password = $_POST['password'];


                                        if($user){
                                            if ($password) {
                                                // Use secure authentication through User class
                                                $userObj = new User();
                                                if($userObj->authenticate($_POST['email'], $password)){
                                                    echo "You have been logged in as <b>" . htmlspecialchars($userObj->name) . "</b>. <a href='dashboard.php'>Click here</a> to go to the Dashboard.";
                                                } else {
                                                    echo "Invalid email or password. $form";
                                                }
                                            }else{

                                              echo  "You must enter your password. $form";
                                            }

                                        }else{

                                          echo "Please enter your email. $form";
                                        }
                                  }else{ 
                                    echo $form;
                                  }
                              }
                           ?>                       
                   
                                                  
                     
                    </div>
                </div>
                <!-- /.row -->

   <?php include_once("lib/truck_footer.php"); ?>