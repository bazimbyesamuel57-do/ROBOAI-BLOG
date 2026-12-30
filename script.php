<?php
require 'connect.php'; // the file that creates connection

$is_ajax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
$messages = [
    'empty'        => 'Please fill in your name and comment.',
    'name_long'    => 'Name must be 30 characters or less.',
    'comment_long' => 'Comment must be 1000 characters or less.',
    'bad_email'    => 'Please enter a valid email address.',
    'unavailable'  => 'Post not available.',
    'failed'       => 'Could not save your comment. Please try again.'
];

function respond($is_ajax, $post_id, $code = '', $data = []) {
    global $messages;
    if ($is_ajax) {
        header('Content-Type: application/json');
        if ($code === '') {
            echo json_encode(['ok' => true] + $data);
        } else {
            echo json_encode(['ok' => false, 'error' => $messages[$code] ?? 'Something went wrong.']);
        }
    } else {
        $url = "post_details.php?id=$post_id" . ($code !== '' ? "&error=$code" : '');
        header("Location: $url");
    }
    exit;
}
//making the $_POST safe to read
if($_SERVER['REQUEST_METHOD'] !=='POST') {
    ECHO "Please fill in the form.";
    exit;
}

$name =trim($_POST['name'] ?? '');
$email =trim($_POST['email'] ?? '');
$comment =trim($_POST['comment'] ?? '');
$post_id = (int) ($_POST['post_id'] ?? 0);

//validation with php
// spaces only name/ comment
if ($name === '' || $comment === '') {
    respond($is_ajax, $post_id, 'empty');
    // header("Location: post_details.php?id=$post_id&error=empty");
    // exit;
}

// rejecting names and comments that are too long
if (mb_strlen($name) > 30) {
    respond($is_ajax, $post_id, 'name_long');
}

if (mb_strlen($comment) > 1000) {
    respond($is_ajax, $post_id, 'comment_long');

}

// validating email
if (!filter_var($email,  FILTER_VALIDATE_EMAIL)) {
    respond($is_ajax, $post_id, 'bad_email');
}

// only published posts accept comments
$check = mysqli_prepare($conn, "SELECT 1 FROM posts WHERE post_id = ? AND status = 'published'");
if (!$check) {
    respond($is_ajax, $post_id, 'failed');
    // die("Prepare failed: " . mysqli_error($conn));
}
mysqli_stmt_bind_param($check, 'i', $post_id);
mysqli_stmt_execute($check);

if (mysqli_stmt_get_result($check)->num_rows === 0) {
respond($is_ajax, $post_id, 'unavailable');
}

//the insert statement to the database/save the comment
$stmt = mysqli_prepare($conn,
 "INSERT INTO comments (`Name`, `Email`, `Message`,`post_id` ) VALUES(?, ?, ?, ?)"); // the ??? are the palceholder

if (!$stmt) {
    respond ($is_ajax, $post_id, 'failed');
    // die("Prepare failed: " . mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $comment, $post_id);


//  vistor goes back to the page
if (mysqli_stmt_execute($stmt)) {
respond($is_ajax, $post_id, '', [
    'name'    => $name,
    'comment' => $comment,
    'date'    => date('Y-m-d H:i:s'),
]);
} else {
    respond ($is_ajax, $post_id, 'failed');
// echo "Error: " . mysqli_stmt_error($stmt);
}

?>
