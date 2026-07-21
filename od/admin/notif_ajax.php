<?php
session_start();

include 'dbconn.php';
include 'helpers.php';

// Verify CSRF Token
if (
    empty($_REQUEST['csrf_token']) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_REQUEST['csrf_token'])
) {
    http_response_code(403);
    exit("Invalid CSRF Token");
}

$allowedActions = ['list','get','save','toggle','delete'];

$action = $_GET['action'] ?? '';

if (!in_array($action, $allowedActions, true)) {
    http_response_code(400);
    exit("Invalid Action");
}


/* =======================

   LIST + SEARCH + PAGINATION

======================= */

if ($action == 'list') {

    $page = max(1, (int)($_GET['page'] ?? 1));

$search = trim($_GET['search'] ?? '');
    $limit = 5;

    $offset = ($page-1)*$limit;



if ($search != "") {

    $like = "%{$search}%";

    $stmt = $conn->prepare("
        SELECT COUNT(*) c
        FROM notifications
        WHERE is_deleted=0
        AND (title LIKE ? OR message LIKE ?)
    ");

    $stmt->bind_param("ss",$like,$like);

    $stmt->execute();

    $total = $stmt->get_result()->fetch_assoc()['c'];

    $stmt->close();


    $stmt = $conn->prepare("
        SELECT *
        FROM notifications
        WHERE is_deleted=0
        AND (title LIKE ? OR message LIKE ?)
        ORDER BY priority
        LIMIT ?,?
    ");

    $stmt->bind_param("ssii",$like,$like,$offset,$limit);

} else {

    $stmt = $conn->prepare("
        SELECT COUNT(*) c
        FROM notifications
        WHERE is_deleted=0
    ");

    $stmt->execute();

    $total = $stmt->get_result()->fetch_assoc()['c'];

    $stmt->close();


    $stmt = $conn->prepare("
        SELECT *
        FROM notifications
        WHERE is_deleted=0
        ORDER BY priority
        LIMIT ?,?
    ");

    $stmt->bind_param("ii",$offset,$limit);

}

$stmt->execute();

$res = $stmt->get_result();


    echo "<table class='table table-bordered'>

    <tr>

        <th>Pri</th>

        <th>Title</th>

        <th>Content</th>

        <th>Date</th>

        <th>Status</th>

        <th>Actions</th>

    </tr>";



    while($r = mysqli_fetch_assoc($res)){



        // Build preview by type

        $preview = '';

        if ($r['type'] == 'image' && !empty($r['file_url'])) {

            $preview = "<img src='".htmlspecialchars($r['file_url'],ENT_QUOTES,'UTF-8')."'style='max-width:80px;max-height:50px;'>";

        } elseif ($r['type'] == 'pdf' && !empty($r['file_url'])) {

            $preview = "<a class='btn btn-sm btn-secondary' target='_blank' href='".htmlspecialchars($r['file_url'],ENT_QUOTES,'UTF-8')."'>Open PDF</a>";

        } elseif ($r['type'] == 'link' && !empty($r['file_url'])) {

            $preview = "<a class='btn btn-sm btn-secondary' target='_blank' href='".htmlspecialchars($r['file_url'],ENT_QUOTES,'UTF-8')."'>Open Link</a>";

        } else {

            $preview = htmlspecialchars(mb_strimwidth($r['message'], 0, 50, '...'));

        }

    

        // Build date display

        $dateText = '';

        if (!empty($r['start_date']) && !empty($r['end_date'])) {

            $dateText = date('d M Y', strtotime($r['start_date'])) . ' - ' . date('d M Y', strtotime($r['end_date']));

        } elseif (!empty($r['start_date'])) {

            $dateText = date('d M Y', strtotime($r['start_date']));

        } elseif (!empty($r['end_date'])) {

            $dateText = date('d M Y', strtotime($r['end_date']));

        }

    

        echo "<tr>

<td>".(int)$r['priority']."</td>
            <td>".htmlspecialchars($r['title'])."</td>

            <td>$preview</td>

            <td>$dateText</td>

<td>".htmlspecialchars($r['status'],ENT_QUOTES,'UTF-8')."</td>
            <td>

              <button class='btn btn-sm btn-info' onclick='editNotif({$r['id']})'>Edit</button>

              <button class='btn btn-sm btn-warning' onclick='toggleStatus({$r['id']})'>Toggle</button>

              <button class='btn btn-sm btn-danger' onclick='softDelete({$r['id']})'>Delete</button>

            </td>

        </tr>";

    }



    echo "</table>";



    // Pagination

    $pages = ceil($total / $limit);

    echo "<nav><ul class='pagination'>";

    for ($i = 1; $i <= $pages; $i++) {

        $active = $i == $page ? "active" : "";

        echo "<li class='page-item $active'>

                <a class='page-link' href='javascript:loadData($i)'>$i</a>

              </li>";

    }

    echo "</ul></nav>";

    exit;

}



/* =======================

   GET SINGLE

======================= */

if ($action == 'get') {

$id = filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
$stmt = $conn->prepare("
SELECT *
FROM notifications
WHERE id=?
");

$stmt->bind_param("i",$id);

$stmt->execute();

$r = $stmt->get_result()->fetch_assoc();

$stmt->close();
    echo json_encode($r);

    exit;

}



/* =======================

   SAVE (ADD / EDIT) WITH PRIORITY + FILE UPLOAD

======================= */

if ($action == 'save') {

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$id = $id ?: 0;
$title = trim(filter_input(INPUT_POST,'title',FILTER_SANITIZE_FULL_SPECIAL_CHARS));

$message = trim(filter_input(INPUT_POST,'message',FILTER_UNSAFE_RAW));

$type = trim(filter_input(INPUT_POST,'type',FILTER_SANITIZE_FULL_SPECIAL_CHARS));
$allowedTypes = ['text','image','pdf','link'];

if (!in_array($type, $allowedTypes, true)) {
    exit("Invalid Type");
}

$status = trim(filter_input(INPUT_POST,'status',FILTER_SANITIZE_FULL_SPECIAL_CHARS));
$allowedStatus = ['active','inactive'];

if (!in_array($status, $allowedStatus, true)) {
    exit("Invalid Status");
}

  $start = !empty($_POST['start_date']) ? $_POST['start_date'] : null;
$end = !empty($_POST['end_date']) ? $_POST['end_date'] : null;

if ($start && !DateTime::createFromFormat('Y-m-d', $start)) {
    exit("Invalid Start Date");
}

if ($end && !DateTime::createFromFormat('Y-m-d', $end)) {
    exit("Invalid End Date");
}

$file_url = trim(filter_input(INPUT_POST,'file_url',FILTER_SANITIZE_URL));
    $priority = (int)($_POST['priority'] ?? 1);
$priority = filter_input(INPUT_POST,'priority',FILTER_VALIDATE_INT);

if ($priority === false || $priority < 1) {
    $priority = 1;
}    if ($priority < 1) $priority = 1;



    // Handle file upload

   if (!empty($_FILES['file']['name'])) {

    if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        exit("Upload Failed");
    }

    $allowed = [
        'jpg'=>'image/jpeg',
        'jpeg'=>'image/jpeg',
        'png'=>'image/png',
        'gif'=>'image/gif',
        'pdf'=>'application/pdf'
    ];

    $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));

    $mime = mime_content_type($_FILES['file']['tmp_name']);

    if (!isset($allowed[$ext])) {
        exit("Invalid File");
    }

    if ($allowed[$ext] != $mime) {
        exit("Invalid MIME Type");
    }

    if ($_FILES['file']['size'] > 5 * 1024 * 1024) {
        exit("File Too Large");
    }

    $name = bin2hex(random_bytes(16)).".".$ext;

    if (!is_dir("notification_upload_data")) {
        mkdir("notification_upload_data",0755,true);
    }

    if (!move_uploaded_file($_FILES['file']['tmp_name'],
        "notification_upload_data/".$name)) {
        exit("Upload Failed");
    }

    $file_url = "notification_upload_data/".$name;
}



    if ($id == '') {

        // ADD

        shiftPriority($conn, $priority);



$stmt = $conn->prepare("
INSERT INTO notifications
(
title,
message,
type,
file_url,
status,
start_date,
end_date,
priority
)
VALUES
(
?,?,?,?,?,?,?,?
)
");

$stmt->bind_param(
"sssssssi",
$title,
$message,
$type,
$file_url,
$status,
$start,
$end,
$priority
);

$stmt->execute();

$stmt->close();

    } else {

        // EDIT

$stmt = $conn->prepare("
SELECT priority
FROM notifications
WHERE id=?
");

$stmt->bind_param("i",$id);

$stmt->execute();

$old = $stmt->get_result()->fetch_assoc();

$stmt->close();
        $oldPriority = (int)$old['priority'];



        if ($priority != $oldPriority) {

            // Temporarily free this priority

$stmt = $conn->prepare("
UPDATE notifications
SET
title=?,
message=?,
type=?,
file_url=?,
status=?,
start_date=?,
end_date=?,
priority=?
WHERE id=?
");

$stmt->bind_param(
"sssssssii",
$title,
$message,
$type,
$file_url,
$status,
$start,
$end,
$priority,
$id
);

$stmt->execute();

$stmt->close();
            shiftPriority($conn, $priority, (int)$id);

        }


$stmt = $conn->prepare("
UPDATE notifications
SET
title=?,
message=?,
type=?,
file_url=?,
status=?,
start_date=?,
end_date=?,
priority=?
WHERE id=?
");

$stmt->bind_param(
"sssssssii",
$title,
$message,
$type,
$file_url,
$status,
$start,
$end,
$priority,
$id
);

$stmt->execute();

$stmt->close();

    }



    reindexPriority($conn);

    exit;

}



/* =======================

   TOGGLE STATUS

======================= */

if ($action == 'toggle') {

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    http_response_code(400);
    exit("Invalid ID");
}
$stmt = $conn->prepare("
UPDATE notifications
SET status =
IF(status='active','inactive','active')
WHERE id=?
");

$stmt->bind_param("i",$id);

$stmt->execute();

$stmt->close();
    exit;

}



/* =======================

   DELETE (SOFT DELETE + PHYSICAL FILE DELETE)

======================= */

if ($action == 'delete') {

    $id = (int)$_GET['id'];



    // Get file path before delete

$stmt = $conn->prepare("
SELECT file_url
FROM notifications
WHERE id=?
");

$stmt->bind_param("i",$id);
$stmt->execute();

$res = $stmt->get_result()->fetch_assoc();

$stmt->close();
    if (!empty($res['file_url']) && file_exists($res['file_url'])) {

        unlink($res['file_url']); // Physically delete file

    }



    // Soft delete DB record

$stmt = $conn->prepare("
UPDATE notifications
SET is_deleted=1
WHERE id=?
");

$stmt->bind_param("i",$id);
$stmt->execute();
$stmt->close();

    reindexPriority($conn);

    exit;

}

