<?php
require 'connect.php';

//total number of published posts
$totalResult = mysqli_query($conn,
"SELECT COUNT(*) AS total FROM posts WHERE status='published'");

if (!$totalResult) {
    die("Count query failed: " . mysqli_error($conn));
}
$totalPosts = (int) mysqli_fetch_assoc($totalResult)['total'];


//Silde show section(4 posts)
// posts withonly images show up, skipping the those with no images
$slidesql = "SELECT post_id, title, media
            FROM posts
            WHERE status = 'published' AND media <> ''
            ORDER BY published_on DESC
            LIMIT 4";

$slideResult = mysqli_query($conn, $slidesql);
if (!$slideResult) {
    die ("Slide query failed: " . mysqli_error($conn));
}
$slides = mysqli_fetch_all($slideResult, MYSQLI_ASSOC);
$slideCount =count($slides);


// card(3)
//next three posts 

$slideIds = array_map('intval', array_column($slides, 'post_id'));
$excludeSql = $slideCount > 0 ? "AND post_id NOT IN (" . implode(',', $slideIds) . ")" : "";
$cardsql = "SELECT post_id, title, media, excerpt, author_name, published_on
            FROM posts
            WHERE status = 'published' $excludeSql
            ORDER BY published_on DESC
            LIMIT 3";

    $cardResult = mysqli_query ($conn, $cardsql);
    if (!$cardResult) {
        die("Card query failed; " . mysqli_error($conn));
    }
    $cards = mysqli_fetch_all($cardResult, MYSQLI_ASSOC);
    $cardCount = count($cards); // number of of post cards(1, 2, or 3 )


?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Home</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

        
        <link rel="stylesheet" href="style.css">

    </head>

    <body class="home">
        <header>
        <div class="blog-header">
            <div class="logo">
                <a href="#"><img class="logo-img" style="height: 50px; width: auto;" src="/ROBOAI/images/logo2.index.png" alt="Roboai Logo"></a>
            </div>
        </div>
          
            <div class="topnav">
                <nav>
                    <a class="active" href="home.php">Home</a>
                    <a href='post_categories.php'>Post/Categories</a>
                    <a href="about_us.html">About Us</a>
                    <a href="contact.php">Contact Us</a>
                </nav>
            </div>
            
        </header>
        <div>
            <form class="hsearchtab" action="post_categories.php" method="GET"> <!--search.php ods the filename where the files are picked and method use GET for search -->
                <input class="hsearch" type="text" name="q" placeholder="search post..." required> <!--name='q' where q is the query sent-->
                <button class="hsearch-button" type="submit">Search</button>
            </form>
        </div>

        <main>
            <div>
                <div>
                    <section id="post-info">
                        <h1>ROBOTICS AND AI TRENDS.</h1>
                        <h2>Welcome!</h2>
                        <p>This blog shares different learning experience, research and news to new trends regarding AI and Robotics. You can find different ideas.</p>
                        <p>It also shares quality information on how AI and Robotics has affected different sectors like health, environment and economy of countries</p>
                    </section>
                </div>

                <!-- slide show -->
                <div class="container" style="max-width:900px">

                    <div style=" align-content: center;">
                        <!-- welcome placeholder if no posts -->
                        <?php if ($slideCount === 0): ?>

                            <div class="slideshow-container">
                                <div class="slides">
                                    <div class="number">1/1</div>
                                    <div style="text-align:center; padding:60px; background:#f0f0f0;">
                                        <h2>Welcome to ROBOAI Blog</h2>
                                        <p>No posts yet, check back soon!</p>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="slideshow-container">
                                <div class="slide-window">
                                    <div class="slides-track" id="slidesTrack">
                                <?php foreach ($slides as $i => $slide): ?>
                                        <div class="slides">
                                            <div class="number">
                                                <?= $i + 1 ?>/<?= $slideCount ?>
                                            </div>
                                            <a href="post_details.php?id=<?= (int)$slide['post_id'] ?>">
                                                <img class="slide-img" src="<?= htmlspecialchars($slide['media']) ?>" alt="<?= htmlspecialchars($slide['title']) ?>">
                                            </a>
                                            <div class="text" style="bottom: 30px;">
                                                <?=  htmlspecialchars($slide['title']) ?>
                                            </div>
                                        </div>
                                <?php endforeach; ?>
                                    </div>
                                </div>
                                    <a class="prev" onclick="plusSlides(-1)">&#10094;</a>

                                    <a class="next" onclick="plusSlides(1)">&#10095;</a>

                                <!-- dots per slide generated automatically -->
                                <div style="text-align:center">
                                    <?php for ($d = 1; $d <= $slideCount; $d++): ?>
                                        <span class="dot" onclick="currentslide(<?= $d ?>)"></span>
                                    <?php endfor; ?>
                                </div>
                            </div> 
                        <?php endif; ?>
                            
                    

                    <!-- Post cards (appear when there is more than 4 posts-->
                    <?php if ($cardCount > 0): ?>

                        <section class="mt-4">
                            <div class="row row-cols-1 row-cols-md-3 g-3">
                            <?php foreach ($cards as $card): ?>
                                <div class="col" style="min-width:0;">
                                    <article class="card h-100">
                                        <div>
                                        <?php if (!empty($card['media'])): ?>
                                            <div class="img-zoom">
                                                <img class="card-img-top" 
                                                src="<?= htmlspecialchars($card['media']) ?>" alt="<?= htmlspecialchars($card['title']) ?>">
                                            </div>
                                        <?php else: ?>
                                            <div class="d-flex align-items-center justify-content-center bg-light" style="height: 160px;">
                                                No image
                                            </div>
                                        <?php endif; ?>
                                        </div>

                                        <div class="card-body">
                                            <span class="post-author">
                                                By <?=  htmlspecialchars($card['author_name'] ?? '') ?> | <?= date('d M Y', strtotime($card['published_on'])) ?>
                                            </span><br>

                                            <h3 class="post-title h5 mt-2">
                                                <?= htmlspecialchars($card['title']) ?>
                                            </h3>

                                            <p class="excerpt card-text">
                                                <?=  htmlspecialchars($card['excerpt'] ?? '') ?>
                                            </p>
                                            
                                            <a class="readme" href="post_details.php?id=<?= (int)$card['post_id'] ?>">
                                                Read more
                                            </a>
                                        </div>
                                    </article>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        </section>
                    <?php endif; ?>
                </div>
                <!-- see more link, takes you to the posts_categories list -->
                <div style="text-align:center; margin-top:20px;">
                    <a href="post_categories.php" class="see-more-btn">
                        See More Posts &rarr;
                    </a>
                </div>
                    
            </div>
            <br>

        </main>


        <footer class="footer">ROBOAI Blog 2026 | Home | <a href="about_us.html">About</a> | <a href="contact.php">Contact</a> |</footer>

        <script>
            let slideIndex = 1;
            showSlides(slideIndex);

            function plusSlides(n) {
                showSlides(slideIndex += n);
            }

            function currentslide(n) {
                showSlides(slideIndex = n);
            }

            function showSlides(n) {
                const slides = document.getElementsByClassName("slides");
                const dots   = document.getElementsByClassName("dot");
                const track = document.getElementById("slidesTrack");

                if (slides.length === 0 || !track) return;

                if (n > slides.length) slideIndex = 1;
                if (n < 1)             slideIndex = slides.length;

                for (let i = 0; i < dots.length; i++)
                    dots[i].className = dots[i].className.replace(" active", "");

                track.style.transform = "translateX(" + (-(slideIndex - 1) * 100) + "%)";
                if (dots.length > 0)
                    dots[slideIndex - 1].className += " active";
 
            }
            //auto slide every 5 seconds
            const box = document.querySelector('.slideshow-container');
            let timer = setInterval(() => plusSlides(1), 5000);
            if (box) {
                box.addEventListener('mouseenter', () => clearInterval(timer));
                box.addEventListener('mouseleave', () => {
                    timer = setInterval(() => plusSlides(1), 5000);
                });
            }
        </script>
    </body>
</html>
