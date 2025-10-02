<?php 
// Initialize session and user authentication
session_start();
require_once("./scripts/functions.inc");

// Initialize user object
$user = new User;
$user_id = isset($_SESSION['id']) ? $_SESSION['id'] : null;
?>

                <!-- Page Heading -->
                <div class="row">
                    <div class="col-lg-12">
                        <h1 class="page-header">
                            Trucks to Load
                        </h1>
                        <ol class="breadcrumb">
                            <li>
                                <i class="fa fa-dashboard"></i>  <a href="dashboard.php">Dashboard</a>
                            </li>
                            <li class="active">
                                <i class="fa fa-truck"></i> Find a Truck
                        </ol>
                    </div>
                </div>
                <!-- /.row -->
                <div class="row">
                  
                   <div class="col-lg-9">
                      
                             <?php
                                                          

                                $advert = new Truck;
                                $adverts = $advert->fetch_all();        
                                              ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover table-striped">
                                            <thead>
                                                <tr>
                                                    <th>&nbsp;</th>
                                                    <th>Truck</th>
                                                    <th>Trailer</th>
                                                    <!--th>Description</th-->
                                                    <th>Location</th>
                                                    <th>Date posted</th>
                                                </tr>
                                            </thead>
                                        
                                            <tbody>
                                       <?php foreach($adverts as $advert){ ?> 
                                                <tr>
                                                    <td><img src="images/trucks/<?php echo htmlspecialchars($advert['image']); ?>" width="40px" height="auto" alt="Truck image" loading="lazy"></td>
                                                    <td><a href="./truckdetails.php?idtruck=<?php echo htmlspecialchars($advert['idtruck']) ?>"><?php echo htmlspecialchars($advert['title']) ?></a></td>
                                                    <td><?php echo htmlspecialchars($advert['trailer']); ?></td>
                                                    <td><?php echo htmlspecialchars($advert['location']); ?></td>
                                                    <td><?php echo htmlspecialchars($advert['date']); ?></td>
                                                    <td><a href="./truckdetails.php?idtruck=<?php echo htmlspecialchars($advert['idtruck']) ?>" class="btn btn-sm btn-primary">View details</a></td>
                                                 </tr>
                                     <?php } ?>   
                                            </tbody>
                                        </table>
                                    </div>
                                   
                    </div>
                  
                </div>
                <!-- /.row -->

                <div class="row">
                    <div class="col-lg-6">
                           </div>
                </div>
             <!-- /.row -->

   <?php include_once("lib/truck_footer.php"); ?>