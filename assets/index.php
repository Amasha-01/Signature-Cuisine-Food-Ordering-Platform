<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>signature cuisine</title>
        <meta name="title" content="signature cuisine">
        <meta name="description" content="signature cuisine">

        <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">
        

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;700&family=Forum&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="./assets/css/style.css">
        <link rel="stylesheet" href="./assets/php/register.php">

        <link rel="preload" as="image" href="./assets/images/hero-slider-1.jpg">
        <link rel="preload" as="image" href="./assets/images/hero-slider-2.jpg">
        <link rel="preload" as="image" href="./assets/images/hero-slider-3.jpg">

        

        

    </head>

    <body>

    <?php
        include(" register.php ");
        ?>

        <div class="preload" data-preaload>
            <div class="circle"></div>
            <p class="text">signature cuisine</p>
        </div>


        <div class="topbar">
            <div class="container"> 
                <address class="topbar-item">
                    <div class="icon">
                        <ion-icon name="location-outline" aria-hidden="true"></ion-icon>
                    </div>

                    <span class="span">
                        Flower road, colombo
                    </span>
                </address>

                <div class="separator"></div>

                <div class="topbar-item item-2">
                    <div class="icon">
                        <ion-icon name="time-outline" aria-hidden="true"></ion-icon>
                    </div>

                    <span class="span">Daily : 8.00 am to 10.00 pm</span>
                </div>

                <a href="tel:+11234567890" class="topbar-item">
                    <div class="icon">
                        <ion-icon name="call-outline" aria-hidden="true"></ion-icon>
                    </div>

                    <span class="span">+1 123 456 7890</span>
                </a>

                <div class="separator"></div>

                <a href="mailto:booking@restaurant.com" class="topbar-item">
                    <div class="icon">
                        <ion-icon name="mail-outline" aria-hidden="true"></ion-icon>
                    </div>

                    <span class="span">booking@restaurant.com</span>
                </a>
            </div>
        </div>


        <header class="header" data-header>
            <div class="container">

                <a href="#" class="logo">
                    <img src="./assets/images/logo.svg" width="160" height="50" alt="signature cuisine-Home">
                </a>

                <nav class="navbar" data-navbar>
                    <button class="close-btn" aria-label="close menu" data-nav-toggler>
                        <ion-icon name="close-outline" aria-hidden="true"></ion-icon>
                    </button>

                    <a href="#" class="logo">
                        <img src="./assets/images/logo.svg" width="160" height="50" alt="signature cuisine-Home">
                    </a>

                    <ul class="navbar-list">

                        <li class="navbar-item">
                            <a href="#home" class="navbar-link hover-underline">
                                <div class="separator"></div>

                                <span class="span">Home</span>
                            </a>
                        </li>

                        <li class="navbar-item">
                            <a href="#menu" class="navbar-link hover-underline">
                                <div class="separator"></div>

                                <span class="span">Menus</span>
                            </a>
                        </li>

                        <li class="navbar-item">
                            <a href="#About" class="navbar-link hover-underline">
                                <div class="separator"></div>

                                <span class="span">About Us</span>
                            </a>
                        </li>

                        <li class="navbar-item">
                            <a href="#" class="navbar-link hover-underline">
                                <div class="separator"></div>

                                <span class="span">Our Chefs</span>
                            </a>
                        </li>

                        <li class="navbar-item">
                            <a href="#Contact" class="navbar-link hover-underline">
                                <div class="separator"></div>

                                <span class="span">Contact</span>
                            </a>
                        </li>

                        <li class="navbar-item">
                            <a href="C:\Users\Amasha Jayawardhane\OneDrive\Desktop\Starter file - Grilli\Grilli\assets\php" class="navbar-link hover-underline">
                                <div class="separator"></div>

                                <span class="span">login</span>
                            </a>
                            
                        </li>

                        
                        

                        
                    </ul>
                    <div class="text-center">
                        <p class="headline-1 navbar-title">Visit Us</p>

                        <address class="body-4">
                            Restaurant St, Delicious City,<br>
                            London 9578, UK
                        </address>

                        <p class="body-4 navbar-text">Open: 9.30 am - 2.30pm</p>

                        <a href="mailto:booking@grilli.com" class="body-4 sidebar-link">booking@grilli.com</a>

                        <div class="separator"></div>

                        <p class="contact-label">Booking Request</p>

                        <a href="tel:+88123123456" class="body-1 contact-number hover-underline">+88-123-123456</a>

                        

                        
                    </div>
                </nav>

                <a href="#" class="btn btn-secondary">
                    <span class="text text-1">Find A Table</span>

                    <span class="text text-2" aria-hidden="true">Find A Table</span>
                </a>

                <button class="nav-open-btn" aria-label="open menu" data-nav-toggler>
                    <span class="line line-1"></span>
                    <span class="line line-2"></span>
                    <span class="line line-3"></span>
                </button>

                <div class="overlay" data-nav-toggler data-overlay></div>
            </div>
        </header>

        <main>
            <article>


                <section class="hero text-center" aria-label="home" id="home">
                    <ul class="hero-slider" data-hero-slider>
                        <li class="slider-item active" data-hero-slider-item>
                            <div class="slider-bg">
                                <img src="./assets/images/hero-slider-1.jpg" width="1880" height="950" alt="" class="img-cover">
                            </div>

                            <p class="label-2 section-subtitle slider-reveal">Tradational & Hygine</p>

                            <h1 class="display-1 hero-title slider-reveal">
                                For the love of <br>
                                delicious food
                            </h1>

                            <p class="body-2 hero-text slider-reveal">
                                Come with family & feel the joy of mouthwatering food
                            </p>

                            <a href="#" class="btn btn-primary slider-reveal">
                                <span class="text text-1">View Our Menu</span>

                                <span class="text text-2" aria-hidden="true">View Our Menu</span>
                            </a>
                        </li>

                        <li class="slider-item" data-hero-slider-item>
                            <div class="slider-bg">
                                <img src="./assets/images/hero-slider-2.jpg" width="1880" height="950" alt="" class="img-cover">
                            </div>

                            <p class="label-2 section-subtitle slider-reveal">delightful experience</p>

                            <h1 class="display-1 hero-title slider-reveal">
                                Flavors Inspired by <br>
                                the Seasons
                            </h1>

                            <p class="body-2 hero-text slider-reveal">
                                Come with family & feel the joy of mouthwatering food
                            </p>

                            <a href="#" class="btn btn-primary slider-reveal">
                                <span class="text text-1">View Our Menu</span>

                                <span class="text text-2" aria-hidden="true">View Our Menu</span>
                            </a>
                        </li>

                        <li class="slider-item" data-hero-slider-item>
                            <div class="slider-bg">
                                <img src="./assets/images/hero-slider-3.jpg" width="1880" height="950" alt="" class="img-cover">
                            </div>

                            <p class="label-2 section-subtitle slider-reveal">amazing & delicious</p>

                            <h1 class="display-1 hero-title slider-reveal">
                                Where every flavor <br>
                                tells a story
                            </h1>

                            <p class="body-2 hero-text slider-reveal">
                                Come with family & feel the joy of mouthwatering food
                            </p>

                            <a href="#" class="btn btn-primary slider-reveal">
                                <span class="text text-1">View Our Menu</span>

                                <span class="text text-2" aria-hidden="true">View Our Menu</span>
                            </a>
                        </li>
                    </ul>

                    <button class="slider-btn prev" aria-label="slide to previous" data-prev-btn>
                        <ion-icon name="chevron-back"></ion-icon>
                    </button>

                    <button class="slider-btn next" aria-label="slide to next" data-next-btn>
                        <ion-icon name="chevron-forward"></ion-icon>
                    </button>

                    <a href="#" class="hero-btn has-after">
                        <img src="./assets/images/hero-icon.png" width="48" height="48" alt="booking icon">

                        <span class="label-2 text-center span">Book A Table</span>
                    </a>



    
                </section>

                <section class="section service bg-black-10 text-center" aria-label="service">
                    <div class="container">

                        <p class="section-subtitle label-2">Flavors For Royalty</p>

                        <h2 class="headline-1 section-title">We Offer Top Notch</h2>

                        <p class="section-text">
                            Lorem Ipsum is simply dummy text of the printing and typesetting
                             industry lorem Ipsum has been the industrys standard dummy text ever.
                        </p>

                        <ul class="grid-list">

                            <li>
                                <div class="service-card">
                                    <a href="#" class="has-before hover:shine">
                                        <figure class="card-banner img-holder" style="--width: 285; --height: 336;">
                                         <img src="./assets/images/service-1.jpg" width="285" height="336" loading="lazy" alt="Breakfast" class="img-cover">
                                        </figure>
                                    </a>

                                    <div class="card-content">
                                        <h3 class="title-4 card-title">
                                            <a href="#">Breakfast</a>
                                        </h3>

                                        <a href="#" class="btn-text hover-underline label-2">View Menu</a>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="service-card">
                                    <a href="#" class="has-before hover:shine">
                                        <figure class="card-banner img-holder" style="--width: 285; --height: 336;">
                                         <img src="./assets/images/service-2.jpg" width="285" height="336" loading="lazy" alt="Appetizers" class="img-cover">
                                        </figure>
                                    </a>

                                    <div class="card-content">
                                        <h3 class="title-4 card-title">
                                            <a href="#">Appetizers</a>
                                        </h3>

                                        <a href="#" class="btn-text hover-underline label-2">View Menu</a>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="service-card">
                                    <a href="#" class="has-before hover:shine">
                                        <figure class="card-banner img-holder" style="--width: 285; --height: 336;">
                                         <img src="./assets/images/service-3.jpg" width="285" height="336" loading="lazy" alt="Drinks" class="img-cover">
                                        </figure>
                                    </a>

                                    <div class="card-content">
                                        <h3 class="title-4 card-title">
                                            <a href="#">Drinks</a>
                                        </h3>

                                        <a href="#" class="btn-text hover-underline label-2">View Menu</a>
                                    </div>
                                </div>
                            </li>
                        </ul>

                        <img src="./assets/images/shape-1.png" width="246" height="412" loading="lazy" alt="shape" class="shape shape-1 move-anim">
                        <img src="./assets/images/shape-2.png" width="343" height="345" loading="lazy" alt="shape" class="shape shape-2 move-anim">

                    </div>
                </section>


                <section class="section about text-center" aria-labelledby="about-label" id="about">
                    <div class="container">
                        <div class="about-content">

                            <p class="label-2 section-subtitle" id="about-label">Our Story</p>

                            <h2 class="headline-1 section-title">Every Flavor Tells a Story</h2>

                            <p class="section-text">“Signature cuisine” is a popular restaurant chain located in many cities in Sri Lanka. It has long been one of Sri Lanka’s favourite places for a lovely meal, in a friendly home-away-from-home ambience. Started over a 33 years ago, Signature cuisine quickly gained a reputation as an unpretentious, welcoming restaurant– a place where you could relax.
                                The menu is highly varied, ranging as it does from wraps to pastas, from rottis to melts, from burgers and sandwiches to waffles, from soups to salads - you can just about have it all.The beverage selection offers milk shakes, fresh fruit juices, frappes and frappucinos, teas and, of course, a range of delectable choice of coffee. Our delicious desserts - all of which are 
                                meant to tempt the untemptable into mouth-watering indulgence. Come and experience the charm of signature cuisine. <br>
                                we’ll give you a reason to smile.
                            </p>

                            <div class="contact-label">Book Through Call</div>

                            <a href="tel:+804001234567" class="body-1 contact-number hover-underline">+80 (400) 123 4567</a>

                            <a href="#" class="btn btn-primary">
                                <span class="text text-1">Read More</span>

                                <span class="text text-2" aria-hidden="true">Read More</span>
                            </a>
                        </div>

                        <figure class="about-banner">
                            <img src="./assets/images/about-banner1.jpg" width="570" height="570" loading="lazy" alt="about banner"
                            class="w-100" data-parallax-item data-parallax-speed="1">

                            <div class="abs-img abs-img-1 has-before" data-parallax-item data-parallax-speed="1.75">
                                <img src="./assets/images/about-abs-image1.jpg" width="285" height="285" loading="lazy" alt=""
                                class="w-100">
                            </div>

                            <div class="abs-img abs-img-2 has-before">
                                <img src="./assets/images/badgeA.png" width="100" height="100" loading="lazy" alt="">
                            </div>

                            <img src="./assets/images/shape-3A.png" width="197" height="194" loading="lazy" alt="" class="shape">




                        </figure>
                    </div>
                </section>


                <section class="special-dish text-center" aria-labelledby="dish-label">

                    <div class="special-dish-banner">
                        <img src="./assets/images/special-dish-banner1.jpg" width="940" height="900" loading="lazy" alt="special dish"
                        class="img-cover">
                    </div>

                    <div class="special-dish-content bg-black-10">
                        <div class="container">

                            <img src="./assets/images/badge-1.png" width="28" height="41" loading="lazy" alt="badge"
                            class="abs-img">

                            <p class="section-subtitle label-2">Special Dish</p>

                            <h2 class="headline-1 section-title">Blue Crab Meatballs and Spaghetti</h2>

                            <p class="section-text">
                               This is a  seafood-centric Italian menu that incorporated some outstanding mid-Atlantic catch. A standout of our
                               selections was the spaghetti and meatballs that seemed pretty standard upon first look, but were actually generous 
                               lumps of blue crab formed together and disguised to look like your garden variety meatball.
                            </p>

                            <div class="wrapper">
                                <del class="del body-3">Rs.4500.00</del>

                                <span class="span body-1">Rs.3800.00</span>
                            </div>

                            <a href="#" class="btn btn-primary">
                                <span class="text text-1">View All Menu</span>

                                <span class="text text-2" aria-hidden="true">View All Menu</span>
                            </a>
                        </div>
                    </div>

                    <img src="./assets/images/shape-4.png" width="179" height="358" loading="lazy" alt="" 
                    class="shape shape-1">

                    <img src="./assets/images/shape-9.png" width="350" height="462" loading="lazy" alt="" 
                    class="shape shape-2">
                </section>

                <section class="section-menu" aria-label="menu-label" id="menu">
                    <div class="container">

                        <p class="section-subtitle text-center label-2">Special Selection</p>

                        <h2 class="headline-1 section-title text-center">Our Delicious Menu</h2>

                        <ul class="grid-list">
                            <li>
                                <div class="menu-card hover:card">

                                    <figure class="card-banner img-holder" style="--width:100; --height: 100;">
                                      <img src="./assets/images/menu-1A.png" width="100" height="100" loading="lazy" alt="Red Sauce Pasta"
                                      class="img-cover">
                                    </figure>

                                    <div>

                                        <div class="title-wrapper">
                                            <h3 class="title-3">
                                                <a href="#" class="card-title">Red Sauce Pasta</a>
                                            </h3>
        
                                            <span class="span title-2">Rs.1950</span>
                                        </div>

                                        <p class="card-text label-1">olive oil,red onion,garlic cloves,crushed tomatoes and oregano</p>



                                    </div>
                                </div>

                                

                                
                            </li>

                            <li>
                                <div class="menu-card hover:card">

                                    <figure class="card-banner img-holder" style="--width:100; --height: 100;">
                                      <img src="./assets/images/menu-2A.png" width="100" height="100" loading="lazy" alt="Fresh Tomato Soup"
                                      class="img-cover">
                                    </figure>

                                    <div>

                                        <div class="title-wrapper">
                                            <h3 class="title-3">
                                                <a href="#" class="card-title">Fresh Tomato Soup</a>
                                            </h3>
        
                                            <span class="span title-2">Rs.550</span>
                                        </div>

                                        <p class="card-text label-1">ripe tomatoes,celery stick,olive oil,squirts of tomato purée and bay leaves. </p>



                                    </div>
                                </div>

                                

                                
                            </li>

                            
                            <li>
                                <div class="menu-card hover:card">

                                    <figure class="card-banner img-holder" style="--width:100; --height: 100;">
                                      <img src="./assets/images/menu-3A.png" width="100" height="100" loading="lazy" alt="Greek salad with vinaigrette dressing topped with grilled chicken souvlaki"
                                      class="img-cover">
                                    </figure>

                                    <div>

                                        <div class="title-wrapper">
                                            <h3 class="title-3">
                                                <a href="#" class="card-title">Greek salad with vinaigrette dressing topped with grilled chicken souvlaki</a>
                                            </h3>
        
                                            <span class="span title-2">Rs.490</span>
                                        </div>

                                        <p class="card-text label-1">chicken, Garlic,Lemon juice, Oregano,lettuce,Cucumber and  Tomato. </p>



                                    </div>
                                </div>

                                

                                
                            </li>

                            <li>
                                <div class="menu-card hover:card">

                                    <figure class="card-banner img-holder" style="--width:100; --height: 100;">
                                      <img src="./assets/images/menu-4A.png" width="100" height="100" loading="lazy" alt=" paneer sandwich"
                                      class="img-cover">
                                    </figure>

                                    <div>

                                        <div class="title-wrapper">
                                            <h3 class="title-3">
                                                <a href="#" class="card-title">paneer sandwich</a>
                                            </h3>

                                            <span class="badge label-1">New</span>
        
                                            <span class="span title-2">Rs.620</span>
                                        </div>

                                        <p class="card-text label-1">paneer/cottage cheese, carrot, capsicum, corn and coriander</p>



                                    </div>
                                </div>

                                

                                
                            </li>

                            <li>
                                <div class="menu-card hover:card">

                                    <figure class="card-banner img-holder" style="--width:100; --height: 100;">
                                      <img src="./assets/images/menu-5A.png" width="100" height="100" loading="lazy" alt="cheese Burger"
                                      class="img-cover">
                                    </figure>

                                    <div>

                                        <div class="title-wrapper">
                                            <h3 class="title-3">
                                                <a href="#" class="card-title">cheese Burger</a>
                                            </h3>
        
                                            <span class="span title-2">Rs.890</span>
                                        </div>

                                        <p class="card-text label-1">ground beef, cheese, tomato and lettuce</p>



                                    </div>
                                </div>

                                

                                
                            </li>

                            <li>
                                <div class="menu-card hover:card">

                                    <figure class="card-banner img-holder" style="--width:100; --height: 100;">
                                      <img src="./assets/images/menu-6A.png" width="100" height="100" loading="lazy" alt="Chicken Alfredo pizza"
                                      class="img-cover">
                                    </figure>

                                    <div>

                                        <div class="title-wrapper">
                                            <h3 class="title-3">
                                                <a href="#" class="card-title">Chicken Alfredo pizza</a>
                                            </h3>
        
                                            <span class="span title-2">Rs.1590</span>
                                        </div>

                                        <p class="card-text label-1">Butter, Garlic, Onion, Grilled shredded chicken, Heavy cream, Milk, Parmesan, Mozzarella, Olive oil, Ground black pepper or white pepper and Green Onions</p>



                                    </div>
                                </div>

                                

                                
                            </li>


                        </ul>

                        <a href="#" class="btn btn-primary">
                            <span class="text text-1">View All Menu</span>

                            <span class="text text-2" aria-hidden="true">View All Menu</span>
                        </a>

                        <img src="./assets/images/shape-5.png" width="920" height="1035" loading="lazy" alt="shape"
                        class="shape shape-2 move-anim">

                        <img src="./assets/images/shape-6.png" width="340" height="343" loading="lazy" alt="shape"
                        class="shape shape-3 move-anim">

                    </div>
                </section>


                <section class="section testi text-center has-bg-image" style="background-image: url('./assets/images/testimonial-bg.jpg');" aria-label="testimonials" >
                   <div class="container">
                    <div class="quote"></div>

                    <p class="headline-2 testi-text">
                        The absolute best red sauce. Whether on Pizza or Pasta, it’s honestly delicious. Portions are huge and the staff is extremely friendly and courteous.
                    </p>

                    <div class="wrapper">
                        <div class="separator"></div>
                        <div class="separator"></div>
                        <div class="separator"></div>

                    </div>

                    <div class="profile">
                        <img src="./assets/images/testi-avatar1.png" width="100" height="100" loading="lazy" alt="tamal fernando"
                        class="img">

                        <p class="label-2 profile-name">tamal fernando</p>

                    </div>
                   </div>
                </section>

                
            </article>
        </main>



        <script src="./assets/js/script.js"></script>

        <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
        <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

        
    </body>

</html>