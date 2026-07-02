<!DOCTYPE html>
<html lang="en">
<head>
    <?php wp_head(); ?>
</head>

<body>

    <!-- Navigation -->
    <header>
        <nav class="navbar" aria-label="Main navigation">
            <!-- Logo -->
            <div>
                <a href="<?php echo esc_url( home_url('/#hero') ); ?>">
                    <img class="logo-img" src="<?php echo esc_url( get_theme_file_uri('./img/365DAD_Logo.png') ); ?>" alt="logo">
                </a>
            </div>

            <?php
                // Blog index URL (domain-safe). Falls back to /blog/ if Posts Page not set yet.
                $posts_page_id = (int) get_option('page_for_posts');
                $blog_url = $posts_page_id ? get_permalink($posts_page_id) : home_url('/blog/');
            ?>

            <!-- Nav Links -->
            <ul class="nav-links">
                <li>
                    <a href="<?php echo esc_url( home_url('/') ); ?>">
                        Home
                    </a>
                </li>
                <li>
                    <a href="<?php echo esc_url( home_url('/#about') ); ?>">
                        About Us
                    </a>
                </li>

                <li>
                    <a href="<?php echo esc_url( home_url('/#services') ); ?>">
                        Services
                    </a>
                </li>

                <li>
                    <a href="<?php echo esc_url( home_url('/#impact') ); ?>">
                        Our Impact
                    </a>
                </li>

                <li>
                    <a href="<?php echo esc_url( $blog_url ); ?>">
                        Blog
                    </a>
                </li>

                <li>
                    <a href="<?php echo esc_url( home_url('/#contact') ); ?>">
                        Contact Us
                    </a>
                </li>

                <!--
                <li class="openDonateBtn">
                    <a href="#donate" class="invisibility">Donate</a>
                </li>
                -->
            </ul>

            <!-- Donate Button (Links to Donation Page) -->
            <a class="btn-reuse visibility openDonateBtn" href="<?php echo esc_url( home_url('/donate/') ); ?>">
                    DONATE NOW
            </a>

            <!-- Hamburger Menu -->
            <button class="hamburger" aria-label="Menu" type="button">
                <span class="fa-solid fa-bars" aria-hidden="true"></span>
            </button>

        </nav>
    </header>