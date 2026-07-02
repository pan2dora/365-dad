<?php
/**
 * Plugin Name: CodeSquad Client Dashboard
 * Description: Custom dashboard content managers.
 * Version: 1.8
 * Author: CodeSquad
 */

if (!defined('ABSPATH')) exit;

define('CD_DASHBOARD_SLUG', 'content-manager-dashboard');
define('CD_SETTINGS_SLUG', 'codesquad-client-dashboard-settings');
define('CD_HELP_SLUG', 'client-help-guide');

function cd_is_content_manager() {
    $user = wp_get_current_user();
    return in_array('content_manager', (array) $user->roles, true);
}

function cd_get_brand_name() {
    $name = get_option('cd_client_name', '');
    return $name ? $name : get_bloginfo('name');
}

function cd_get_brand_tagline() {
    return get_option('cd_client_tagline', 'Website Management Dashboard');
}

function cd_get_brand_logo_url() {
    $logo_id = get_option('cd_client_logo_id', '');

    if ($logo_id) {
        $logo_url = wp_get_attachment_image_url($logo_id, 'medium');
        if ($logo_url) return $logo_url;
    }

    $theme_logo_id = get_theme_mod('custom_logo');
    return $theme_logo_id ? wp_get_attachment_image_url($theme_logo_id, 'medium') : '';
}

function cd_plugin_action_links($links) {
    $settings_link = '<a href="' . esc_url(admin_url('options-general.php?page=' . CD_SETTINGS_SLUG)) . '">Settings</a>';
    array_unshift($links, $settings_link);
    return $links;
}
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'cd_plugin_action_links');

function cd_register_settings() {
    register_setting('cd_client_dashboard_settings', 'cd_client_name', [
        'sanitize_callback' => 'sanitize_text_field'
    ]);

    register_setting('cd_client_dashboard_settings', 'cd_client_tagline', [
        'sanitize_callback' => 'sanitize_text_field'
    ]);

    register_setting('cd_client_dashboard_settings', 'cd_client_logo_id', [
        'sanitize_callback' => 'absint'
    ]);

    register_setting('cd_client_dashboard_settings', 'cd_manual_title', [
        'sanitize_callback' => 'sanitize_text_field'
    ]);

    register_setting('cd_client_dashboard_settings', 'cd_manual_intro', [
        'sanitize_callback' => 'wp_kses_post'
    ]);

    register_setting('cd_client_dashboard_settings', 'cd_manual_content', [
        'sanitize_callback' => 'wp_kses_post'
    ]);
}
add_action('admin_init', 'cd_register_settings');

function cd_add_settings_page() {
    add_options_page(
        'CodeSquad Client Dashboard',
        'CodeSquad Dashboard',
        'manage_options',
        CD_SETTINGS_SLUG,
        'cd_render_settings_page'
    );
}
add_action('admin_menu', 'cd_add_settings_page');

function cd_admin_settings_assets($hook) {
    if ($hook !== 'settings_page_' . CD_SETTINGS_SLUG) return;

    wp_enqueue_media();
    wp_enqueue_script('jquery');

    wp_add_inline_script('jquery', "
        jQuery(document).ready(function($) {
            let mediaUploader;

            $('#cd_upload_logo_button').on('click', function(e) {
                e.preventDefault();

                if (mediaUploader) {
                    mediaUploader.open();
                    return;
                }

                mediaUploader = wp.media({
                    title: 'Choose Client Logo',
                    button: { text: 'Use this logo' },
                    multiple: false
                });

                mediaUploader.on('select', function() {
                    const attachment = mediaUploader.state().get('selection').first().toJSON();

                    $('#cd_client_logo_id').val(attachment.id);
                    $('#cd_logo_preview').html('<img src=\"' + attachment.url + '\" style=\"max-width:220px; max-height:120px; object-fit:contain; display:block; margin-top:12px;\" />');
                    $('#cd_remove_logo_button').show();
                });

                mediaUploader.open();
            });

            $('#cd_remove_logo_button').on('click', function(e) {
                e.preventDefault();

                $('#cd_client_logo_id').val('');
                $('#cd_logo_preview').html('<p>No custom logo selected.</p>');
                $(this).hide();
            });
        });
    ");
}
add_action('admin_enqueue_scripts', 'cd_admin_settings_assets');

function cd_render_settings_page() {
    $client_name = get_option('cd_client_name', '');
    $client_tagline = get_option('cd_client_tagline', 'Website Management Dashboard');
    $logo_id = get_option('cd_client_logo_id', '');
    $logo_url = $logo_id ? wp_get_attachment_image_url($logo_id, 'medium') : '';
    ?>

    <div class="wrap">
        <h1>CodeSquad Client Dashboard Settings</h1>
        <p>Configure the branding and manual content for this client dashboard.</p>

        <form method="post" action="options.php">
            <?php settings_fields('cd_client_dashboard_settings'); ?>

            <h2>Client Branding</h2>

            <table class="form-table">

                <tr>
                    <th scope="row">Organization Name</th>
                    <td>
                        <input
                            type="text"
                            name="cd_client_name"
                            value="<?php echo esc_attr($client_name); ?>"
                            class="regular-text"
                        >
                    </td>
                </tr>

                <tr>
                    <th scope="row">Dashboard Tagline</th>
                    <td>
                        <input
                            type="text"
                            name="cd_client_tagline"
                            value="<?php echo esc_attr($client_tagline); ?>"
                            class="regular-text"
                        >
                    </td>
                </tr>

                <tr>
                    <th scope="row">Client Logo</th>
                    <td>
                        <input
                            type="hidden"
                            id="cd_client_logo_id"
                            name="cd_client_logo_id"
                            value="<?php echo esc_attr($logo_id); ?>"
                        >

                        <button type="button" class="button" id="cd_upload_logo_button">
                            Choose Logo
                        </button>

                        <button
                            type="button"
                            class="button"
                            id="cd_remove_logo_button"
                            style="<?php echo $logo_url ? '' : 'display:none;'; ?>"
                        >
                            Remove Logo
                        </button>

                        <div id="cd_logo_preview">
                            <?php if ($logo_url): ?>
                                <img
                                    src="<?php echo esc_url($logo_url); ?>"
                                    style="max-width:220px; max-height:120px; object-fit:contain; display:block; margin-top:12px;"
                                    alt=""
                                >
                            <?php else: ?>
                                <p>No custom logo selected.</p>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>

            </table>

            <h2>Client Manual</h2>

            <table class="form-table">

                <tr>
                    <th scope="row">Manual Title</th>
                    <td>
                        <input
                            type="text"
                            name="cd_manual_title"
                            value="<?php echo esc_attr(get_option('cd_manual_title', 'Website Manual')); ?>"
                            class="regular-text"
                        >
                    </td>
                </tr>

                <tr>
                    <th scope="row">Manual Introduction</th>
                    <td>
                        <textarea
                            name="cd_manual_intro"
                            rows="4"
                            class="large-text"
                        ><?php echo esc_textarea(get_option('cd_manual_intro', 'Use this guide to learn how to manage your website.')); ?></textarea>
                    </td>
                </tr>

                <tr>
                    <th scope="row">Manual Content</th>
                    <td>
                        <?php
                        wp_editor(
                            get_option('cd_manual_content', ''),
                            'cd_manual_content',
                            [
                                'textarea_name' => 'cd_manual_content',
                                'textarea_rows' => 15,
                                'media_buttons' => true,
                                'teeny'         => false,
                                'quicktags'     => true
                            ]
                        );
                        ?>
                    </td>
                </tr>

            </table>

            <?php submit_button('Save Dashboard Settings'); ?>
        </form>
    </div>

    <?php
}

function cd_add_client_dashboard_page() {
    if (!cd_is_content_manager()) return;

    add_menu_page(
        'Website Dashboard',
        'Dashboard',
        'read',
        CD_DASHBOARD_SLUG,
        'cd_render_client_dashboard',
        'dashicons-dashboard',
        2
    );
}
add_action('admin_menu', 'cd_add_client_dashboard_page');

function cd_add_manual_page() {
    if (!cd_is_content_manager()) return;

    add_menu_page(
        'Client Manual',
        'Client Manual',
        'read',
        CD_HELP_SLUG,
        'cd_render_manual_page',
        'dashicons-sos',
        7
    );
}
add_action('admin_menu', 'cd_add_manual_page');

function cd_clean_admin_menu() {
    if (!cd_is_content_manager()) return;

    remove_menu_page('index.php');
    remove_menu_page('edit-comments.php');
    remove_menu_page('tools.php');
    remove_menu_page('users.php');
    remove_menu_page('plugins.php');
    remove_menu_page('themes.php');
    remove_menu_page('options-general.php');
}
add_action('admin_menu', 'cd_clean_admin_menu', 999);

function cd_login_redirect($redirect_to, $request, $user) {
    if (isset($user->roles) && in_array('content_manager', (array) $user->roles, true)) {
        return admin_url('admin.php?page=' . CD_DASHBOARD_SLUG);
    }

    return $redirect_to;
}
add_filter('login_redirect', 'cd_login_redirect', 10, 3);

function cd_force_content_manager_dashboard() {
    if (!cd_is_content_manager()) return;

    global $pagenow;

    if ($pagenow === 'index.php') {
        wp_safe_redirect(admin_url('admin.php?page=' . CD_DASHBOARD_SLUG));
        exit;
    }
}
add_action('admin_init', 'cd_force_content_manager_dashboard');

function cd_render_global_sidebar() {
    if (!cd_is_content_manager()) return;

    $client_name = cd_get_brand_name();
    $logo_url = cd_get_brand_logo_url();
    ?>

    <aside class="cd-sidebar cd-global-sidebar">

        <div class="cd-brand">
            <?php if ($logo_url): ?>
                <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($client_name); ?>">
            <?php else: ?>
                <div class="cd-logo-placeholder">Logo</div>
            <?php endif; ?>

            <h2><?php echo esc_html($client_name); ?></h2>
        </div>

        <nav class="cd-nav">

            <a href="<?php echo esc_url(admin_url('admin.php?page=' . CD_DASHBOARD_SLUG)); ?>">
                <span class="dashicons dashicons-dashboard"></span>
                Dashboard
            </a>

            <a href="<?php echo esc_url(admin_url('customize.php')); ?>">
                <span class="dashicons dashicons-admin-customizer"></span>
                Customize Website
            </a>

            <a href="<?php echo esc_url(admin_url('post-new.php')); ?>">
                <span class="dashicons dashicons-edit-page"></span>
                Add New Post
            </a>

            <a href="<?php echo esc_url(admin_url('edit.php')); ?>">
                <span class="dashicons dashicons-media-document"></span>
                Manage Posts
            </a>

            <a href="<?php echo esc_url(admin_url('upload.php')); ?>">
                <span class="dashicons dashicons-format-image"></span>
                Media Library
            </a>
            
            <a href="<?php echo esc_url(admin_url('admin.php?page=give-reports')); ?>">
                <span class="dashicons dashicons-chart-bar"></span>
                Donations
            </a>

        </nav>

        <div class="cd-help">
            <h3>Need Help?</h3>

            <a class="cd-help-link" href="<?php echo esc_url(admin_url('admin.php?page=' . CD_HELP_SLUG)); ?>">
                <span class="dashicons dashicons-sos"></span>
                Manual
            </a>
        </div>

        <a class="cd-logout" href="<?php echo esc_url(wp_logout_url(home_url())); ?>">
            <span class="dashicons dashicons-migrate"></span>
            Log Out
        </a>

    </aside>

    <?php
}
add_action('admin_footer', 'cd_render_global_sidebar');

function cd_render_manual_page() {
    $manual_title = get_option('cd_manual_title', 'Website Manual');
    $manual_intro = get_option('cd_manual_intro', 'Use this guide to learn how to manage your website.');
    $manual_content = get_option('cd_manual_content', '');
    ?>

    <div class="cd-dashboard-page">

        <main class="cd-main">

            <header class="cd-topbar">
                <div></div>
                <div class="cd-user">
                    Welcome, <?php echo esc_html(wp_get_current_user()->display_name); ?>
                </div>
            </header>

            <section class="cd-manual-page">

                <div class="cd-manual-card">

                    <p class="cd-eyebrow">Client Manual</p>

                    <h1><?php echo esc_html($manual_title); ?></h1>

                    <?php if (!empty($manual_intro)): ?>
                        <div class="cd-manual-intro">
                            <?php echo wp_kses_post(wpautop($manual_intro)); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($manual_content)): ?>
                        <div class="cd-manual-content">
                            <?php echo wp_kses_post(wpautop($manual_content)); ?>
                        </div>
                    <?php endif; ?>

                </div>

            </section>

        </main>

    </div>

    <?php
}

function cd_render_client_dashboard() {
    $client_name = cd_get_brand_name();
    $client_tagline = cd_get_brand_tagline();
    $logo_url = cd_get_brand_logo_url();
    ?>

    <div class="cd-dashboard-page">

        <main class="cd-main">

            <header class="cd-topbar">
                <div></div>

                <div class="cd-user">
                    Welcome, <?php echo esc_html(wp_get_current_user()->display_name); ?>
                </div>
            </header>

            <section class="cd-hero">

                <div>
                    <h1>Welcome back!</h1>
                    <p>Use the options below to manage and update your website.</p>
                </div>

                <?php if ($logo_url): ?>
                    <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($client_name); ?>">
                <?php endif; ?>

            </section>

            <section class="cd-card-grid">

                <a class="cd-card green" href="<?php echo esc_url(admin_url('customize.php')); ?>">
                    <div class="cd-icon">
                        <span class="dashicons dashicons-admin-customizer"></span>
                    </div>
                    <h2>Customize Website</h2>
                    <p>Update homepage sections, site text, images, and theme settings.</p>
                    <span class="cd-button">Go to Customizer →</span>
                </a>

                <a class="cd-card orange" href="<?php echo esc_url(admin_url('post-new.php')); ?>">
                    <div class="cd-icon">
                        <span class="dashicons dashicons-edit-page"></span>
                    </div>
                    <h2>Add New Post</h2>
                    <p>Create a new blog post, news update, or announcement.</p>
                    <span class="cd-button">Add New Post →</span>
                </a>

                <a class="cd-card blue" href="<?php echo esc_url(admin_url('edit.php')); ?>">
                    <div class="cd-icon">
                        <span class="dashicons dashicons-media-document"></span>
                    </div>
                    <h2>Manage Posts</h2>
                    <p>Edit, update, publish, or delete existing posts.</p>
                    <span class="cd-button">Manage Posts →</span>
                </a>

                <a class="cd-card purple" href="<?php echo esc_url(admin_url('upload.php')); ?>">
                    <div class="cd-icon">
                        <span class="dashicons dashicons-format-image"></span>
                    </div>
                    <h2>Media Library</h2>
                    <p>Upload and manage images, documents, and other files.</p>
                    <span class="cd-button">Open Media Library →</span>
                </a>
                
                <a class="cd-card teal" href="<?php echo esc_url(admin_url('admin.php?page=give-reports')); ?>">
                    <div class="cd-icon">
                        <span class="dashicons dashicons-chart-bar"></span>
                    </div>
                    <h2>Donations</h2>
                    <p>View donation reports, donor activity, and fundraising information.</p>
                    <span class="cd-button">View Donations →</span>
                </a>

            </section>

            <section class="cd-message">
                <div>
                    <h2>Stay Connected</h2>
                    <p>Share your latest news and updates with your community.</p>
                </div>

                <p class="cd-script">
                    Thank you for all you do for your community!
                </p>
            </section>

            <footer class="cd-footer">
                <?php echo esc_html($client_name); ?> | <?php echo esc_html($client_tagline); ?>
            </footer>

        </main>

    </div>

    <?php
}

function cd_admin_styles() {
    if (!cd_is_content_manager()) return;
    ?>

    <style>
        #adminmenumain,
        #wpfooter,
        .notice,
        .update-nag,
        .updated,
        .error,
        .is-dismissible {
            display: none !important;
        }

        body.wp-admin {
            background: #f7f5f0 !important;
            overflow-x: hidden;
        }

        #wpcontent {
            margin-left: 285px !important;
            padding-left: 0 !important;
        }

        #wpbody-content {
            padding-bottom: 0 !important;
        }

        .wrap {
            margin: 24px !important;
        }

        .cd-global-sidebar {
            position: fixed;
            top: 32px;
            left: 0;
            z-index: 99999;
        }

        body.block-editor-page .cd-global-sidebar {
            top: 65px;
        }

        .cd-sidebar {
            width: 285px;
            min-height: calc(100vh - 32px);
            background: linear-gradient(180deg, #003f3f 0%, #001f2b 100%);
            color: #fff;
            padding: 34px 24px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        body.block-editor-page .cd-sidebar {
            min-height: calc(100vh - 65px);
        }

        .cd-brand {
            text-align: center;
            margin-bottom: 36px;
        }

        .cd-brand img {
            max-width: 140px;
            max-height: 140px;
            object-fit: contain;
            margin-bottom: 14px;
        }

        .cd-brand h2 {
            color: #fff;
            font-size: 24px;
            line-height: 1.2;
            margin: 0;
            font-weight: 800;
        }

        .cd-logo-placeholder {
            width: 110px;
            height: 110px;
            border: 2px solid rgba(255,255,255,.45);
            border-radius: 50%;
            display: grid;
            place-items: center;
            margin: 0 auto 14px;
            color: rgba(255,255,255,.8);
        }

        .cd-nav a,
        .cd-help a,
        .cd-logout {
            display: flex;
            align-items: center;
            gap: 14px;
            color: #fff;
            text-decoration: none;
            padding: 15px 16px;
            border-radius: 10px;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 10px;
            opacity: .95;
        }

        .cd-nav a:hover,
        .cd-nav a.active,
        .cd-help a:hover,
        .cd-help a.active,
        .cd-logout:hover {
            background: rgba(255,255,255,.14);
            color: #fff;
        }

        .cd-nav .dashicons,
        .cd-help .dashicons,
        .cd-logout .dashicons {
            font-size: 25px;
            width: 25px;
            height: 25px;
        }

        .cd-help {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.22);
            padding-top: 26px;
        }

        .cd-help h3 {
            color: #fff;
            font-size: 18px;
            margin: 0 0 8px;
        }

        .cd-logout {
            margin-top: 22px;
            border-top: 1px solid rgba(255,255,255,.18);
            padding-top: 22px;
        }

        .cd-dashboard-page {
            min-height: calc(100vh - 32px);
            background: #f7f5f0;
        }

        .cd-main {
            min-height: calc(100vh - 32px);
            background:
                radial-gradient(circle at top right, rgba(232,126,4,.12), transparent 28%),
                linear-gradient(180deg, #ffffff 0%, #f7f5f0 42%, #f7f5f0 100%);
        }

        .cd-topbar {
            height: 72px;
            background: rgba(255,255,255,.92);
            border-bottom: 1px solid rgba(0,0,0,.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 42px;
            box-sizing: border-box;
        }

        .cd-user {
            font-size: 16px;
            color: #102027;
            font-weight: 600;
        }

        .cd-hero {
            padding: 70px 52px 58px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 36px;
        }

        .cd-hero h1 {
            font-size: 42px;
            line-height: 1.1;
            margin: 0 0 16px;
            color: #102027;
            font-weight: 800;
        }

        .cd-hero p {
            font-size: 19px;
            color: #40515a;
            margin: 0;
        }

        .cd-hero img {
            max-width: 360px;
            max-height: 170px;
            object-fit: contain;
        }

        .cd-card-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(190px, 1fr));
            gap: 22px;
            padding: 0 52px 44px;
            box-sizing: border-box;
        }

        .cd-card {
            background: rgba(255,255,255,.96);
            border-radius: 20px;
            padding: 34px 28px 28px;
            text-align: center;
            text-decoration: none;
            color: #102027;
            box-shadow: 0 14px 32px rgba(0,0,0,.09);
            border-bottom: 6px solid #1f7a4d;
            transition: transform .18s ease, box-shadow .18s ease;
            min-height: 315px;
            box-sizing: border-box;
        }

        .cd-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 42px rgba(0,0,0,.13);
        }

        .cd-icon {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            margin: 0 auto 22px;
            display: grid;
            place-items: center;
        }

        .cd-icon .dashicons {
            font-size: 44px;
            width: 44px;
            height: 44px;
        }

        .cd-card h2 {
            font-size: 23px;
            margin: 0 0 14px;
            font-weight: 800;
        }

        .cd-card p {
            color: #40515a;
            font-size: 16px;
            line-height: 1.55;
            margin: 0 0 28px;
            min-height: 75px;
        }

        .cd-button {
            display: inline-block;
            color: #fff;
            padding: 13px 24px;
            border-radius: 8px;
            font-weight: 800;
        }

        .cd-card.green { border-color: #1f7a4d; }
        .cd-card.green h2,
        .cd-card.green .dashicons { color: #1f7a4d; }
        .cd-card.green .cd-icon { background: rgba(31,122,77,.12); }
        .cd-card.green .cd-button { background: #1f7a4d; }

        .cd-card.orange { border-color: #e87e04; }
        .cd-card.orange h2,
        .cd-card.orange .dashicons { color: #e87e04; }
        .cd-card.orange .cd-icon { background: rgba(232,126,4,.14); }
        .cd-card.orange .cd-button { background: #e87e04; }

        .cd-card.blue { border-color: #0b69b3; }
        .cd-card.blue h2,
        .cd-card.blue .dashicons { color: #0b69b3; }
        .cd-card.blue .cd-icon { background: rgba(11,105,179,.12); }
        .cd-card.blue .cd-button { background: #0b69b3; }

        .cd-card.purple { border-color: #5630a3; }
        .cd-card.purple h2,
        .cd-card.purple .dashicons { color: #5630a3; }
        .cd-card.purple .cd-icon { background: rgba(86,48,163,.12); }
        .cd-card.purple .cd-button { background: #5630a3; }

        .cd-message {
            margin: 0 52px 28px;
            background: rgba(255,255,255,.96);
            border-radius: 20px;
            padding: 30px 38px;
            box-shadow: 0 12px 28px rgba(0,0,0,.07);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
        }

        .cd-message h2 {
            color: #1f7a4d;
            font-size: 24px;
            margin: 0 0 8px;
            font-weight: 800;
        }

        .cd-message p {
            color: #40515a;
            font-size: 16px;
            margin: 0;
        }

        .cd-script {
            font-family: Georgia, serif;
            font-style: italic;
            font-size: 25px !important;
            color: #1f7a4d !important;
            text-align: center;
        }

        .cd-footer {
            text-align: center;
            color: #8a8f94;
            padding: 8px 20px 26px;
            font-size: 14px;
        }

        .cd-manual-page {
            padding: 52px 52px 52px 80px;
        }

        .cd-manual-card {
            background: rgba(255,255,255,.96);
            border-radius: 20px;
            padding: 42px;
            box-shadow: 0 12px 28px rgba(0,0,0,.07);
            max-width: 1100px;
        }

        .cd-eyebrow {
            text-transform: uppercase;
            letter-spacing: .12em;
            font-size: 13px !important;
            font-weight: 800;
            color: #1f7a4d !important;
            margin: 0 0 12px !important;
        }

        .cd-manual-card h1 {
            font-size: 38px;
            margin: 0 0 16px;
            color: #102027;
        }

        .cd-manual-intro,
        .cd-manual-content {
            font-size: 17px;
            line-height: 1.7;
            color: #40515a;
        }

        .cd-manual-content h2,
        .cd-manual-content h3 {
            color: #102027;
            margin-top: 32px;
        }

        @media (max-width: 1250px) {
            .cd-card-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 800px) {
            #wpcontent {
                margin-left: 0 !important;
            }

            .cd-global-sidebar {
                position: relative;
                top: 0;
                width: 100%;
            }

            .cd-sidebar {
                width: 100%;
                height: auto;
                min-height: auto;
            }

            .cd-hero {
                flex-direction: column;
                text-align: center;
                padding: 42px 24px;
            }

            .cd-card-grid {
                grid-template-columns: 1fr;
                padding: 0 24px 28px;
            }

            .cd-message,
            .cd-manual-page {
                margin: 0 24px 24px;
                padding: 24px;
            }

            .cd-message {
                flex-direction: column;
                text-align: center;
            }
        }
        
        .cd-card.teal {
            border-color: #00897b;
        }
        
        .cd-card.teal h2,
        .cd-card.teal .dashicons {
            color: #00897b;
        }
        
        .cd-card.teal .cd-icon {
            background: rgba(0,137,123,.12);
        }
        
        .cd-card.teal .cd-button {
            background: #00897b;
        }
    </style>

    <?php
}
add_action('admin_head', 'cd_admin_styles');