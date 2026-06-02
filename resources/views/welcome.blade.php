<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Princess Crown Collection</title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            background: linear-gradient(135deg,#ffd6e8,#ffb3d9,#ff99cc);
            color:white;
            overflow-x:hidden;
        }

        /* ================= NAVBAR ================= */

        nav{
            width:100%;
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:20px 8%;
            background:rgba(255,255,255,0.15);
            backdrop-filter:blur(10px);
            position:sticky;
            top:0;
            z-index:1000;
            box-shadow:0 5px 20px rgba(0,0,0,0.1);
        }

        .logo{
            font-size:28px;
            font-weight:700;
        }

        .logo i{
            color:gold;
            margin-right:8px;
        }

        nav ul{
            display:flex;
            list-style:none;
            gap:30px;
        }

        nav ul li a{
            text-decoration:none;
            color:white;
            font-weight:500;
            transition:0.3s;
        }

        nav ul li a:hover{
            color:#ffe066;
        }

        /* ================= HERO SECTION ================= */

        .hero{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            text-align:center;
            padding:40px;
            position:relative;
            overflow:hidden;
        }

        .hero-content{
            max-width:800px;
            z-index:2;
        }

        .hero h1{
            font-size:75px;
            margin-bottom:20px;
            text-shadow:0 0 20px rgba(255,255,255,0.8);
        }

        .hero p{
            font-size:20px;
            margin-bottom:35px;
            color:#fff5fa;
        }

        .hero button{
            padding:16px 40px;
            border:none;
            border-radius:40px;
            background:white;
            color:#ff4fa3;
            font-size:18px;
            font-weight:bold;
            cursor:pointer;
            transition:0.4s;
        }

        .hero button:hover{
            background:#ff4fa3;
            color:white;
            transform:scale(1.08);
        }

        /* Floating Background */

        .circle{
            position:absolute;
            border-radius:50%;
            background:rgba(255,255,255,0.2);
            animation:float 7s infinite ease-in-out;
        }

        .circle1{
            width:220px;
            height:220px;
            top:10%;
            left:5%;
        }

        .circle2{
            width:320px;
            height:320px;
            bottom:10%;
            right:5%;
            animation-delay:2s;
        }

        .circle3{
            width:120px;
            height:120px;
            top:70%;
            left:15%;
            animation-delay:4s;
        }

        @keyframes float{
            0%{
                transform:translateY(0px);
            }

            50%{
                transform:translateY(-20px);
            }

            100%{
                transform:translateY(0px);
            }
        }

        /* ================= ICON CARDS ================= */

        .icons-section{
            padding:90px 8%;
        }

        .section-title{
            text-align:center;
            margin-bottom:60px;
        }

        .section-title h2{
            font-size:50px;
            margin-bottom:10px;
        }

        .section-title p{
            color:#fff5fa;
        }

        .icon-container{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
            gap:30px;
        }

        .card{
            background:rgba(255,255,255,0.18);
            border-radius:25px;
            padding:35px 25px;
            text-align:center;
            backdrop-filter:blur(12px);
            transition:0.4s;
            box-shadow:0 10px 25px rgba(0,0,0,0.1);
        }

        .card:hover{
            transform:translateY(-12px) scale(1.03);
            background:rgba(255,255,255,0.28);
        }

        .card i{
            font-size:60px;
            margin-bottom:18px;
            text-shadow:0 0 15px hotpink;
        }

        .card h3{
            font-size:24px;
            margin-bottom:10px;
        }

        .card p{
            font-size:14px;
            color:#fff5fa;
        }

        /* ================= GALLERY ================= */

        .gallery{
            padding:80px 8%;
        }

        .gallery-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:20px;
        }

        .gallery-box{
            overflow:hidden;
            border-radius:20px;
            position:relative;
        }

        .gallery-box img{
            width:100%;
            height:300px;
            object-fit:cover;
            transition:0.5s;
        }

        .gallery-box:hover img{
            transform:scale(1.1);
        }

        /* ================= TESTIMONIALS ================= */

        .testimonials{
            padding:80px 8%;
        }

        .testimonial-container{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
            gap:25px;
        }

        .testimonial{
            background:rgba(255,255,255,0.18);
            padding:30px;
            border-radius:20px;
            backdrop-filter:blur(10px);
        }

        .testimonial i{
            color:gold;
            margin-bottom:15px;
        }

        .testimonial p{
            color:#fff5fa;
            margin-bottom:15px;
        }

        .testimonial h4{
            color:white;
        }

        /* ================= CONTACT ================= */

        .contact{
            padding:90px 8%;
            text-align:center;
        }

        .social-icons{
            margin-top:30px;
        }

        .social-icons i{
            font-size:30px;
            margin:15px;
            padding:18px;
            border-radius:50%;
            background:rgba(255,255,255,0.2);
            transition:0.4s;
            cursor:pointer;
        }

        .social-icons i:hover{
            background:white;
            color:#ff4fa3;
            transform:translateY(-8px);
        }

        /* ================= FOOTER ================= */

        footer{
            background:rgba(255,255,255,0.15);
            text-align:center;
            padding:25px;
            margin-top:40px;
        }

        /* ================= RESPONSIVE ================= */

        @media(max-width:768px){

            .hero h1{
                font-size:50px;
            }

            nav{
                flex-direction:column;
                gap:15px;
            }

            nav ul{
                flex-wrap:wrap;
                justify-content:center;
            }

        }

    </style>

</head>

<body>

    <!-- NAVBAR -->

    <nav>

        <div class="logo">
            <i class="fa-solid fa-crown"></i> Princess Palace
        </div>

        <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#">Icons</a></li>
            <li><a href="#">Gallery</a></li>
            <li><a href="#">Reviews</a></li>
            <li><a href="#">Contact</a></li>
        </ul>

    </nav>

    <!-- HERO SECTION -->

    <section class="hero">

        <div class="circle circle1"></div>
        <div class="circle circle2"></div>
        <div class="circle circle3"></div>

        <div class="hero-content">

            <h1>
                <i class="fa-solid fa-crown"></i>
                Pink Royal Palace
            </h1>

            <p>
                Elegant and aesthetic webpage showcasing Font Awesome icons
                with a luxurious princess-inspired design.
            </p>

            <button>Explore Collection</button>

        </div>

    </section>

    <!-- ICONS -->

    <section class="icons-section">

        <div class="section-title">
            <h2>Royal Icon Collection</h2>
            <p>Beautiful icons designed with elegance and creativity ✨</p>
        </div>

        <div class="icon-container">

            <div class="card">
                <i class="fa-solid fa-crown"></i>
                <h3>Crown</h3>
                <p>Symbol of royalty and leadership.</p>
            </div>

            <div class="card">
                <i class="fa-solid fa-heart"></i>
                <h3>Love</h3>
                <p>Represents care and affection.</p>
            </div>

            <div class="card">
                <i class="fa-solid fa-gem"></i>
                <h3>Diamond</h3>
                <p>Luxury jewels and royal beauty.</p>
            </div>

            <div class="card">
                <i class="fa-solid fa-camera"></i>
                <h3>Photography</h3>
                <p>Capture magical memories.</p>
            </div>

            <div class="card">
                <i class="fa-solid fa-star"></i>
                <h3>Star</h3>
                <p>Shining symbol of greatness.</p>
            </div>

            <div class="card">
                <i class="fa-solid fa-music"></i>
                <h3>Music</h3>
                <p>Elegant palace melodies.</p>
            </div>

            <div class="card">
                <i class="fa-solid fa-cake-candles"></i>
                <h3>Celebration</h3>
                <p>Royal birthday celebrations.</p>
            </div>

            <div class="card">
                <i class="fa-solid fa-bell"></i>
                <h3>Notification</h3>
                <p>Kingdom announcements.</p>
            </div>

            <div class="card">
                <i class="fa-solid fa-wand-magic-sparkles"></i>
                <h3>Magic</h3>
                <p>Magical sparkling atmosphere.</p>
            </div>

            <div class="card">
                <i class="fa-solid fa-globe"></i>
                <h3>World</h3>
                <p>Connecting royal kingdoms.</p>
            </div>

        </div>

    </section>

    <!-- GALLERY -->

    <section class="gallery">

        <div class="section-title">
            <h2>Royal Gallery</h2>
            <p>Beautiful princess-inspired images 💖</p>
        </div>

        <div class="gallery-grid">

            <div class="gallery-box">
                <img src="https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?q=80&w=1200&auto=format&fit=crop">
            </div>

            <div class="gallery-box">
                <img src="https://images.unsplash.com/photo-1521572267360-ee0c2909d518?q=80&w=1200&auto=format&fit=crop">
            </div>

            <div class="gallery-box">
                <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?q=80&w=1200&auto=format&fit=crop">
            </div>

            <div class="gallery-box">
                <img src="https://images.unsplash.com/photo-1496747611176-843222e1e57c?q=80&w=1200&auto=format&fit=crop">
            </div>

        </div>

    </section>

    <!-- TESTIMONIALS -->

    <section class="testimonials">

        <div class="section-title">
            <h2>Princess Reviews</h2>
            <p>What people say about the royal collection 👑</p>
        </div>

        <div class="testimonial-container">

            <div class="testimonial">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>

                <p>
                    "This webpage is so elegant and aesthetic!
                    The pink design feels magical."
                </p>

                <h4>- Sophia</h4>
            </div>

            <div class="testimonial">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>

                <p>
                    "I love the animations and royal theme.
                    It looks like a real modern website."
                </p>

                <h4>- Isabella</h4>
            </div>

            <div class="testimonial">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>

                <p>
                    "The glassmorphism design and icons are
                    absolutely beautiful."
                </p>

                <h4>- Charlotte</h4>
            </div>

        </div>

    </section>

    <!-- CONTACT -->

    <section class="contact">

        <div class="section-title">
            <h2>Contact The Palace</h2>
            <p>Follow our royal social media accounts ✨</p>
        </div>

        <div class="social-icons">

            <i class="fa-brands fa-facebook-f"></i>
            <i class="fa-brands fa-instagram"></i>
            <i class="fa-brands fa-twitter"></i>
            <i class="fa-brands fa-youtube"></i>
            <i class="fa-brands fa-tiktok"></i>

        </div>

    </section>

    <!-- FOOTER -->

    <footer>
        © 2026 Princess Crown Collection | HTML • CSS • Font Awesome 💖
    </footer>

</body>
</html>