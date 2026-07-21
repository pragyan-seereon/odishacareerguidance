<?php
session_start();

include "dbconn.php";
mysqli_select_db($conn, "ama_career");

/* Security Headers */
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");

/* Generate CSRF Token */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$event_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$event_id) {
    die("Invalid Event");
}
$img_id   = filter_input(INPUT_GET, 'img_id', FILTER_VALIDATE_INT);

if (!$event_id) {
    echo "Invalid Event";
    exit;
}

/* ---------- FETCH EVENT ---------- */
$stmt = $conn->prepare("SELECT * FROM events WHERE id=?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$event) {
    die("Event not found.");
}
/* ---------- FETCH IMAGE ---------- */
$editData = null;
if ($img_id) {
    $img_id = intval($img_id);
$stmt = $conn->prepare("SELECT * FROM event_images WHERE id=?");
$stmt->bind_param("i", $img_id);
$stmt->execute();
$editData = $stmt->get_result()->fetch_assoc();
$stmt->close();}

/* ---------- AJAX SAVE ---------- */
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['ajax_submit'])) {
    if (
    !isset($_POST['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    header("Content-Type: application/json");
    echo json_encode([
        "success" => false,
        "message" => "Invalid CSRF Token"
    ]);
    exit;
}

    $response = ['success' => false];
    $uploadDir = "../upload/events/";

    if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);

$priority = filter_input(INPUT_POST, 'priority', FILTER_VALIDATE_INT);

if ($priority === false) {
    $priority = null;
}
    // AUTO PRIORITY
    if (empty($priority)) {
       $stmt = $conn->prepare("SELECT MAX(priority) AS maxp FROM event_images WHERE event_id=?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$stmt->close();
        $priority = ($res['maxp'] ?? 0) + 1;
    }

    /* ===== UPDATE ===== */
    if ($img_id && $editData) {

        $imageName = $editData['image'];

        if (!empty($_FILES['image']['name'])) {

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $_FILES['image']['tmp_name']);
finfo_close($finfo);

$allowedMime = [
    'image/jpeg',
    'image/png',
    'image/gif'
];

$allowedExt = [
    'jpg',
    'jpeg',
    'png',
    'gif'
];

$ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

if (
    in_array($mime, $allowedMime) &&
    in_array($ext, $allowedExt) &&
    $_FILES['image']['size'] <= 2 * 1024 * 1024
) {

                 $newName = bin2hex(random_bytes(16)) . "." . $ext;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir.$newName)) {

                    if (file_exists($uploadDir.$imageName)) {
                        unlink($uploadDir.$imageName);
                    }

                    $imageName = $newName;
                }
            }
        }

       $stmt = $conn->prepare(
    "UPDATE event_images
     SET image=?, priority=?
     WHERE id=?"
);

$stmt->bind_param(
    "sii",
    $imageName,
    $priority,
    $img_id
);

$stmt->execute();
$stmt->close();

        $response['success'] = true;
    }

    /* ===== INSERT ===== */
    else {

        if (!empty($_FILES['image']['name'])) {

            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

            if (in_array($ext, ['jpg','jpeg','png','gif'])) {

                $newName = time().rand(1000,9999).".".$ext;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir.$newName)) {

                   $stmt = $conn->prepare(
    "INSERT INTO event_images
    (event_id,image,priority)
    VALUES(?,?,?)"
);

$stmt->bind_param(
    "isi",
    $event_id,
    $newName,
    $priority
);

$stmt->execute();
$stmt->close();

                    $response['success'] = true;
                }
            }
        }
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">
<title>Ama Career Admin</title>

<link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/fonts/font-awesome/css/font-awesome.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/responsive.css" rel="stylesheet">

<script src="assets/js/jquery-3.4.1.min.js"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>

<link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>

<style>
.loader {
    display:none;
    position:fixed;
    width:100%;
    height:100%;
    background:rgba(255,255,255,0.8);
    top:0;
    left:0;
    z-index:9999;
    text-align:center;
    padding-top:20%;
}
.image-preview {
    display:none;
    margin-top:10px;
}
.image-preview img {
    max-width:200px;
    border:1px solid #ddd;
    padding:5px;
}
</style>

</head>

<body>

<!-- Loader -->

        <div class="loader">

            <i class="fa fa-spinner fa-spin fa-3x"></i>

            <h4>Processing...</h4>

        </div>



        <!-- START TOPBAR -->

        <div class='page-topbar '>

            <div class='logo-area'></div>

        </div>

        <!-- END TOPBAR -->


<div class='page-topbar'><div class='logo-area'></div></div>

<div class="page-container row-fluid">

 <!-- SIDEBAR - START -->

            <div class="page-sidebar ">

                <div class="page-sidebar-wrapper" id="main-menu-wrapper"> 

                    <?php include "admcommon/side-menu.php"; ?>

                </div>

                <div class="project-info"></div>

            </div>

            <!--  SIDEBAR - END -->

<section id="main-content">
<section class="wrapper main-wrapper">

<div class="col-xl-12">
    <h1 class="title">EVENT IMAGE</h1>
</div>

<div class="col-xl-12">

<a href="event-gallery.php?id=<?= (int)$event_id ?>" class="btn btn-secondary">
    <i class="fa fa-arrow-left"></i> Back to Gallery
</a>

<section class="box">
<header class="panel_header">
    <h2 class="title"><?= $img_id ? 'Edit Image' : 'Add Image' ?></h2>
</header>

<div class="content-body">

<form id="eventForm" enctype="multipart/form-data">

<input type="hidden" name="ajax_submit" value="1">
<input type="hidden"
       name="csrf_token"
       value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

<!-- IMAGE -->
<div class="form-group">
    <label>Image <span class="text-danger">*</span></label>
    <input type="file" name="image" id="image" class="form-control" <?= !$img_id ? 'required' : '' ?>>

    <?php if($editData){ ?>
        <div class="image-preview" style="display:block;">
            <label>Current:</label><br>
            <img
src="../upload/events/<?= urlencode($editData['image']) ?>"
alt="Event Image">
        </div>
    <?php } ?>

    <div class="image-preview" id="preview">
        <img src="">
    </div>
</div>

<!-- PRIORITY -->
<div class="form-group">
    <label>Priority</label>
    <input type="number" name="priority" class="form-control"
        placeholder="Auto-generated if empty"
        value="<?= htmlspecialchars($editData['priority'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
</div>

<div class="form-group">
                                    <button type="submit" class="btn btn-success btn-corner" id="submitBtn">
                                        <i class="fa fa-save"></i> Submit
                                    </button>
                                    <a href="events-list.php" class="btn btn-secondary btn-corner">
                                        <i class="fa fa-times"></i> Cancel
                                    </a>
                                </div>
                        </form>

                    </div>

</form>

</div>
</section>

</div>

</section>
</section>
</div>

<script>
$("#image").change(function(){
    let reader = new FileReader();
    reader.onload = function(e){
        $("#preview img").attr("src", e.target.result);
        $("#preview").show();
    }
    reader.readAsDataURL(this.files[0]);
});

$("#eventForm").submit(function(e){
    e.preventDefault();

    let formData = new FormData(this);

    $(".loader").show();

    $.ajax({
        url:"",
        type:"POST",
        data:formData,
        processData:false,
        contentType:false,
        dataType:"json",

        success:function(res){
            $(".loader").hide();

            if(res.success){
                swal("Success","Saved Successfully","success");
                $("#eventForm")[0].reset();
                $("#preview").hide();
            } else {
                swal("Error","Upload failed","error");
            }
        },

        error:function(){
            $(".loader").hide();
            swal("Error","Server Error","error");
        }
    });
});
</script>

</body>
</html>