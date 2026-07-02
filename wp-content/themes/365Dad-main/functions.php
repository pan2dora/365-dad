<?php

function dad_files() {
  wp_enqueue_script('main-script-js', get_theme_file_uri('scripts.js'), null, '1.0', true);

  wp_enqueue_style('dad_css2', get_theme_file_uri('css/css2.css'));
  wp_enqueue_style(
    'dad_main_styles',
    get_theme_file_uri('style.css'),
    [],
    filemtime(get_theme_file_path('/style.css'))
);

  wp_enqueue_style('font-awesome', '//cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css');

  wp_enqueue_style(
    'google-fonts-montserrat',
    'https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap',
    [],
    null
  );
}
add_action('wp_enqueue_scripts', 'dad_files');

add_action('after_setup_theme', function () {
  add_theme_support('post-thumbnails');
  add_theme_support('custom-logo');
});

add_action('customize_register', function ($wp_customize) {

  $wp_customize->add_section('dad_home_hero', [
    'title'    => __('Homepage Hero', '365dad'),
    'priority' => 30,
  ]);

  $wp_customize->add_setting('dad_hero_image', [
    'default'           => '',
    'sanitize_callback' => 'esc_url_raw',
  ]);
  $wp_customize->add_control(new WP_Customize_Image_Control(
    $wp_customize,
    'dad_hero_image_control',
    [
      'label'    => __('Hero Main Image', '365dad'),
      'section'  => 'dad_home_hero',
      'settings' => 'dad_hero_image',
    ]
  ));

  $wp_customize->add_setting('dad_hero_h1_line1', [
    'default'           => 'EVERY DAY',
    'sanitize_callback' => 'sanitize_text_field',
  ]);
  $wp_customize->add_control('dad_hero_h1_line1_control', [
    'label'    => __('Hero H1 Line 1', '365dad'),
    'section'  => 'dad_home_hero',
    'settings' => 'dad_hero_h1_line1',
    'type'     => 'text',
  ]);

  $wp_customize->add_setting('dad_hero_h1_line2', [
    'default'           => 'EVERY DAD',
    'sanitize_callback' => 'sanitize_text_field',
  ]);
  $wp_customize->add_control('dad_hero_h1_line2_control', [
    'label'    => __('Hero H1 Line 2', '365dad'),
    'section'  => 'dad_home_hero',
    'settings' => 'dad_hero_h1_line2',
    'type'     => 'text',
  ]);

  $wp_customize->add_setting('dad_hero_p', [
    'default'           => 'Empowering fathers with the tools and support they need - 365 days a year.',
    'sanitize_callback' => 'wp_kses_post',
  ]);
  $wp_customize->add_control('dad_hero_p_control', [
    'label'    => __('Hero Paragraph', '365dad'),
    'section'  => 'dad_home_hero',
    'settings' => 'dad_hero_p',
    'type'     => 'textarea',
  ]);

  $wp_customize->add_setting('dad_intake_url', [
    'default'           => 'https://form.jotform.com/252957743283064',
    'sanitize_callback' => 'esc_url_raw',
  ]);
  $wp_customize->add_control('dad_intake_url_control', [
    'label'    => __('Intake Form URL (Modal Button)', '365dad'),
    'section'  => 'dad_home_hero',
    'settings' => 'dad_intake_url',
    'type'     => 'url',
  ]);

  $wp_customize->add_section('dad_home_testimonial', [
    'title'    => __('Homepage Testimonial', '365dad'),
    'priority' => 31,
  ]);

  $wp_customize->add_setting('dad_testimonial_quote', [
    'default'           => '“365Dad gave me the tools to be the father I never had growing up. Now my kids know they can count on me every day.”',
    'sanitize_callback' => 'wp_kses_post',
  ]);
  $wp_customize->add_control('dad_testimonial_quote_control', [
    'label'    => __('Testimonial Quote', '365dad'),
    'section'  => 'dad_home_testimonial',
    'settings' => 'dad_testimonial_quote',
    'type'     => 'textarea',
  ]);

  $wp_customize->add_setting('dad_testimonial_attrib', [
    'default'           => '— Program Participant',
    'sanitize_callback' => 'sanitize_text_field',
  ]);
  $wp_customize->add_control('dad_testimonial_attrib_control', [
    'label'    => __('Testimonial Attribution', '365dad'),
    'section'  => 'dad_home_testimonial',
    'settings' => 'dad_testimonial_attrib',
    'type'     => 'text',
  ]);

  $wp_customize->add_section('dad_home_about', [
    'title'    => __('Homepage About', '365dad'),
    'priority' => 32,
  ]);

  $wp_customize->add_setting('dad_about1_image', [
    'default'           => '',
    'sanitize_callback' => 'esc_url_raw',
  ]);
  $wp_customize->add_control(new WP_Customize_Image_Control(
    $wp_customize,
    'dad_about1_image_control',
    [
      'label'    => __('About Card 1 Image', '365dad'),
      'section'  => 'dad_home_about',
      'settings' => 'dad_about1_image',
    ]
  ));

  $wp_customize->add_setting('dad_about1_p1', [
    'default'           => '',
    'sanitize_callback' => 'wp_kses_post',
  ]);
  $wp_customize->add_control('dad_about1_p1_control', [
    'label'    => __('About Card 1 Paragraph 1', '365dad'),
    'section'  => 'dad_home_about',
    'settings' => 'dad_about1_p1',
    'type'     => 'textarea',
  ]);

  $wp_customize->add_setting('dad_about1_p2', [
    'default'           => '',
    'sanitize_callback' => 'wp_kses_post',
  ]);
  $wp_customize->add_control('dad_about1_p2_control', [
    'label'    => __('About Card 1 Paragraph 2', '365dad'),
    'section'  => 'dad_home_about',
    'settings' => 'dad_about1_p2',
    'type'     => 'textarea',
  ]);

  $wp_customize->add_setting('dad_about2_image', [
    'default'           => '',
    'sanitize_callback' => 'esc_url_raw',
  ]);
  $wp_customize->add_control(new WP_Customize_Image_Control(
    $wp_customize,
    'dad_about2_image_control',
    [
      'label'    => __('About Card 2 Image', '365dad'),
      'section'  => 'dad_home_about',
      'settings' => 'dad_about2_image',
    ]
  ));

  $wp_customize->add_setting('dad_about2_intro', [
    'default'           => '',
    'sanitize_callback' => 'wp_kses_post',
  ]);
  $wp_customize->add_control('dad_about2_intro_control', [
    'label'    => __('About Card 2 Intro Text', '365dad'),
    'section'  => 'dad_home_about',
    'settings' => 'dad_about2_intro',
    'type'     => 'textarea',
  ]);

  $wp_customize->add_setting('dad_about2_list', [
    'default'           => '',
    'sanitize_callback' => 'sanitize_textarea_field',
  ]);
  $wp_customize->add_control('dad_about2_list_control', [
    'label'       => __('About Card 2 List (one per line)', '365dad'),
    'section'     => 'dad_home_about',
    'settings'    => 'dad_about2_list',
    'type'        => 'textarea',
    'description' => __('Enter one organization per line.', '365dad'),
  ]);

  $wp_customize->add_section('dad_home_impact', [
    'title'    => __('Homepage Impact', '365dad'),
    'priority' => 33,
  ]);

  $wp_customize->add_setting('dad_impact_image', [
    'default'           => '',
    'sanitize_callback' => 'esc_url_raw',
  ]);
  $wp_customize->add_control(new WP_Customize_Image_Control(
    $wp_customize,
    'dad_impact_image_control',
    [
      'label'    => __('Impact Main Image', '365dad'),
      'section'  => 'dad_home_impact',
      'settings' => 'dad_impact_image',
    ]
  ));

  $wp_customize->add_setting('dad_impact_text', [
    'default'           => '',
    'sanitize_callback' => 'wp_kses_post',
  ]);
  $wp_customize->add_control('dad_impact_text_control', [
    'label'       => __('Impact Text (paragraphs)', '365dad'),
    'section'     => 'dad_home_impact',
    'settings'    => 'dad_impact_text',
    'type'        => 'textarea',
    'description' => __('You can paste multiple paragraphs. Basic HTML allowed.', '365dad'),
  ]);

  $wp_customize->add_setting('dad_impact_slideshow_shortcode', [
    'default'           => '',
    'sanitize_callback' => 'sanitize_textarea_field',
  ]);
  $wp_customize->add_control('dad_impact_slideshow_shortcode_control', [
    'label'       => __('Impact Slideshow Shortcode (optional)', '365dad'),
    'section'     => 'dad_home_impact',
    'settings'    => 'dad_impact_slideshow_shortcode',
    'type'        => 'textarea',
    'description' => __('Paste a shortcode from a slider plugin OR use WordPress core gallery shortcode like: [gallery ids="1,2,3"]', '365dad'),
  ]);

});

/**
 * Create/update Content Manager role.
 * The dashboard itself is handled by the Client Dashboard plugin.
 */
function dad_create_content_manager_role() {
  $role = get_role('content_manager');

  if (!$role) {
    add_role(
      'content_manager',
      'Content Manager',
      [
        'read'               => true,
        'edit_posts'         => true,
        'publish_posts'      => true,
        'edit_published_posts' => true,
        'delete_posts'       => true,
        'upload_files'       => true,
        'edit_theme_options' => true,
      ]
    );

    return;
  }

  $role->add_cap('read');
  $role->add_cap('edit_posts');
  $role->add_cap('publish_posts');
  $role->add_cap('edit_published_posts');
  $role->add_cap('delete_posts');
  $role->add_cap('upload_files');
  $role->add_cap('edit_theme_options');
}
add_action('init', 'dad_create_content_manager_role');

/**
 * GiveWP permissions for Content Manager role
 */
function dad_add_givewp_caps_to_content_manager() {

    $role = get_role('content_manager');

    if (!$role) {
        return;
    }

    $role->add_cap('view_give_reports');
    $role->add_cap('edit_give_forms');
    $role->add_cap('read_private_give_forms');

}
add_action('init', 'dad_add_givewp_caps_to_content_manager');