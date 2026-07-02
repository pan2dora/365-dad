<!-- <?php  ?>
<h1>This is all about brad</h1> -->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>365Dad</title>

    <meta name="referrer" content="no-referrer">
    <!-- Open Graph (Facebook, LinkedIn, etc.) -->
    <meta property="og:title" content="365Dad | Empowering Fathers and Families">
    <meta property="og:description"
        content="365Dad connects fathers with community, mentorship, and resources to help them grow as parents and leaders.">
    <meta property="og:image" content="img/365DAD_Logo.png">
    <meta property="og:url" content="https://365dad.net/">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="365Dad">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@365Dad">
    <meta name="twitter:title" content="365Dad | Empowering Fathers and Families">
    <meta name="twitter:description" content="Mentorship, community, and support for dads everywhere.">
    <meta name="twitter:image" content="img/365DAD_Logo.png">

    <!-- LinkedIn / Pinterest / WhatsApp / General Social Sharing -->
    <meta property="og:locale" content="en_US">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="image" content="img/365DAD_Logo.png">

    <!--SEO-->
    <meta name="description"
        content="365Dad empowers fathers through community programs, mentorship, and support resources to help them build stronger families.">
    <meta name="keywords"
        content="fatherhood, mentorship, parenting, family programs, dad support, 365Dad, community organization, donate">


    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="img/favicon.ico">


    <meta http-equiv="content-type" content="text/html; charset=UTF-8"><!-- CSS -->
    <link rel="stylesheet" href="styles.css">
    <!-- <link rel="stylesheet" href="media-queries.css"> -->

    <!-- Font Awesome -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        referrerpolicy="no-referrer">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin="">
    <link href="css2.css" rel="stylesheet">

    <!-- Add Stripe.js -->
    <script src="https://js.stripe.com/v3"></script>

    <!-- JS -->
    <script defer="defer" src="scripts.js"></script>


</head>

<body>
    <!-- Header Section -->
    <header>
        <!-- Navigation  -->
        <nav class="navbar" aria-label="Main navigation">
            <!-- Logo -->
            <div>
                <a href="#hero">
                    <img class="logo-img" src="./img/365DAD_Logo.png" alt="logo">
                </a>
            </div>

            <!-- Nav Links -->
            <ul class="nav-links">
                <li><a href="#about">About Us</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#impact">Our Impact</a></li>
                <li><a href="#contact">Contact Us</a></li>
                <!-- <li class="openDonateBtn">
                    <a href="#donate" class="invisibility">Donate</a>
                </li> -->
            </ul>

            <!-- Donate Button -->
            <button class="btn-reuse visibility openDonateBtn" type="button">
                DONATE NOW
            </button>

            <!-- Hamburger Menu -->
            <button class="hamburger" aria-label="Menu" type="button">
                <span class="fa-solid fa-bars" aria-hidden="true"></span>
            </button>

        </nav>
    </header>

    <!-- Main Content -->
    <main>
        <!-- Hero Section -->
        <section id="hero">
            <article class="hero-container">
                <!-- Hero - Get Support -->
                <!-- Desktop Image -->
                <img src="./img/hero-placeholder-img.jpg" class="header-img disappear" alt="son and dad image">

                <article class="hero-overlay">
                    <article class="flex support">
                        <div class="hero-services">
                            <h1 class="title-center">
                                <span>EVERY DAY</span>
                                <span>EVERY DAD</span>
                            </h1>
                            <p>
                                Empowering fathers with the tools and support they need - 365
                                days a year.
                            </p>
                            <!-- Trigger Button for Intake Form -->
                            <button class="btn-reuse" id="openModalBtn">Get Support</button>
                        </div>

                        <!--Intake Form Modal -->
                        <div id="intakeModal" class="modal">
                            <div class="modal-content intake-modal-content"
                                style="background: #fff; color: #000; padding: 2rem; border-radius: 10px; text-align: center; max-width: 600px; margin: auto;">

                                <span class="close" id="closeModalBtn"
                                    style="float: right; font-size: 1.5rem; cursor: pointer;">×</span>

                                <div class="external-form-message" style="margin-top: 1rem;">
                                    <h2 style="margin-bottom: 1rem; font-size: 1.5rem; color: #222;">You’re Leaving Our
                                        Website</h2>
                                    <p style="margin-bottom: 1.5rem; font-size: 1rem; line-height: 1.6; color: #333;">
                                        You’re about to be directed to an external site to fill out a form.
                                        Once you’ve completed and submitted it, please close that browser tab
                                        to return to this site.
                                    </p>
                                    <button onclick="window.open('https://form.jotform.com/252957743283064', '_blank')"
                                        class="btn-reuse">
                                        Go to Form
                                    </button>
                                </div>

                            </div>
                        </div>
                    </article>
                </article>
            </article>

            <!-- Hero - Resources -->
            <article class="flex resources">
                <div class="hero-services">
                    <i class="fa-solid fa-briefcase" aria-hidden="true"></i>
                    <h2>Employment Assistance</h2>
                    <p>Resume help, job boards</p>
                </div>

                <div class="hero-services">
                    <i class="fa-solid fa-book-open" aria-hidden="true"></i>
                    <h2>Parenting Resources</h2>
                    <p>Workshops, tips, mentorship</p>
                </div>

                <div class="hero-services">
                    <i class="fa-solid fa-scale-balanced" aria-hidden="true"></i>
                    <h2>Legal Support</h2>
                    <p>Custody &amp; support navigation</p>
                </div>
            </article>

            <!-- Hero - Statistics -->
            <article class="flex statistics">
                <h2>Work, Dedication, Results</h2>
                <div class="hero-services">
                    <span><i class="fa-solid fa-user" style="color: #ffffff" aria-hidden="true"></i> 3K+</span>
                    <p>dads supported</p>
                </div>
                <div class="hero-services">
                    <span> <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i> 100+</span>
                    <p>graduation ceremonies</p>
                </div>
                <div class="hero-services">
                    <span><i class="fa-solid fa-message" aria-hidden="true"></i> 98%</span>
                    <p>reported increased confidence</p>
                </div>
            </article>

            <!-- Hero - Testimonials -->
            <article class="flex testimonial">
                <p>
                    <em>“365Dad gave me the tools to be the father I never had growing
                        up. Now my kids know they can count on me every day.”</em>
                </p>
                <p>— Program Participant</p>
            </article>
        </section>

        <!-- About Us Section-->
        <section id="about">
            <article class="flex">
                <div class="text-center">
                    <h2>About Us</h2>
                </div>
                <div class="card">
                    <img class="img-style" src="/img/X and Fellas.jpg" alt="first profile image">
                    <p>
                        365Dad was founded in 2014 with a mission to one connect, equip
                        and transform men with positive parenting practices to build
                        better families through education, support, and services. 365Dad’s
                        philosophy is grounded in theory of change. They believe and are
                        committed to providing resources and supports that equip fathers
                        to be actively engaged, then personal, academic, and social
                        emotional outcomes will be positively impacted in the lives of
                        their children.
                    </p>
                    <p>
                        365 Dad utilizes the Adult Adolescent Parenting Inventory to
                        measure impact. Aligned with the five constructs outlined above,
                        this assessment ensures that 365Dad provides relevant and
                        research-based support to fathers.
                    </p>
                </div>

                <div class="card">
                    <img class="img-style" src="./img/365Dad Brochure-edit.jpg" alt="second profile image">
                    <p>
                        In an effort to provide multidimensional supports to fathers,
                        365Dad has partnered with the following organizations:
                    </p>
                    <ul>
                        <li>Fathers Uplift</li>
                        <li>The Nurturing Fathers’ Program®</li>
                        <li>The Urban Heat Radio</li>
                        <li>City of Boston</li>
                        <li>Breakfast for Brothers</li>
                        <li>Boston Public Schools</li>
                        <li>The Lenny Zakim Fund</li>
                        <li>Sheriff Justice 4 Housing</li>
                        <li>LISC Boston</li>
                        <li>Vital Village</li>
                        <li>Boston Afterschool and Beyond</li>
                        <li>Academy of The Pacific Rim</li>
                        <li>Cathedral High School</li>
                        <li>Lexington METCO</li>
                        <li>Family Matters- South Bay Correctional Facility</li>
                        <li>Nashua Street Jail</li>
                        <li>The Osiris Group</li>
                        <li>DCF</li>
                    </ul>
                </div>
            </article>
        </section>

        <!-- Services Section -->
        <section id="services">
            <article class="flex">
                <div class="text-center">
                    <h2>Services</h2>
                </div>
                <div class="card">
                    <img class="img-style" src="./img/Daddy Daughter.jpg" alt="fathering group service image"
                        loading="lazy">
                    <h3>Fathering Group (Nurturing Fathers’ Program)</h3>
                    <p>
                        The Nurturing Fathers’ Program is a father-focused, experiential
                        learning model, which provides activities that purposefully
                        stimulate thinking and feeling, in a supportive group atmosphere,
                        thus providing the opportunity to change long-held parenting
                        attitudes and behaviors. The goal of the program is to increase
                        the proportion of children and teens growing up with involved,
                        responsible and nurturing fathers.
                    </p>
                    <p>
                        Program participants are encouraged to understand that they can
                        choose to reshape and relearn fathering, to let go of old
                        fathering practices that do not bring desired results and to adopt
                        new nurturing ones that achieve their intended goals. Each 2
                        1/2-hour weekly session addresses specified outcomes that build
                        over the 13-week duration of the program.
                    </p>
                </div>
                <div class="card">
                    <img class="img-style" src="./img/boys2mentoring.jpeg" alt="mentoring service image" loading="lazy">


                    <h3>Boys 2 MEN-toring (Youth Mentoring/Coaching)</h3>
                    <p>
                        The Boys 2 Mentoring Program is a transformative 14-week
                        initiative designed to educate and empower young men aged 13 to
                        18, guiding them on their journey to becoming strong leaders.
                        Through a combination of interactive workshops, mentorship
                        sessions, and hands-on activities, participants engage in personal
                        development focused on building confidence, enhancing
                        communication skills, and fostering a sense of responsibility.
                        Each week, the program tackles essential life skills and
                        leadership principles, encouraging young men to explore their
                        potential and develop a positive mindset. With the support of
                        dedicated mentors, boys in this program not only learn to navigate
                        the challenges of adolescence but also cultivate the values of
                        respect, integrity, and community involvement, setting the
                        foundation for a successful future.
                    </p>
                </div>
                <div class="card">
                    <img class="img-style" src="./img/young announcers.jpg" alt="young announcers service image"
                        loading="lazy">
                    <h3>Young Announcers Program</h3>
                    <p>
                        The Young Announcers program is a 12-week program specifically
                        designed to provide students with access to the world of radio
                        broadcasting, a field where diverse voices are often lacking. By
                        offering hands-on experience in a live radio station, we empower
                        these students with valuable skills and confidence, enabling them
                        to express themselves and share their unique perspectives.
                        Additionally, the opportunity to create and produce their own
                        radio show encourages creativity, leadership, and communication,
                        helping to bridge gaps and promote inclusivity in media.
                    </p>
                    <p>
                        The goal of our program for students is to empower them to become
                        confident, articulate, and culturally aware communicators. By
                        providing a platform for students to share their own stories and
                        experiences, we aim to foster an understanding and appreciation of
                        diverse perspectives. We strive to create an environment where
                        students feel valued and inspired to become advocates for positive
                        change within their communities, ultimately developing their
                        leadership and communication skills.
                    </p>
                </div>
                <div class="card">
                    <img class="img-style" src="./img/X and Pat.jpg" alt="radio show image" loading="lazy">
                    <h3>
                        365Dad “Fatherhood counts” Radio Show (Self-Efficacy and Advocacy)
                    </h3>
                    <p>
                        This interactive broadcasting media platform cultivates social
                        justice and provides advocacy opportunities for Fathers to have a
                        voice in their communities by learning broadcasting, journalism
                        and self-efficacy. All show programming is developed and
                        administered by fathers. Please listen to 365Dad every Sunday
                        12pm-1pm EST on The Urban Heat www.heat981fm.com.
                    </p>
                </div>
            </article>
        </section>

        <!-- Our Impact Section -->
        <section id="impact">
            <article class="flex impact-container">
                <div class="text-center">
                    <h2>Our Impact</h2>
                </div>
                <div class="flex-row">
                    <img class="img-style" src="./img/X close group back.jpg" alt="our impact image" loading="lazy">
                    <div class="flex-column-container">
                        <p class="flex-content">
                            A survey was conducted within the city of Boston to determine
                            what types of services were available to fathers. This survey
                            revealed a high need for an organization that could actively
                            engage fathers in elevating themselves and the lives of their
                            children. With a focus on creating nurturing environments and
                            experiences in the lives of men, 365Dad took a comprehensive
                            approach to supporting men, fathers and families.
                        </p>
                        <p class="flex-content">
                            In an effort to help children thrive in a healthy manner, we
                            equip men with the tools to develop and maintain loving
                            relationships with both mom and child. The Nurturing Fathers’
                            Program® offered by 365Dad is designed to bring all men together
                            to teach them to be nurturing, supportive parents.
                        </p>
                        <p class="flex-content">
                            365Dad prides itself on serving fathers from diverse
                            socioeconomic, racial, and demographic backgrounds. As we
                            continue to expand, our goal is to maintain this level of
                            diversity across sites so that fathers are able to engage in
                            meaningful learning experiences and relationships with their
                            children.
                        </p>
                        <p class="flex-content">
                            365Dad offers tools to empower fathers through our group
                            facilitation and fatherhood outings. From our programming, men
                            learn the importance of their roles as fathers in their families
                            and, specifically, within the lives of their children. Fathers
                            are taught that they must love and nurture themselves in order
                            to be able to love and nurture others. Through training and
                            ongoing communication, we can improve fathering practices one
                            dad at a time. Because 365 Dad understands that there are
                            external systems that seek to support fathers, we also develop
                            partnerships and offer professional development opportunities to
                            organizations that have an aligned mission.
                        </p>
                        <p class="flex-content">
                            Being a participant within 365Dad requires commitment and
                            sacrifice. Fathers must learn to be good to themselves, their
                            children and their families while releasing any harmful factors
                            that contribute to adverse conditions in their lives.
                            Ultimately, the desired outcome of 365Dad is to foster a direct
                            impact within the lives of children through healthy parenting.
                            365Dad empowers fathers to set a standard of excellence so that
                            they may empower their children to make healthy choices and
                            pursue their dreams. Gradually, 365Dad equips men with the
                            skills to become exemplary role models within their families and
                            communities.
                        </p>
                    </div>
                </div>
            </article>
        </section>
        <!-- BLOG POSTS START HERE -->

        <!-- Donate Modal -->
        <div id="donateModal" class="modal">
            <div class="modal-content">
                <span class="close">×</span>
                <section id="donate">
                    <article class="flex">
                        <div class="flex-row">
                            <!-- 365Dad Logo Image -->
                            <img class="img-style" src="./img/365DAD LOGO2.jpg" alt="website logo image">

                            <!-- Donation Form Column -->
                            <div class="flex-column-container">
                                <h2>Support 365Dad</h2>
                                <p>Your donation helps empower fathers every day.</p>

                                <!-- Quick-Select Buttons -->
                                <div class="flex" style="gap: 1rem; margin-bottom: 1rem">
                                    <button class="btn-reuse donate-btn" data-amount="25">$25</button>
                                    <button class="btn-reuse donate-btn" data-amount="50">$50</button>
                                    <button class="btn-reuse donate-btn" data-amount="100">$100</button>
                                </div>

                                <!-- Donation Form -->
                                <form id="donationForm">
                                    <label for="donorName">Name</label>
                                    <input type="text" id="donorName" name="donorName" placeholder="Your name"
                                        required="">

                                    <label for="donorEmail">Email</label>
                                    <input type="email" id="donorEmail" name="donorEmail" placeholder="Your email"
                                        required="">

                                    <label for="donationAmount">Donation Amount ($)</label>
                                    <input type="number" id="donationAmount" name="donationAmount" min="1"
                                        placeholder="Enter amount" required="">

                                    <div class="form-btns">
                                        <input class="btn-reuse" type="submit" value="Donate">
                                        <input class="btn-reuse cancel-btn" type="button" value="Cancel">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </article>
                </section>
            </div>
        </div>



        <footer>
            <section id="footer">
                <article class="flex">
                    <p class="copyright">
                        Copyright © 2025 | 365Dad - All rights reserved.
                    </p>
                </article>
            </section>
        </footer>
        <!-- Contact Form Section -->
        <section id="contact">
            <article class="flex">
                <div class="text-center">
                    <h2>Contact Us</h2>
                </div>
                <div class="flex-row contact-wrapper">
                    <!-- Form Column -->
                    <div class="flex-column-container contact-container">
                        <form id="contactForm" enctype="multipart/form-data">
                            <!-- First Name -->
                            <label for="fname">First Name</label>
                            <input type="text" id="fname" name="firstname" placeholder="Your first name..." required />

                            <!-- Last Name -->
                            <label for="lname">Last Name</label>
                            <input type="text" id="lname" name="lastname" placeholder="Your last name..." required />

                            <!-- Email -->
                            <label for="email">Email</label>
                            <input type="text" id="email" name="email" placeholder="Your email..." required />

                            <!-- Message -->
                            <label for="message"></label>
                            <textarea name="message" id="message" placeholder="Message..." required></textarea>



                            <div class="form-btns">
                                <input class="btn-reuse" type="submit" value="Send" />
                                <input class="btn-reuse cancel-btn" type="button" value="Cancel" />
                            </div>
                        </form>

                        <!-- Feedback message area -->
                        <div id="responseMessage" role="status" aria-live="polite"
                            style="margin-top: 10px; font-weight: bold;"></div>
                    </div>

                    <!-- Image -->
                    <div class="img-column">
                        <img class="img-style" src="./img/Dads.jpg" alt="donate image" />
                    </div>
                </div>
            </article>
        </section>

        <!-- Contact Form Script -->
        <script>
            document.getElementById("contactForm").addEventListener("submit", (e) => {
                e.preventDefault();

                const form = e.target;
                const firstName = form.firstname.value.trim();
                const lastName = form.lastname.value.trim();
                const email = form.email.value.trim();
                const message = form.message.value.trim();

                // Replace with actual recipient later
                const recipient = "mneal@365dad.net";

                // Construct the subject and body
                const subject = encodeURIComponent(`New Contact Message from ${firstName} ${lastName}`);
                const body = encodeURIComponent(
                    `Name: ${firstName} ${lastName}\nEmail: ${email}\n\nMessage:\n${message}`
                );

                // Build the mailto link
                const mailtoLink = `mailto:${recipient}?subject=${subject}&body=${body}`;

                // Open the user's email client with prefilled details
                window.location.href = mailtoLink;

                // Optional confirmation text
                const messageBox = document.getElementById("responseMessage");
                messageBox.textContent =
                    "Opening your email client... Please send the email to complete the message.";
                messageBox.style.color = "green";

                // Reset form
                form.reset();
            });
        </script>

    </main>

</body>