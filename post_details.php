<?php

if (isset($_COOKIE[session_name()]) && session_status() == PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']),
        'samesite' => 'Lax',
    ]);
    session_start();
} 
$isAdmin = isset($_SESSION['admin_id']);
$isAdminFlag = $isAdmin ? 1 : 0;


require 'connect.php';
// if id is sent
if (!isset($_GET['id'])) {
    die("No post selected.");
}
$id = (int) $_GET['id'];

//requsting for the post from the database
$stmt = mysqli_prepare($conn,
// "SELECT post_id FROM posts WHERE post_id = ? AND status = 'published'");
    "SELECT p.title, p.author_name, p.published_on, p.media, p.content, p.status, a.author_image, a.author_bio
    FROM posts p
    LEFT JOIN author a ON p.author_id = a.author_id 
    WHERE p.post_id = ? AND (p.status = 'published' OR ? = 1)");
if (!$stmt) {
    die("prepare failed: " . mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, "ii", $id, $isAdminFlag);
mysqli_stmt_execute($stmt);

//getting the row
$result = mysqli_stmt_get_result($stmt);
$post = mysqli_fetch_assoc($result);

if (!$post) {
    die("Post not found.");
}

$isDraft = ($post['status'] !== 'published');
if ($isDraft || $isAdmin) {
    header('Cache-control: no-store');
}

// escape the text before printing it and highlighting subheadings with ##
$title =htmlspecialchars($post['title']);
$author = htmlspecialchars($post['author_name']);
$date = htmlspecialchars($post['published_on']);
$media = htmlspecialchars($post['media']);
$content = htmlspecialchars($post['content']);
$content = preg_replace('/^[ \t]*##[ \t]+(.+?)[ \t]*\r?$/m', '<h3>$1</h3>', $content);
$content = nl2br($content);
$content = preg_replace('#(</h3>)\s*<br />#', '$1', $content);
$author_bio =htmlspecialchars($post['author_bio'] ?? '');
$author_image = htmlspecialchars($post['author_image'] ?? '');


?>

<!DOCTYPE html>
<html>
<head lang="en">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css">
</head>
    <body class="post_details">

        <header>
            <div class="blog-header">
                <div class="logo">
                    <a href="#"><img class="logo-img" style="height: 50px; width: auto;" src="/ROBOAI/images/logo2.index.png" alt="Roboai Logo"></a>
                </div>

            </div>
            <?php if ($isAdmin): ?>
                <div class="topnav">
                    <nav>
                        <a href="admin/edit.php?id=<?= (int) $id ?>">Edit Post</a>
                        <a href="admin/create.php">Create New Post</a>
                        <a href="admin/admin_dashboard.php">Dashboard</a>
                        <a href="admin/admin_posts.php">Manage Posts</a>
                        <a href="home.php"> View Site</a>
                        <a href="admin/admin_logout.php">Logout</a>
                    </nav>
                </div>
            <?php else: ?>
                <div class="topnav">
                    <nav>
                        <a href="home.php">Home</a>
                        <a href="post_categories.php">Post/Categories</a>
                        <a href="about_us.html">About Us</a>
                        <a href="contact.php">Contact Us</a>
                    </nav>
                </div>
            <?php endif; ?>

        </header>
        <div class="container" style="max-width: 900px;">
            <!-- warning for the admin view -->
             <?php if ($isDraft): ?>
                <div class="alert alert-warning">Draft preview, visible only to admins</div>
            <?php endif;  ?>
            <h1><?php echo $title; ?></h1>
            <p>By <?php echo $author; ?> on <?php echo $date; ?></p>

            <!-- the image in the post -->
             <div class="mb-3">
            <?php if (!empty($media)) { ?>
                <img class="post-img" src="<?php echo $media; ?>" alt="<?php echo $title; ?>">
            <?php } ?>
            </div>

            <!--post article-->
            <div class=" post-body mb-3"><?php echo $content; ?></div>

            <!-- author bio  -->
            <div class ="author-box">
                <?php if (!empty($author_image)) { ?>
                    <img class="author-box-img" src="<?php echo $author_image; ?>" alt="<?php echo $author; ?>"
                    >
                <?php } ?>
                <div class="author-text">
                    <p><strong>About <?php echo $author; ?></strong></p>
                <?php if (!empty($author_bio)) { ?>
                    <p><?php echo $author_bio; ?></p>
                <?php } ?>
                </div>
            </div>
        </div>
        <?php if (!$isDraft): ?>     
            <div id="comment-form">
                <section>
                    <div class="container" style="max-width: 800px;">
                        <h3>Leave a Comment</h3>

                        <?php 
                        // post messages
                        $messages =[
                            'empty' => 'Please fill in your name and comment.',
                            'name_long' => 'Name must be 30 characters or less.',
                            'comment_long' => 'Comment must be 1000 characters or less.',
                            'bad_email' => 'Please enter a valid email address.',
                            'unavailable'  => 'Post not available.',
                            'failed'       => 'Could not save your comment. Please try again.'
                        ];

                        if ((isset($_GET['error'])) && isset($messages[$_GET['error']])) {
                            echo "<p style='color: red;'>" . $messages[$_GET['error']] . "</p>";
                        }
                        ?>

                    <!-- comment form to add new comments -->
                        <div>
                        
                            <form id="comment-form-js" method="POST" action="script.php">
                                <!--Name input-->
                                <div class=" group-form mb-3">
                                    <label class="form-label" for="name">Name:</label>
                                    <input class="control-form" type="text" id="name" name="name" placeholder="Your Name" required maxlength="30">
                                </div>
                                <!--Email Inpuut-->
                                <div class="group-form mb-3">
                                    <label class="form-label" for="email">Email:</label>
                                    <input class="control-form" type="email" id="email" name="email" placeholder="your.email@123.example.com" required>
                                </div>
                                <!--comment textarea-->
                                <div class="group-form mb-3">
                                    <label class="form-label" for="comment">Comment:</label>
                                    <textarea class="control-form"  rows="5" id="comment" name="comment" placeholder="Write your comment here..." required aria-label="write a comment"></textarea>
                                    <input type="hidden" name="post_id" value="<?php echo $id; ?>">
                                </div>
                                    <button type="submit" class="btn btn-secondary mt-3"style="color: black;">Post Comment</button>
                                
                            </form>
                            <p id="comment-error" style="color: red;"></p>
                        </div>
                    
                        <div class="comment-section">
                            <?php
                            // displaying comments
                            // require 'connect.php';
                            $per_load = 6;
                            $c_stmt = mysqli_prepare($conn, 
                                "SELECT Name, Date_Time, Message
                                FROM comments 
                                WHERE post_id = ? 
                                ORDER BY date_time DESC, Comments_id DESC
                                LIMIT $per_load"); // the query for the data

                            if (!$c_stmt) {
                                die("Comment query failed:". mysqli_error($conn));
                            }
                            mysqli_stmt_bind_param($c_stmt,"i", $id);
                            mysqli_stmt_execute($c_stmt);
                            $c_result = mysqli_stmt_get_result($c_stmt);

                            $count_stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM comments WHERE post_id = ?");
                                if (!$count_stmt) {
                                    die("comment query failed: " . mysqli_error($conn));
                                }
                            mysqli_stmt_bind_param($count_stmt,"i", $id);
                            mysqli_stmt_execute($count_stmt);

                            $count_result = mysqli_stmt_get_result($count_stmt);
                            $total_comments = (int) mysqli_fetch_assoc($count_result) ['total'];
                            // echo $total_comments;
                            $shown = 0;
                            ?>
                            <div class="comments-section">
                                <h3>Comments(<span id="comment-count"><?php echo $total_comments; ?></span>)</h3>

                                <div id="comment-list">
                                    <?php while ($row = mysqli_fetch_assoc($c_result)) {
                                        $shown++; ?>
                                        <p>
                                            <strong><?php echo htmlspecialchars($row["Name"]); ?></strong>
                                            (<?php echo htmlspecialchars($row["Date_Time"]); ?>)<br>
                                            <?php echo htmlspecialchars($row["Message"]); ?>
                                        </p>
                                    <?php } ?>
                                </div>
                            </div>
                            <?php if ($shown < $total_comments) { ?>
                                <button type="button" id="read-more" data-post="<?php echo $id; ?>"
                                        data-offset="<?php echo $shown; ?>">Read more</button>
                            <?php } ?>
                            <p id="comments-status"></p>
                        </div>
                    </div>
                        
                </section>
            </div>
        <?php endif; ?>
        <footer class="footer">ROBOAI Blog 2026 | Home | About | Contact |</footer>


        <script>
            const form = document.getElementById('comment-form-js');
            //stop the normal reload
            if (form) {
                form.addEventListener('submit', async(e) => {
                    e.preventDefault();
                
                // sending in the background, all fields
                const res = await fetch('script.php', {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {'X-Requested-With': 'XMLHttpRequest'}
                });
                // read php's JSON
                const data = await res.json();
                const list = document.getElementById('comment-list')
                const error = document.getElementById('comment-error');
                const totalCount = document.getElementById('comment-count')

                error.textContent = '';
            


                if (data.ok) {
                    totalCount.textContent = parseInt(totalCount.textContent, 10) + 1;
                    const item = document.createElement('p');
                    const nameTag = document.createElement('strong');
                    nameTag.textContent = data.name;
                    item.appendChild(nameTag)
                    item.append('(' + data.date + ')')
                    item.appendChild(document.createElement('br'))
                    item.append(data.comment)
                    list.prepend(item)
                    form.reset()
                } else {
                    error.textContent =data.error;
                }
                console.log(data);
                });
            }

            const readMore = document.getElementById('read-more');
            const status = document.getElementById('comments-status');

            if (readMore) {
                readMore.addEventListener('click', async () => {
                    readMore.disabled = true;
                    status.textContent = '';

            try {
                const list = document.getElementById('comment-list');
                const offset = list.children.length;

                const url = 'load_comments.php?post_id=' + encodeURIComponent(readMore.dataset.post)
                        + '&offset=' + offset;
                const response = await fetch(url);
                const data = await response.json();
                if (!data.ok) {
                    throw new Error(data.error || 'Request failed');
                }

                data.comments.forEach(function (c) {
                    const p = document.createElement('p');
                    const strong = document.createElement('strong');
                    strong.textContent = c.name;
                    p.appendChild(strong);
                    p.appendChild(document.createTextNode(' (' + c.date + ') '));
                    p.appendChild(document.createElement('br'));
                    p.appendChild(document.createTextNode(c.comment));
                    list.appendChild(p);
                });

                if (data.has_more) {
                    readMore.disabled = false;
                } else {
                    readMore.remove();
                    status.textContent = 'No more comments.';
                }
                    } catch (error) {
                        readMore.disabled = false;
                        status.textContent = 'Could not load more comments. Try again.';
                    }
                });
            }

        </script>
    </body>
</html>