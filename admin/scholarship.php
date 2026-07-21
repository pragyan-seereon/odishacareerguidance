<?php
require_once("check-validate.php");
include "dbconn.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>

<html>

    <head>

        <!-- 

         * @Package: Ultra Admin - Responsive Theme

         * @Subpackage: Bootstrap

         * @Version: B4-1.3

         * This file is part of Ultra Admin Theme.

        -->

        <meta http-equiv="content-type" content="text/html;charset=UTF-8" />

        <meta charset="utf-8" />

        <title>Ama Career Admin</title>

        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

        <meta content="" name="description" />

        <meta content="" name="author" />



        <link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon" />    <!-- Favicon -->

        <link rel="apple-touch-icon-precomposed" href="assets/images/apple-touch-icon-57-precomposed.png">	<!-- For iPhone -->

        <link rel="apple-touch-icon-precomposed" sizes="114x114" href="assets/images/apple-touch-icon-114-precomposed.png">    <!-- For iPhone 4 Retina display -->

        <link rel="apple-touch-icon-precomposed" sizes="72x72" href="assets/images/apple-touch-icon-72-precomposed.png">    <!-- For iPad -->

        <link rel="apple-touch-icon-precomposed" sizes="144x144" href="assets/images/apple-touch-icon-144-precomposed.png">    <!-- For iPad Retina display -->

        <!-- CORE CSS FRAMEWORK - START -->

        <link href="assets/plugins/pace/pace-theme-flash.css" rel="stylesheet" type="text/css" media="screen"/>

        <link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>

        <link href="assets/fonts/font-awesome/css/font-awesome.css" rel="stylesheet" type="text/css"/>

        <link href="assets/css/animate.min.css" rel="stylesheet" type="text/css"/>

        <link href="assets/plugins/perfect-scrollbar/perfect-scrollbar.css" rel="stylesheet" type="text/css"/>

        <!-- CORE CSS FRAMEWORK - END -->



        <!-- OTHER SCRIPTS INCLUDED ON THIS PAGE - START --> 

        <link href="assets/plugins/datatables/css/datatables.min.css" rel="stylesheet" type="text/css" media="screen"/>        <!-- OTHER SCRIPTS INCLUDED ON THIS PAGE - END --> 

        <!-- CORE CSS TEMPLATE - START -->

        <link href="assets/css/style.css" rel="stylesheet" type="text/css"/>

        <link href="assets/css/responsive.css" rel="stylesheet" type="text/css"/>

        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

        <!-- CORE CSS TEMPLATE - END -->

        <style>

            /* Fix table overflow */

            .table-container {

                width: 100%;

                overflow-x: auto;

            }

            

            /* Prevent text breaking layout */

            table.dataTable td {

                white-space: nowrap;

                max-width: 250px;

                overflow: hidden;

                text-overflow: ellipsis;

            }

            

            /* Optional: wrap long text on hover */

            table.dataTable td:hover {

                white-space: normal;

            }

            

            /* Better spacing */

            .dataTables_wrapper .dataTables_length,

            .dataTables_wrapper .dataTables_filter {

                margin-bottom: 10px;

            }

        </style>



    </head>

    <!-- END HEAD -->

    <!-- BEGIN BODY -->

    <body>

        <!-- START TOPBAR -->

        <div class='page-topbar '>

            <div class='logo-area'></div>

        </div>

        <!-- END TOPBAR -->

        

        <!-- START CONTAINER -->

        <div class="page-container row-fluid">



            <!-- SIDEBAR - START -->

            <div class="page-sidebar ">

                <!-- MAIN MENU - START -->

                <div class="page-sidebar-wrapper" id="main-menu-wrapper"> 

                    <?php include "admcommon/side-menu.php"; ?>

                </div>

                <!-- MAIN MENU - END -->

                <div class="project-info">

                    <div class="block1">

                        <div class="data">

                            <span class='title'>New&nbsp;Orders</span>

                            <span class='total'>2,345</span>

                        </div>

                        <div class="graph">

                            <span class="sidebar_orders">...</span>

                        </div>

                    </div>



                    <div class="block2">

                        <div class="data">

                            <span class='title'>Visitors</span>

                            <span class='total'>345</span>

                        </div>

                        <div class="graph">

                            <span class="sidebar_visitors">...</span>

                        </div>

                    </div>

                </div>

            </div>

            <!--  SIDEBAR - END -->

            

            <!-- START CONTENT -->

            <section id="main-content">

                <section class="wrapper main-wrapper" style=''>

                    <div class='col-xl-12 col-lg-12 col-md-12 col-12'>

                        <div class="page-title">



                            <div class="float-left">

                                <h1 class="title">Scholarships</h1>                            

                            </div>



                            <div class="float-right d-none">

                                <ol class="breadcrumb">

                                    <li>

                                        <a href="index.html"><i class="fa fa-home"></i>Home</a>

                                    </li>

                                    <li>

                                        <a href="tables-basic.html">Tables</a>

                                    </li>

                                    <li class="active">

                                        <strong>Data Tables</strong>

                                    </li>

                                </ol>

                            </div>



                        </div>

                    </div>

                    <div class="clearfix"></div>

                    <div class="col-xl-12">

                        <section class="box ">

                            <header class="panel_header">

                                <h2 class="title float-left">List Of Scholarships</h2>

                                <div class="actions panel_actions float-right">

                                   <a href="add_schol.php" style="background-color:#0f3970;color:#fff;padding: 10px; border-radius: 10px;">Add New</a>

                                </div>

                            </header>

                            <div class="content-body">    

                                <div class="row">

                                    <div class="col-lg-12 col-md-12 col-12 padding-0">

                                       <div class="table-container">

                                        <table id="example-11" class="table table-striped dt-responsive display" cellspacing="0" width="100%">

                                            <thead>

                                                <tr>

												

                                                    <th>SL.No</th>

													<th>Name</th>

													<th>Type</th>

													<th>Class</th>

													<th>Description</th>

													<th>Eligibility Criteria</th>

													<th>Stipend</th>

													<th>Link</th>

                                                    <th>Action</th>

                                                </tr>

                                            </thead>

                                           

                                            <tbody>

											<?php

$status = 1;

$stmt = $conn->prepare("SELECT * FROM scholarship WHERE status=? ORDER BY id DESC");
$stmt->bind_param("i", $status);
$stmt->execute();

$stm_sql = $stmt->get_result();
											$i=1;

											while($res_stm = mysqli_fetch_array($stm_sql)){



												$cid = $res_stm['id'];

												$type = $res_stm['type'];

												$class = $res_stm['class'];

												

												$description = $res_stm['description'];

												

											?>

                                                <tr>

												<td><?=$i;?></td>

                                                    <td><?=htmlspecialchars($res_stm['name'], ENT_QUOTES, 'UTF-8');?></td>

													<?php

													if($type==1){

													?>

													 <td>Central</td>

													 <?php

													}elseif($type==2){

													 ?>

													 <td>State</td>

													 <?php

													}elseif($type==3){

													 ?>

													  <td>Private</td>

													 <?php

													}elseif($type==4){

													 ?>

													  <td>Psu</td>

													 <?php

													}

													 ?>

													  <?php

                                                      $class_list = [

                                                      1 => "1st - 5th",

                                                      2 => "6th - 8th",

                                                      3 => "9th - 10th",

                                                      4 => "11th - 12th",

                                                      5 => "Under Graduate",

                                                      6 => "Post Graduate"

                                                      ];

                                                      

                                                      $class_name = isset($class_list[$class]) ? $class_list[$class] : "";

                                                      ?>

                                                      <td><?=$class_name;?></td>

													  <td><?=htmlspecialchars_decode($description);?></td>

													

													

													    <td><?=htmlspecialchars_decode($res_stm['eligibility_criteria']);?></td>

														 <td><?=htmlspecialchars_decode($res_stm['stipend']);?></td>

														 <td><?=htmlspecialchars($res_stm['link']);?></td>

														 

                                                    <td><a href="edit_scholr.php?id=<?=$cid;?>">Edit</a> <a href="delete-row.php?id=<?=intval($cid);?>&table=scholarship&page=scholarship.php&csrf_token=<?=urlencode($_SESSION['csrf_token']);?>"
onclick="return confirm('Are you sure?');">
Delete
</a></td>

                                                    

                                                </tr>

												<?php

												$i++;

											}

											?>

                                               

                                            </tbody>

                                        </table>

                                       </div>

                                    </div>

                                </div>

                            </div>

                        </section>

                    </div>

                </section>

            </section>

            <!-- END CONTENT -->

            <div class="chatapi-windows"></div>    

        </div>

        <!-- END CONTAINER -->

        

        

        <!-- CORE JS FRAMEWORK - START --> 

        <script src="assets/js/jquery-3.4.1.min.js" type="text/javascript"></script> 

        <script src="assets/js/popper.min.js" type="text/javascript"></script> 

        <!-- <script src="assets/js/jquery.easing.min.js" type="text/javascript"></script>  -->

        <script src="assets/plugins/bootstrap/js/bootstrap.min.js" type="text/javascript"></script> 

        <script src="assets/plugins/pace/pace.min.js" type="text/javascript"></script>  



        <script src="assets/plugins/perfect-scrollbar/perfect-scrollbar.min.js" type="text/javascript"></script> 

        <script src="assets/plugins/viewport/viewportchecker.js" type="text/javascript"></script>  

        <!-- CORE JS FRAMEWORK - END --> 





        <!-- OTHER SCRIPTS INCLUDED ON THIS PAGE - START --> 

        <script src="assets/plugins/datatables/js/dataTables.min.js" type="text/javascript"></script>

		<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>

        <script type="text/javascript" language="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

        <script type="text/javascript" language="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>

        <script type="text/javascript" language="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>

        <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

        <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

        <!-- OTHER SCRIPTS INCLUDED ON THIS PAGE - END --> 





        <!-- CORE TEMPLATE JS - START --> 

        <script src="assets/js/scripts.js" type="text/javascript"></script> 

        <!-- END CORE TEMPLATE JS - END --> 



        <!-- Sidebar Graph - START --> 

        <script src="assets/plugins/sparkline-chart/jquery.sparkline.min.js" type="text/javascript"></script>

        <script src="assets/js/chart-sparkline.js" type="text/javascript"></script>

        <!-- Sidebar Graph - END --> 

        

         <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

         <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

         

         <script>

            $(document).ready(function () {

                $('#example-11').DataTable({

                    "pageLength": 10,         // default rows

                    "lengthMenu": [5, 10, 25, 50, 100],

                    "scrollX": true,          // horizontal scroll

                    "autoWidth": false,

                    "ordering": true,

                    "responsive": false

                });

            });

         </script>

    </body>

</html>







