<?php

include "dbconn.php";
require_once('check-validate.php');

mysqli_select_db($conn, "ama_career_odia");

/* ---------------- Security Headers ---------------- */
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");

/* ---------------- CSRF Token ---------------- */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* ---------------- Validate Event ID ---------------- */
$event_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$delete_id = filter_input(INPUT_GET, 'delete_id', FILTER_VALIDATE_INT);

if (!$event_id) {
    exit("Invalid Event");
}

/* ---------- DELETE IMAGE ---------- */
/* ---------------- Delete Image ---------------- */
if ($delete_id) {

    if (
        empty($_GET['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_GET['csrf_token'])
    ) {
        exit("Invalid CSRF Token");
    }

    $stmt = mysqli_prepare($conn, "SELECT image FROM event_images WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $delete_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $getImg = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($getImg) {

        $file = "../od/upload/events/" . basename($getImg['image']);

        if (is_file($file)) {
            unlink($file);
        }

        $stmt = mysqli_prepare($conn, "DELETE FROM event_images WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $delete_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header("Location: event-gallery.php?id=".$event_id);
    exit;
}

/* FETCH EVENT */
$stmt = mysqli_prepare($conn, "SELECT * FROM events WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $event_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$event = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$event) {
    exit("Event not found.");
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">
<title>Event Photos</title>

<link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/fonts/font-awesome/css/font-awesome.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/responsive.css" rel="stylesheet">

<link href="assets/plugins/datatables/css/datatables.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<style>
.img-thumb {
    width: 100px;
    height: 80px;
    object-fit: cover;
    border-radius: 6px;
}
.table-container {
    overflow-x: auto;
}
</style>

</head>

<body>

<div class='page-topbar'>
    <div class='logo-area'></div>
</div>

<div class="page-container row-fluid">

    <div class="page-sidebar">
        <div class="page-sidebar-wrapper" id="main-menu-wrapper">
            <?php include "admcommon/side-menu.php"; ?>
        </div>
    </div>

    <section id="main-content">
        <section class="wrapper main-wrapper">

            <div class="col-xl-12">
                <div class="page-title">
                    <h1 class="title">
                        EVENT PHOTOS (<?= htmlspecialchars($event['event_name'], ENT_QUOTES, 'UTF-8') ?>)
                    </h1>
                </div>
                <!-- Back Button -->

                        <div class="back-btn">

                            <a href="events-list.php" class="btn btn-secondary">

                                <i class="fa fa-arrow-left"></i> Back to Events List

                            </a>

                        </div>
            </div>

            <div class="clearfix"></div>

            <div class="col-xl-12">
                <section class="box">

                    <header class="panel_header">
                        <h2 class="title float-left">List Of Photos</h2>

                        <div class="actions panel_actions float-right">
                            <a href="add-event-images.php?id=<?= (int)$event_id ?>"
                               style="background:#0f3970;color:#fff;padding:10px;border-radius:10px;">
                                Add New
                            </a>
                        </div>
                    </header>

                    <div class="content-body">

                        <div class="table-container">
                            <table id="example-11" class="table table-striped display" width="100%">

                                <thead>
                                    <tr>
                                        <!-- <th>Thumbnail</th> -->
                                        <th>Image</th>
                                        <th>Priority</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>

                                <?php
$stmt = mysqli_prepare($conn, "SELECT * FROM event_images WHERE event_id=? ORDER BY priority ASC");
mysqli_stmt_bind_param($stmt, "i", $event_id);
mysqli_stmt_execute($stmt);
$sql = mysqli_stmt_get_result($stmt);
                                while($row = mysqli_fetch_assoc($sql)){
                                ?>
                                    <tr>

                                        <!-- <td>
                                            <img src="../upload/events/<?= $row['image'] ?>" class="img-thumb">
                                        </td> -->

                                        <td>
<img src="../od/upload/events/<?= htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8') ?>" class="img-thumb">                                        </td>

                                        <td><?= (int)$row['priority'] ?></td>

                                        <td>
                                            <a href="add-event-images.php?id=<?= $event_id ?>&img_id=<?= (int)$row['id'] ?>">
                                                Edit
                                            </a> |

                                           <a href="event-gallery.php?id=<?= $event_id ?>&delete_id=<?= (int)$row['id'] ?>&csrf_token=<?= urlencode($_SESSION['csrf_token']) ?>"
   onclick="return confirm('Delete this image?')">
   Delete
</a>
                                        </td>

                                    </tr>
                                <?php } ?>

                                </tbody>

                            </table>
                        </div>

                    </div>
                </section>
            </div>

        </section>
    </section>

</div>

<script src="assets/js/jquery-3.4.1.min.js"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
<script src="assets/plugins/datatables/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {
    $('#example-11').DataTable({
        pageLength: 10,
        lengthMenu: [5,10,25,50,100],
        scrollX: true
    });
});
</script>

</body>
</html>