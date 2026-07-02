<?php get_header(); ?>

<!-- Main Content -->
<main>

<?php
  // HERO editable fields
  $hero_img = get_theme_mod('dad_hero_image');
  if (!$hero_img) {
    $hero_img = get_theme_file_uri('img/hero-placeholder-img.jpg');
  }

  $hero_h1_1 = get_theme_mod('dad_hero_h1_line1', 'EVERY DAY');
  $hero_h1_2 = get_theme_mod('dad_hero_h1_line2', 'EVERY DAD');
  $hero_p    = get_theme_mod('dad_hero_p', 'Empowering fathers with the tools and support they need - 365 days a year.');
  $intake_url = get_theme_mod('dad_intake_url', 'https://form.jotform.com/252957743283064');

  // Testimonial editable fields
  $test_quote  = get_theme_mod('dad_testimonial_quote', '“365Dad gave me the tools to be the father I never had growing up. Now my kids know they can count on me every day.”');
  $test_attrib = get_theme_mod('dad_testimonial_attrib', '— Program Participant');

  // About editable fields (fallback to your theme images)
  $about1_img = get_theme_mod('dad_about1_image') ?: get_theme_file_uri('img/X and Fellas.jpg');
  $about2_img = get_theme_mod('dad_about2_image') ?: get_theme_file_uri('img/365Dad Brochure-edit.jpg');

  $about1_p1 = get_theme_mod('dad_about1_p1', '');
  $about1_p2 = get_theme_mod('dad_about1_p2', '');

  $about2_intro = get_theme_mod('dad_about2_intro', '');
  $about2_list  = get_theme_mod('dad_about2_list', '');
  $about2_items = array_filter(array_map('trim', preg_split("/\r\n|\n|\r/", (string)$about2_list)));

  // Impact editable fields
  $impact_img = get_theme_mod('dad_impact_image') ?: get_theme_file_uri('img/X close group back.jpg');
  $impact_text = get_theme_mod('dad_impact_text', '');
  $impact_shortcode = get_theme_mod('dad_impact_slideshow_shortcode', '');
?>

  <!-- Hero Section -->
  <section id="hero">
    <article class="hero-container">

      <!-- Hero - Get Support -->
      <img src="<?php echo esc_url($hero_img); ?>" class="header-img disappear" alt="<?php echo esc_attr__('Hero image', '365dad'); ?>">

      <article class="hero-overlay">
        <article class="flex support">
          <div class="hero-services">
            <h1 class="title-center">
              <span><?php echo esc_html($hero_h1_1); ?></span>
              <span><?php echo esc_html($hero_h1_2); ?></span>
            </h1>
            <p><?php echo wp_kses_post($hero_p); ?></p>

            <button class="btn-reuse" id="openModalBtn">Get Support</button>
          </div>

          <!-- Intake Form Modal -->
          <div id="intakeModal" class="modal">
            <div class="modal-content intake-modal-content"
              style="background: #fff; color: #000; padding: 2rem; border-radius: 10px; text-align: center; max-width: 600px; margin: auto;">

              <span class="close" id="closeModalBtn"
                style="float: right; font-size: 1.5rem; cursor: pointer;">×</span>

              <div class="external-form-message" style="margin-top: 1rem;">
                <h2 style="margin-bottom: 1rem; font-size: 1.5rem; color: #222;">You’re Leaving Our Website</h2>
                <p style="margin-bottom: 1.5rem; font-size: 1rem; line-height: 1.6; color: #333;">
                  You’re about to be directed to an external site to fill out a form.
                  Once you’ve completed and submitted it, please close that browser tab
                  to return to this site.
                </p>

                <button onclick="window.open('<?php echo esc_url($intake_url); ?>', '_blank')" class="btn-reuse">
                  Go to Form
                </button>
              </div>

            </div>
          </div>
        </article>
      </article>
    </article>

    <!-- Hero - Resources (unchanged) -->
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

    <!-- Hero - Statistics (unchanged) -->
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

    <!-- Hero - Testimonials (editable p elements) -->
    <article class="flex testimonial">
      <p><em><?php echo wp_kses_post($test_quote); ?></em></p>
      <p><?php echo esc_html($test_attrib); ?></p>
    </article>
  </section>

  <!-- About Us Section (editable images + all text) -->
  <section id="about">
    <article class="flex">
      <div class="text-center">
        <h2>About Us</h2>
      </div>

      <div class="card">
        <img src="<?php echo esc_url($about1_img); ?>" alt="<?php echo esc_attr__('About image 1', '365dad'); ?>">

        <?php if (!empty(trim($about1_p1))) : ?>
          <p><?php echo wp_kses_post($about1_p1); ?></p>
        <?php endif; ?>

        <?php if (!empty(trim($about1_p2))) : ?>
          <p><?php echo wp_kses_post($about1_p2); ?></p>
        <?php endif; ?>
      </div>

      <div class="card">
        <img src="<?php echo esc_url($about2_img); ?>" alt="<?php echo esc_attr__('About image 2', '365dad'); ?>">

        <?php if (!empty(trim($about2_intro))) : ?>
          <p><?php echo wp_kses_post($about2_intro); ?></p>
        <?php endif; ?>

        <?php if (!empty($about2_items)) : ?>
          <ul>
            <?php foreach ($about2_items as $item) : ?>
              <li><?php echo esc_html($item); ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </article>
  </section>

  <!-- Services Section (4 most recent blog posts) -->
  <section id="services">
    <article class="flex">
      <div class="text-center">
        <h2>Programs In Action</h2>
      </div>

      <?php
        $services_query = new WP_Query([
          'post_type'           => 'post',
          'posts_per_page'      => 4,
          'ignore_sticky_posts' => true,
        ]); ?>

        <?php
        if ($services_query->have_posts()) : ?>
          <?php while ($services_query->have_posts()) :
            $services_query->the_post();
      ?>
        <div class="card">
          <?php if (has_post_thumbnail()) : ?>
              <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>" 
                 style="display:block; height:280px; overflow:hidden; border-radius:12px;">
                 
                <?php the_post_thumbnail(
                  'medium',
                  [
                    'style' => 'width:100%; height:100%; object-fit:cover; display:block;',
                    'loading' => 'lazy'
                  ]
                ); ?>
                
              </a>
            <?php endif; ?>

          <h3 class="post-title"><a href="<?php the_permalink(); ?>" style="color: white; text-decoration: none;"><?php the_title(); ?></a></h3>
          <p><?php echo esc_html(wp_trim_words(get_the_excerpt() ?: wp_strip_all_tags(get_the_content()), 200)); ?></p>
          <p><a class="btn-reuse" href="<?php the_permalink(); ?>">Read More</a></p>
        </div>
      <?php
          endwhile;
          wp_reset_postdata();
        else :
      ?>
        <div class="card">
          <p>No posts yet. Add Posts in WP Admin and the latest 4 will appear here.</p>
        </div>
      <?php endif; ?>
    </article>
  </section>

  <!-- Our Impact Section (editable image + text + optional slideshow shortcode) -->
  <section id="impact">
  <article class="impact-section-container">

    <div class="impact-heading">
      <h2>Our Impact</h2>
    </div>

    <div class="impact-layout">
      <img
        class="impact-image"
        src="<?php echo esc_url($impact_img); ?>"
        alt="<?php echo esc_attr__('Our impact image', '365dad'); ?>"
        loading="lazy"
      >

      <div class="impact-text">
        <?php if (!empty(trim($impact_text))) : ?>
          <?php echo wpautop(wp_kses_post($impact_text)); ?>
        <?php endif; ?>

        <?php if (!empty(trim($impact_shortcode))) : ?>
          <div class="impact-slideshow">
            <?php echo do_shortcode($impact_shortcode); ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

  </article>
</section>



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
          <img class="img-style" src="<?php echo esc_url(get_theme_file_uri('img/Dads.jpg')); ?>" alt="donate image" />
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

      const recipient = "mneal@365dad.net";

      const subject = encodeURIComponent(`New Contact Message from ${firstName} ${lastName}`);
      const body = encodeURIComponent(
        `Name: ${firstName} ${lastName}\nEmail: ${email}\n\nMessage:\n${message}`
      );

      const mailtoLink = `mailto:${recipient}?subject=${subject}&body=${body}`;
      window.location.href = mailtoLink;

      const messageBox = document.getElementById("responseMessage");
      messageBox.textContent =
        "Opening your email client... Please send the email to complete the message.";
      messageBox.style.color = "green";

      form.reset();
    });
  </script>

</main>

<?php get_footer(); ?>