<?php

/*include "dbconn.php";

if (!empty($_POST['action']) && $_POST['action'] == "add") {

	extract($_POST);

// 	if $id != empty then update if empty then isert 

	$strm_det = mysqli_fetch_assoc(mysqli_query($conn ,"select * from `district` where id='$strm' and status='1' "));

	$strmname = $strm_det['name'];

	



$insert = mysqli_query($conn , "INSERT INTO `block`(`name` ,`dist`, `distnm`)  VALUES ('$name' ,'$strm' ,'$strmname')");



if($insert){

        

        $msg = "block added";

        $alert = "success";

		

    }else{

        $msg = "Unable to add block";

        $alert = "danger";

    }



	

	header("Location:block.php");

} */

?>







<?php
require_once("check-validate.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "dbconn.php";

/* Security Headers */
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");

/* Generate CSRF Token */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] == "add") {

    /* CSRF Validation */
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die("Invalid CSRF Token");
    }

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $strm = filter_input(INPUT_POST, 'strm', FILTER_VALIDATE_INT);

    $name = trim($_POST['name']);

    if ($strm === false || empty($name)) {
        die("Invalid Input");
    }

    /* Get District Name */

    $stmt = $conn->prepare("SELECT name FROM district WHERE id=? AND status=1");
    $stmt->bind_param("i", $strm);
    $stmt->execute();

    $district = $stmt->get_result()->fetch_assoc();

    if (!$district) {
        die("Invalid District");
    }

    $strmname = $district['name'];

    if (!empty($id)) {

        $stmt = $conn->prepare("UPDATE block SET name=?, dist=?, distnm=? WHERE id=?");

        $stmt->bind_param(
            "sisi",
            $name,
            $strm,
            $strmname,
            $id
        );

        $operation = "updated";

    } else {

        $stmt = $conn->prepare("INSERT INTO block(name,dist,distnm) VALUES(?,?,?)");

        $stmt->bind_param(
            "sis",
            $name,
            $strm,
            $strmname
        );

        $operation = "added";
    }

    if ($stmt->execute()) {

        $_SESSION['success'] = "Block {$operation} successfully";

    } else {

        $_SESSION['error'] = "Unable to {$operation} block";

    }

    header("Location:block.php");

    exit;
}

?>



<!DOCTYPE html>

<html class=" ">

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

        <link href="assets/plugins/datatables/css/datatables.min.css" rel="stylesheet" type="text/css" media="screen"/>   

<link href="assets/plugins/icheck/skins/all.css" rel="stylesheet" type="text/css" media="screen"/>

		<!-- OTHER SCRIPTS INCLUDED ON THIS PAGE - END --> 





        <!-- CORE CSS TEMPLATE - START -->

        <link href="assets/css/style.css" rel="stylesheet" type="text/css"/>

        <link href="assets/css/responsive.css" rel="stylesheet" type="text/css"/>

        <!-- CORE CSS TEMPLATE - END -->



    </head>

    <!-- END HEAD -->



    <!-- BEGIN BODY -->

    <body class=" "><!-- START TOPBAR -->

        <div class='page-topbar '>

            <div class='logo-area'>



            </div>

            <div class='quick-area'>

                <div class='float-left'>

                    <ul class="info-menu left-links list-inline list-unstyled">

                        

                        

                        <li class="notify-toggle-wrapper list-inline-item">

                            

                            <ul class="dropdown-menu notifications animated fadeIn">

                                <li class="total dropdown-item">

                                    <span class="small">

                                        You have <strong>3</strong> new notifications.

                                        <a href="javascript:;" class="float-right">Mark all as Read</a>

                                    </span>

                                </li>

                                <li class="list dropdown-item">



                                    <ul class="dropdown-menu-list list-unstyled ps-scrollbar">

                                        <li class="unread available"> <!-- available: success, warning, info, error -->

                                            <a href="javascript:;">

                                                <div class="notice-icon">

                                                    <i class="fa fa-check"></i>

                                                </div>

                                                <div>

                                                    <span class="name">

                                                        <strong>Server needs to reboot</strong>

                                                        <span class="time small">15 mins ago</span>

                                                    </span>

                                                </div>

                                            </a>

                                        </li>

                                        <li class="unread away"> <!-- available: success, warning, info, error -->

                                            <a href="javascript:;">

                                                <div class="notice-icon">

                                                    <i class="fa fa-envelope"></i>

                                                </div>

                                                <div>

                                                    <span class="name">

                                                        <strong>45 new messages</strong>

                                                        <span class="time small">45 mins ago</span>

                                                    </span>

                                                </div>

                                            </a>

                                        </li>

                                        <li class=" busy"> <!-- available: success, warning, info, error -->

                                            <a href="javascript:;">

                                                <div class="notice-icon">

                                                    <i class="fa fa-times"></i>

                                                </div>

                                                <div>

                                                    <span class="name">

                                                        <strong>Server IP Blocked</strong>

                                                        <span class="time small">1 hour ago</span>

                                                    </span>

                                                </div>

                                            </a>

                                        </li>

                                        <li class=" offline"> <!-- available: success, warning, info, error -->

                                            <a href="javascript:;">

                                                <div class="notice-icon">

                                                    <i class="fa fa-user"></i>

                                                </div>

                                                <div>

                                                    <span class="name">

                                                        <strong>10 Orders Shipped</strong>

                                                        <span class="time small">5 hours ago</span>

                                                    </span>

                                                </div>

                                            </a>

                                        </li>

                                        <li class=" offline"> <!-- available: success, warning, info, error -->

                                            <a href="javascript:;">

                                                <div class="notice-icon">

                                                    <i class="fa fa-user"></i>

                                                </div>

                                                <div>

                                                    <span class="name">

                                                        <strong>New Comment on blog</strong>

                                                        <span class="time small">Yesterday</span>

                                                    </span>

                                                </div>

                                            </a>

                                        </li>

                                        <li class=" available"> <!-- available: success, warning, info, error -->

                                            <a href="javascript:;">

                                                <div class="notice-icon">

                                                    <i class="fa fa-check"></i>

                                                </div>

                                                <div>

                                                    <span class="name">

                                                        <strong>Great Speed Notify</strong>

                                                        <span class="time small">14th Mar</span>

                                                    </span>

                                                </div>

                                            </a>

                                        </li>

                                        <li class=" busy"> <!-- available: success, warning, info, error -->

                                            <a href="javascript:;">

                                                <div class="notice-icon">

                                                    <i class="fa fa-times"></i>

                                                </div>

                                                <div>

                                                    <span class="name">

                                                        <strong>Team Meeting at 6PM</strong>

                                                        <span class="time small">16th Mar</span>

                                                    </span>

                                                </div>

                                            </a>

                                        </li>



                                    </ul>



                                </li>



                                <li class="external dropdown-item">

                                    <a href="javascript:;">

                                        <span>Read All Notifications</span>

                                    </a>

                                </li>

                            </ul>

                        </li>

                      

                    </ul>

                </div>		

                	

            </div>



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





                </div>

            </div>

            <!--  SIDEBAR - END -->

            <!-- START CONTENT -->

            <section id="main-content" class=" ">

                <section class="wrapper main-wrapper" style=''>



                    <div class='col-xl-12 col-lg-12 col-md-12 col-12'>

                        <div class="page-title">



                            <div class="float-left">

                                <h1 class="title">Career</h1>                            </div>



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



<div class="col-xl-12 col-lg-12 col-12 col-md-12">

                        <section class="box ">

                            <header class="panel_header">

                                <h2 class="title float-left">Add block</h2>

                                <div class="actions panel_actions float-right">

                                    <i class="box_toggle fa fa-chevron-down"></i>

                                    <i class="box_setting fa fa-cog" data-toggle="modal" href="#section-settings"></i>

                                    <i class="box_close fa fa-times"></i>

                                </div>

                            </header>

                            <div class="content-body">

                                <div class="row">

                                    <div class="col-lg-8 col-md-9 col-10">

                                        <?php

                                            $id = filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);

$name = "";
$dist = "";

if($id){

    $stmt = $conn->prepare("SELECT * FROM block WHERE id=?");

    $stmt->bind_param("i",$id);

    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows){

        $row = $result->fetch_assoc();

        $name = $row['name'];

        $dist = $row['dist'];

    }

}
                                            ?>

									<form name="careerfrm" method="post" action="add_block.php" enctype="multipart/form-data">

									<input type="hidden" name="action" value="add">

									<input type="hidden" name="id" value="<?= $id ?>">
                                    <input type="hidden" name="csrf_token" value="<?=$_SESSION['csrf_token'];?>">

                                       



                                        <div class="form-group">

                                            <label class="form-label" for="field-2">District</label>

                                           

                                             <select class="custom-select" id="inputGroupSelect01" name="strm">

                                                <option selected>Choose...</option>

												<?php

$stmt = $conn->prepare("SELECT id,name FROM district WHERE status=1 ORDER BY name");

$stmt->execute();

$strm_sql = $stmt->get_result();
												while($resstrm = mysqli_fetch_array($strm_sql)){

												?>

                                                <option value="<?=$resstrm['id'];?>" <?= $dist == $resstrm['id'] ? 'selected':''  ?>><?=htmlspecialchars($resstrm['name']);?></option>

												<?php

												}

												?>

                                               

                                            </select>

                                        </div>

                                        

                                         <div class="form-group">

                                            <label class="form-label" for="field-1">Name</label>

                                            

                                            <div class="controls">

                                                <input type="text" class="form-control" id="field-1" name="name" value="<?= htmlspecialchars($name); ?>">

                                            </div>

                                        </div>

										<button type="submit" value="submit" class="btn btn-success btn-corner">Submit</button>

									</form>

                                    </div>

                                </div>





                            </div>

                        </section></div>

                  



                  

                </section>

            </section>

            <!-- END CONTENT -->

            <div class="page-chatapi hideit">



                <div class="search-bar">

                    <input type="text" placeholder="Search" class="form-control">

                </div>



                <div class="chat-wrapper">

                    <h4 class="group-head">Groups</h4>

                    <ul class="group-list list-unstyled">

                        <li class="group-row">

                            <div class="group-status available">

                                <i class="fa fa-circle"></i>

                            </div>

                            <div class="group-info">

                                <h4><a href="#">Work</a></h4>

                            </div>

                        </li>

                        <li class="group-row">

                            <div class="group-status away">

                                <i class="fa fa-circle"></i>

                            </div>

                            <div class="group-info">

                                <h4><a href="#">Friends</a></h4>

                            </div>

                        </li>



                    </ul>





                    <h4 class="group-head">Favourites</h4>

                    <ul class="contact-list">



                        <li class="user-row" id='chat_user_1' data-user-id='1'>

                            <div class="user-img">

                                <a href="#"><img src="data/profile/avatar-1.png" alt=""></a>

                            </div>

                            <div class="user-info">

                                <h4><a href="#">Clarine Vassar</a></h4>

                                <span class="status available" data-status="available"> Available</span>

                            </div>

                            <div class="user-status available">

                                <i class="fa fa-circle"></i>

                            </div>

                        </li>

                        <li class="user-row" id='chat_user_2' data-user-id='2'>

                            <div class="user-img">

                                <a href="#"><img src="data/profile/avatar-2.png" alt=""></a>

                            </div>

                            <div class="user-info">

                                <h4><a href="#">Brooks Latshaw</a></h4>

                                <span class="status away" data-status="away"> Away</span>

                            </div>

                            <div class="user-status away">

                                <i class="fa fa-circle"></i>

                            </div>

                        </li>

                        <li class="user-row" id='chat_user_3' data-user-id='3'>

                            <div class="user-img">

                                <a href="#"><img src="data/profile/avatar-3.png" alt=""></a>

                            </div>

                            <div class="user-info">

                                <h4><a href="#">Clementina Brodeur</a></h4>

                                <span class="status busy" data-status="busy"> Busy</span>

                            </div>

                            <div class="user-status busy">

                                <i class="fa fa-circle"></i>

                            </div>

                        </li>



                    </ul>





                    <h4 class="group-head">More Contacts</h4>

                </div>



            </div>





            <div class="chatapi-windows ">





            </div>    </div>

        <!-- END CONTAINER -->

        <!-- LOAD FILES AT PAGE END FOR FASTER LOADING -->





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

		<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js">

        </script>

        

        <script type="text/javascript" language="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js">

        </script>

        <script type="text/javascript" language="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js">

        </script>

        <script type="text/javascript" language="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js">

        </script>

        <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js">

        </script>

        <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js">

        </script> <!-- OTHER SCRIPTS INCLUDED ON THIS PAGE - END --> 





        <!-- CORE TEMPLATE JS - START --> 

        <script src="assets/js/scripts.js" type="text/javascript"></script> 

        <!-- END CORE TEMPLATE JS - END --> 



        <!-- Sidebar Graph - START --> 

        <script src="assets/plugins/sparkline-chart/jquery.sparkline.min.js" type="text/javascript"></script>

        <script src="assets/js/chart-sparkline.js" type="text/javascript"></script>

        <!-- Sidebar Graph - END --> 





        <!-- General section box modal start -->

        <div class="modal" id="section-settings" tabindex="-1" role="dialog" aria-labelledby="ultraModal-Label" aria-hidden="true">

            <div class="modal-dialog animated bounceInDown">

                <div class="modal-content">

                    <div class="modal-header">

                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                        <h4 class="modal-title">Section Settings</h4>

                    </div>

                    <div class="modal-body">



                        Body goes here...



                    </div>

                    <div class="modal-footer">

                        <button data-dismiss="modal" class="btn btn-default" type="button">Close</button>

                        <button class="btn btn-success" type="button">Save changes</button>

                    </div>

                </div>

            </div>

        </div>

        <!-- modal end -->

    </body>

</html>