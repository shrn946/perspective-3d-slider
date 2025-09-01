<?php
/*
Plugin Name: WP 3D Image Slider
Description: 3D image slider with admin settings for image uploads, drag-drop reorder, remove option, and slider controls.
Version: 2.6
Author: WP DESIGN LAB
*/

if (!defined('ABSPATH')) exit;

/* ---------------- Register Settings ---------------- */
function wp3dslider_register_settings() {
    register_setting('wp3dslider_options_group', 'wp3dslider_images');
    register_setting('wp3dslider_options_group', 'wp3dslider_perspective', ['default' => 800]);
    register_setting('wp3dslider_options_group', 'wp3dslider_persp_x', ['default' => 50]);
    register_setting('wp3dslider_options_group', 'wp3dslider_persp_y', ['default' => 50]);
    register_setting('wp3dslider_options_group', 'wp3dslider_width', ['default' => 50]);   // NEW
    register_setting('wp3dslider_options_group', 'wp3dslider_height', ['default' => 50]);  // NEW
    register_setting('wp3dslider_options_group', 'wp3dslider_backface', ['default' => 1]);
    register_setting('wp3dslider_options_group', 'wp3dslider_overflow', ['default' => 1]);
    register_setting('wp3dslider_options_group', 'wp3dslider_nav', ['default' => 1]);
}
add_action('admin_init', 'wp3dslider_register_settings');

/* ---------------- Normalize images helper ---------------- */
function wp3dslider_normalize_images($stored) {
    $imgs = [];
    if (is_array($stored)) {
        foreach ($stored as $img) {
            if (is_string($img) && $img !== '') {
                $imgs[] = $img;
            }
        }
    } elseif (is_string($stored)) {
        $parts = array_filter(explode(',', $stored));
        foreach ($parts as $p) {
            $imgs[] = trim($p);
        }
    }
    return $imgs;
}

/* ---------------- Admin Menu ---------------- */
function wp3dslider_add_admin_menu() {
    add_options_page(
        '3D Slider Settings',
        '3D Slider',
        'manage_options',
        'wp3dslider',
        'wp3dslider_render_admin_page'
    );
}
add_action('admin_menu', 'wp3dslider_add_admin_menu');

/* ---------------- Admin Page ---------------- */
function wp3dslider_render_admin_page() {
    $stored = get_option('wp3dslider_images');
    $imgs   = wp3dslider_normalize_images($stored);
    ?>
    <div class="wrap">
        <h1>3D Slider Settings</h1>
		
		<p style="font-size:16px; color:#333; line-height:1.5;">
Experience an interactive 3D image carousel on your site with just one line.  
Use this shortcode to display the slider anywhere:  
<strong style="color:#0073aa;">[3d_slider]</strong>

</p>
		
        <form method="post" action="options.php">
            <?php settings_fields('wp3dslider_options_group'); ?>
            <?php do_settings_sections('wp3dslider_options_group'); ?>

            <h2>Upload Slider Images</h2>
            <p>Upload, remove, and drag to reorder images.</p>
            <input type="hidden" id="wp3dslider_images" name="wp3dslider_images"
                   value="<?php echo esc_attr(is_array($stored) ? implode(',', $imgs) : $stored); ?>">

            <button type="button" class="button wp3dslider-upload">Upload / Select Images</button>
            
            <ul id="wp3dslider-preview" class="wp3dslider-preview-list">
                <?php foreach ($imgs as $img): ?>
                    <li class="wp3dslider-preview-item" data-url="<?php echo esc_url($img); ?>">
                        <img src="<?php echo esc_url($img); ?>" />
                        <span class="wp3dslider-remove">&times;</span>
                    </li>
                <?php endforeach; ?>
            </ul>

            <h2>Slider Options</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Width (vmin)</th>
                    <td>
                        <input type="number" name="wp3dslider_width"
                               value="<?php echo esc_attr(get_option('wp3dslider_width', 50)); ?>"
                               min="10" max="200"> vmin
                    </td>
                </tr>
                <tr>
                    <th scope="row">Height (vmin)</th>
                    <td>
                        <input type="number" name="wp3dslider_height"
                               value="<?php echo esc_attr(get_option('wp3dslider_height', 50)); ?>"
                               min="10" max="200"> vmin
                    </td>
                </tr>
                <tr>
                    <th scope="row">Perspective</th>
                    <td>
                        <input type="range" name="wp3dslider_perspective"
                               value="<?php echo esc_attr(get_option('wp3dslider_perspective', 800)); ?>"
                               min="100" max="2000" step="10"
                               oninput="this.nextElementSibling.value = this.value">
                        <output><?php echo esc_attr(get_option('wp3dslider_perspective', 800)); ?></output> px
                    </td>
                </tr>
                <tr>
                    <th scope="row">Perspective Origin X (%)</th>
                    <td><input type="number" name="wp3dslider_persp_x"
                               value="<?php echo esc_attr(get_option('wp3dslider_persp_x', 50)); ?>"
                               min="-200" max="200"></td>
                </tr>
                <tr>
                    <th scope="row">Perspective Origin Y (%)</th>
                    <td><input type="number" name="wp3dslider_persp_y"
                               value="<?php echo esc_attr(get_option('wp3dslider_persp_y', 50)); ?>"
                               min="-200" max="200"></td>
                </tr>
                <tr>
                    <th scope="row">Backface Visibility</th>
                    <td><input type="checkbox" name="wp3dslider_backface" value="1"
                            <?php checked(1, get_option('wp3dslider_backface', 1)); ?>> Enable</td>
                </tr>
                <tr>
                    <th scope="row">Overflow</th>
                    <td><input type="checkbox" name="wp3dslider_overflow" value="1"
                            <?php checked(1, get_option('wp3dslider_overflow', 1)); ?>> Enable</td>
                </tr>
                <tr>
                    <th scope="row">Navigation Buttons</th>
                    <td><input type="checkbox" name="wp3dslider_nav" value="1"
                            <?php checked(1, get_option('wp3dslider_nav', 1)); ?>> Enable</td>
                </tr>
            </table>

            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

/* ---------------- Enqueue Admin Scripts ---------------- */
function wp3dslider_admin_scripts($hook) {
    if ($hook !== 'settings_page_wp3dslider') return;
    wp_enqueue_media();
    wp_enqueue_script('jquery-ui-sortable');
    wp_enqueue_style('wp3dslider-admin-style', plugins_url('admin.css', __FILE__));
    wp_enqueue_script('wp3dslider-admin', plugins_url('wp3dslider-admin.js', __FILE__), ['jquery', 'jquery-ui-sortable'], null, true);
}
add_action('admin_enqueue_scripts', 'wp3dslider_admin_scripts');

/* ---------------- Shortcode ---------------- */
function wp3dslider_render_shortcode() {
	  if (is_admin()) {
        return ''; // or return '<p>Preview disabled in admin.</p>';
    }
    wp_enqueue_style('wp3dslider-style', plugins_url('style.css', __FILE__));
    wp_enqueue_script('wp3dslider-script', plugins_url('script.js', __FILE__), [], null, true);

    $stored = get_option('wp3dslider_images');
    $imgs   = wp3dslider_normalize_images($stored);

    $slides_html = '';
    if ($imgs) {
        foreach ($imgs as $url) {
            $slides_html .= '<div style="background-image:url(' . esc_url($url) . ')"></div>';
        }
    }

    $width       = intval(get_option('wp3dslider_width', 50));
    $height      = intval(get_option('wp3dslider_height', 50));
    $perspective = intval(get_option('wp3dslider_perspective', 800));
    $persp_x     = intval(get_option('wp3dslider_persp_x', 50));
    $persp_y     = intval(get_option('wp3dslider_persp_y', 50));
    $backface    = get_option('wp3dslider_backface', 1);
    $overflow    = get_option('wp3dslider_overflow', 1);
    $nav         = get_option('wp3dslider_nav', 1);

    ob_start(); ?>
    <div class="wp3dslider-root <?php echo $backface ? 'wp3d-show-backface' : ''; ?> <?php echo $overflow ? 'wp3d-allow-overflow' : ''; ?>">
        <div class="slider3d"
             style="width:<?php echo $width; ?>vmin; height:<?php echo $height; ?>vmin;
                    perspective:<?php echo $perspective; ?>px;
                    perspective-origin:<?php echo $persp_x; ?>% <?php echo $persp_y; ?>%;">
            <div class="slider3d_wrap">
                <?php echo $slides_html; ?>
            </div>
        </div>
        <?php if ($nav): ?>
            <div class="slider3d_left">prev</div>
            <div class="slider3d_right">next</div>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('3d_slider', 'wp3dslider_render_shortcode');

