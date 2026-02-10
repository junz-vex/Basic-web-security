<?php 
session_start();
include('db_connection.php'); 


if(!isset($_SESSION['username'])){
    header('Location: ../html/login.html');

}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mangatype.com</title>
    <link rel="stylesheet" href="../product/plant1.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    

    

</head>
<body>

    <section>
        <nav>
            <div class="logo">
                <img src="../images/not.png" alt="">
            </div>

            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#About">About</a></li>
                <li><a href="#Popular Manga">Popular Manga</a></li>
                <li><a href="#Latest Update">Latest Update</a></li>
               
            </ul>

        <div class="social-icon">
            <i class='bx bx-search-alt-2'></i>
            <input type="text" class="search-box" id="searchBox" placeholder="Search..." oninput="performSearch()">
        </div>

            <ul>
                
                
                <li><a href="../php/logout.php">Log Out</a></li>
                <li><a href="../html/profile.php">Profile</a></li>
               


            </ul>

        </nav>

        <div class="main">
            <div class="main-tag">
                <h1>WELCOME TO <br><span>MANGA STORE</span></h1>
                <p>
                    Lorem ipsum dolor sit, amet consectetur adipisicing elit. Impedit voluptates corporis, similique eveniet in laboriosam, atque pariatur dolore numquam quas earum eum non quidem voluptas, ullam maxime? Accusamus, sequi natus.
                </p>
                <a href="" class="main-btn">Learn More</a>
            </div>

            <div class="main-img">
                <img src="../images/M1.jpg" alt="">
                <img src="../images/m2.webp" alt="">
                <img src="../images/m3.jpg" alt="">
                <img src="../images/m7.webp" alt="">
            </div>
        </div>
    </section>

    <div class="sevices">
        <div class="services-box">
            <div class="services-card">
                <i class='bx bxs-car'></i>
                <h3>Fast Delivery</h3>
                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                </p>
            </div>

            <div class="services-card">
                <i class='bx bx-headphone' ></i>
                <h3>24 x 7 Services</h3>
                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                </p>
            </div>

            <div class="services-card">
                <i class='bx bxs-purchase-tag-alt' ></i>
                <h3>Best Deal</h3>
                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                </p>
            </div>

            <div class="services-card">
                <i class='bx bxs-lock-alt' ></i>
                <h3>Secure Payment</h3>
                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                </p>
            </div>

        </div>
    </div>

    <div class="about">
        <div class="about-image">
            <img src="../images/sos.jpg" width="300px" height="550px">
        </div>
        <div class="about-tag">
            <h1>About Us</h1>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ea voluptas unde, aliquam architecto ut officiis eveniet molestiae harum facere quam perferendis beatae dolorem dolores fugit doloremque atque quae quas corporis.</p>
            <a href="" class="about-btn">Learn More</a>
        </div>
    </div>
    <div class="featured-books">
        <h1>Popular Manga</h1>
        <div class="featured-book-box">
            <div class="featured-book-card">
                <div class="featured-book-img">
                    <img src="../images/M1.jpg" alt="">
                </div>

                <div class="featured-book-tag">
                    <h2 class="writer">	Solo Leveling</h2>
                    <p class="categories">
                    Adventure - Fantasy- Webtoons

                    </p>
                    <p class="book-price">$25.50 <sub><del>$28.60</del></sub></p>
                    <a href="../HTML/login.html" class="f-btn">Read More</a>
                </div>
            </div>

            <div class="featured-book-card">
                <div class="featured-book-img">
                    <img src="../images/M1.jpg" alt="">
                </div>

                <div class="featured-book-tag">
                    <h2 class="writer">	Solo Leveling</h2>
                    <p class="categories">
                    Adventure - Fantasy- Webtoons

                    </p>
                    <p class="book-price">$25.50 <sub><del>$28.60</del></sub></p>
                    <a href="../HTML/login.html" class="f-btn">Read More</a>
                </div>
            </div>

            <div class="featured-book-card">
                <div class="featured-book-img">
                    <img src="../images/m3.jpg" alt="">
                </div>

                <div class="featured-book-tag">
                    <h2 class="writer">God Of Death</h2>
                    <p class="categories">
                        Action - Adventure - Fantasy    </p>
                    <p class="book-price">$25.50 <sub><del>$28.60</del></sub></p>
                    <a href="" class="f-btn">Read More</a>
                </div>
            </div>

            <div class="featured-book-card">
                <div class="featured-book-img">
                    <img src="../images/m6.webp" alt="">
                </div>

                <div class="featured-book-tag">
                    <h2 class="writer">Eternal Club</h2>
                    <p class="categories">
                     Fantasy  - Supernatural
                    </p>
                    <p class="book-price">$25.50 <sub><del>$28.60</del></sub></p>
                    <a href="" class="f-btn">Read More</a>
                </div>
            </div>

            <div class="featured-book-card">
                <div class="featured-book-img">
                    <img src="../images/m7.webp" alt="">
                </div>

                <div class="featured-book-tag">
                    <h2 class="writer">Virus King</h2>
                    <p class="categories">
                        - Fantasy  - Supernatural</p>
                    <p class="book-price">$25.50 <sub><del>$28.60</del></sub></p>
                    <a href="" class="f-btn">Read More</a>
                </div>
            </div>

            <div class="featured-book-card">
                <div class="featured-book-img">
                    <img src="../images/m6.webp" alt="">
                </div>

                <div class="featured-book-tag">
                    <h2 class="writer">John Deo</h2>
                    <p class="categories">
                        Thriller, Honer, Romance
                    </p>
                    <p class="book-price">$25.50 <sub><del>$28.60</del></sub></p>
                    <a href="" class="f-btn">Read More</a>
                </div>
            </div>

            <div class="featured-book-card">
                <div class="featured-book-img">
                    <img src="../images/m2.webp" alt="">
                </div>

                <div class="featured-book-tag">
                    <h2 class="writer">John Deo</h2>
                    <p class="categories">
                        Thriller, Honer, Romance
                    </p>
                    <p class="book-price">$25.50 <sub><del>$28.60</del></sub></p>
                    <a href="" class="f-btn">Read More</a>
                </div>
            </div>

            <div class="featured-book-card">
                <div class="featured-book-img">
                    <img src="../images/M1.jpg" alt="">
                </div>

                <div class="featured-book-tag">
                    <h2 class="writer">John Deo</h2>
                    <p class="categories">
                        Thriller, Honer, Romance
                    </p>
                    <p class="book-price">$25.50 <sub><del>$28.60</del></sub></p>
                    <a href="" class="f-btn">Read More</a>
                </div>
            </div>

            <div class="featured-book-card">
                <div class="featured-book-img">
                    <img src="../images/M1.jpg" alt="">
                </div>

                <div class="featured-book-tag">
                    <h2 class="writer">John Deo</h2>
                    <p class="categories">
                        Thriller, Honer, Romance
                    </p>
                    <p class="book-price">$25.50 <sub><del>$28.60</del></sub></p>
                    <a href="" class="f-btn">Read More</a>
                </div>
            </div>

            <div class="featured-book-card">
                <div class="featured-book-img">
                    <img src="../images/m2.webp" alt="">
                </div>

                <div class="featured-book-tag">
                    <h2 class="writer">John Deo</h2>
                    <p class="categories">
                        Thriller, Honer, Romance
                    </p>
                    <p class="book-price">$25.50 <sub><del>$28.60</del></sub></p>
                    <a href="" class="f-btn">Read More</a>
                </div>
            </div>

            <div class="featured-book-card">
                <div class="featured-book-img">
                    <img src="../images/m3.jpg" alt="">
                </div>

                <div class="featured-book-tag">
                    <h2 class="writer">John Deo</h2>
                    <p class="categories">
                        Thriller, Honer, Romance
                    </p>
                    <p class="book-price">$25.50 <sub><del>$28.60</del></sub></p>
                    <a href="" class="f-btn">Read More</a>
                </div>
            </div>

            <div class="featured-book-card">
                <div class="featured-book-img">
                    <img src="../images/m7.webp" alt="">
                </div>

                <div class="featured-book-tag">
                    <h2 class="writer">John Deo</h2>
                    <p class="categories">
                        Thriller, Honer, Romance
                    </p>
                    <p class="book-price">$25.50 <sub><del>$28.60</del></sub></p>
                    <a href="" class="f-btn">Read More</a>
                </div>
            </div>

            <div class="featured-book-card">
                <div class="featured-book-img">
                    <img src="../images/M1.jpg" alt="">
                </div>

                <div class="featured-book-tag">
                    <h2 class="writer">John Deo</h2>
                    <p class="categories">
                        Thriller, Honer, Romance
                    </p>
                    <p class="book-price">$25.50 <sub><del>$28.60</del></sub></p>
                    <a href="" class="f-btn">Read More</a>
                </div>
            </div>

            <div class="featured-book-card">
                <div class="featured-book-img">
                    <img src="../images/m2.webp" alt="">
                </div>

                <div class="featured-book-tag">
                    <h2 class="writer">John Deo</h2>
                    <p class="categories">
                        Thriller, Honer, Romance
                    </p>
                    <p class="book-price">$25.50 <sub><del>$28.60</del></sub></p>
                    <a href="" class="f-btn">Read More</a>
                </div>
            </div>

            <div class="featured-book-card">
                <div class="featured-book-img">
                    <img src="../images/m3.jpg" alt="">
                </div>

                <div class="featured-book-tag">
                    <h2 class="writer">John Deo</h2>
                    <p class="categories">
                        Thriller, Honer, Romance
                    </p>
                    <p class="book-price">$25.50 <sub><del>$28.60</del></sub></p>
                    <a href="" class="f-btn">Read More</a>
                </div>
            </div>

        </div>
    </div>
    <div class="arrivals">
        <h1>Latest Update</h1>

        <div class="arrivals-box">
            <div class="arrivals-card">
                <div class="arrivals-image">
                    <img src="../images/m7.webp" alt="">
                </div>

                <div class="arrivals-tag">
                    <p>New Arrivals</p>
                    <div class="arrivals-icon">
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star-half' ></i>
                    </div>

                    <a href="#" class="arrivals_btn">View</a>
                </div>
            </div>

            <div class="arrivals-card">
                <div class="arrivals-image">
                    <img src="../images/M1.jpg" alt="">
                </div>

                <div class="arrivals-tag">
                    <p>New Arrivals</p>
                    <div class="arrivals-icon">
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star-half' ></i>
                    </div>

                    <a href="#" class="arrivals_btn">View</a>
                </div>
            </div>

            <div class="arrivals-card">
                <div class="arrivals-image">
                    <img src="../images/m2.webp" alt="">
                </div>

                <div class="arrivals-tag">
                    <p>New Arrivals</p>
                    <div class="arrivals-icon">
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star-half' ></i>
                    </div>

                    <a href="#" class="arrivals_btn">View</a>
                </div>
            </div>

            <div class="arrivals-card">
                <div class="arrivals-image">
                    <img src="../images/m3.jpg" alt="">
                </div>

                <div class="arrivals-tag">
                    <p>New Arrivals</p>
                    <div class="arrivals-icon">
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star-half' ></i>
                    </div>

                    <a href="#" class="arrivals_btn">View</a>
                </div>
            </div>

            <div class="arrivals-card">
                <div class="arrivals-image">
                    <img src="../images/m6.webp" alt="">
                </div>

                <div class="arrivals-tag">
                    <p>New Arrivals</p>
                    <div class="arrivals-icon">
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star-half' ></i>
                    </div>

                    <a href="#" class="arrivals_btn">View</a>
                </div>
            </div>

            <div class="arrivals-card">
                <div class="arrivals-image">
                    <img src="../images/m7.webp" alt="">
                </div>

                <div class="arrivals-tag">
                    <p>New Arrivals</p>
                    <div class="arrivals-icon">
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star-half' ></i>
                    </div>

                    <a href="#" class="arrivals_btn">View</a>
                </div>
            </div>

            <div class="arrivals-card">
                <div class="arrivals-image">
                    <img src="../images/M1.jpg" alt="">
                </div>

                <div class="arrivals-tag">
                    <p>New Arrivals</p>
                    <div class="arrivals-icon">
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star-half' ></i>
                    </div>

                    <a href="#" class="arrivals_btn">View</a>
                </div>
            </div>

            <div class="arrivals-card">
                <div class="arrivals-image">
                    <img src="../images/m2.webp" alt="">
                </div>

                <div class="arrivals-tag">
                    <p>New Arrivals</p>
                    <div class="arrivals-icon">
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star-half' ></i>
                    </div>

                    <a href="#" class="arrivals_btn">View</a>
                </div>
            </div>

        </div>
    </div>
   
    <div class="banner">
        <a href="#" class="banner_btn">Learn More</a>
        <div class="photo">
            <img src="../images/anya.jpg" width="100%" height="700px" style="margin-top: 90px;">
        </div>
    </div>
    <footer>
        <div class="footer-main">
           <div class="tag">
                <img src="../images/not.png" alt="">
                <p>
                    Lorem ipsum dolor sit, amet consectetur adipisicing elit. Pariatur, cupiditate doloribus autem sequi adipisci aliquid recusandae, cum modi nobis distinctio eligendi asperiores, voluptatem ipsum sit. Ab dolorem vitae illum tempore.
                </p>
           </div>
        
            <div class="tag">
                <h1>Quick Link</h1>
                <a href="#">Home</a>
                <a href="#">About</a>
                <a href="#">Popular Manga</a>
                <a href="#">latest Update</a>
               
            </div>

            <div class="tag">
                <h1>Contact Info</h1>
                <a href="#"><i class='bx bxs-phone'></i>+63 9661625279</a>
                <a href="#"><i class='bx bxs-phone'></i>+63 9661625299</a>
                <a href="#"><i class='bx bxs-envelope' ></i>manga.store@gmail.com</a>
            </div>

            <div class="tag">
                <h1>News Letter</h1>
                <div class="social-link">
                    <i class='bx bxl-facebook'></i>
                    <i class='bx bxl-instagram-alt' ></i>
                    <i class='bx bxl-twitter' ></i>
                    <i class='bx bxl-linkedin' ></i>
                </div>
            </div>

            <div class="tag">
                <h1>Newsletter</h1>
                <div class="search-bar">
                    <input type="text" placeholder="you email id here">
                    <button type="submit">Subscribe</button>
                </div>
            </div>
        </div>

        <p class="end">Design By <span><i class="bx bx-face"></i>Manga Doms</span></p>
        <p class="end">© 2024 Manga Doms.. <span><i class="bx bx-face"></i>All Rights Reserved</span></p>

    </footer>



    
</body>
</html>