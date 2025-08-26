<?php
/**
 * Plugin Name: Image Rotation Wordpress
 * Description: Upload unlimited images via admin panel. Each image gets its own shortcode [propeller_image id="123"] with js rotation effect.
 * Version: 4.2
 * Author: Hassan
 */

if (!defined('ABSPATH')) exit;

define('PD_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * Enqueue frontend assets
 */
function pd_enqueue_assets() {
    wp_enqueue_script('pd-propeller', PD_PLUGIN_URL . 'propeller.min.js', array(), null, true);
}
add_action('wp_enqueue_scripts', 'pd_enqueue_assets');

/**
 * Shortcode [propeller_image id="123"]
 */
function pd_propeller_image_shortcode($atts) {
	  if (is_admin()) {
        return ''; // or return '<p>Preview disabled in admin.</p>';
    }
    $atts = shortcode_atts(array(
        'id' => ''
    ), $atts, 'propeller_image');

    $images = get_option('pd_images', array());
    $id = sanitize_text_field($atts['id']);

    if (empty($id) || empty($images[$id]['url'])) return '';

    $src     = esc_url($images[$id]['url']);
    $inertia = isset($images[$id]['inertia']) ? floatval($images[$id]['inertia']) : 0.99;

    ob_start(); ?>
    <div class="propeller-effect" data-inertia="<?php echo esc_attr($inertia); ?>">
        <img src="<?php echo $src; ?>" />
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function(){
            document.querySelectorAll(".propeller-effect").forEach(function(el){
                let img = el.querySelector("img");
                let inertia = parseFloat(el.getAttribute("data-inertia")) || 0.99;
                new Propeller(img, {
                    inertia: inertia,
                    speed: 0
                });
            });
        });
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('propeller_image', 'pd_propeller_image_shortcode');

/**
 * Admin Menu
 */
function pd_register_admin_menu() {
    add_options_page(
        'Propeller Display Settings',
        'Image Rotation Wordpress',
        'manage_options',
        'propeller-display',
        'pd_render_admin_page'
    );
}
add_action('admin_menu', 'pd_register_admin_menu');

/**
 * Register settings
 */
function pd_register_settings() {
    register_setting('pd_settings_group', 'pd_images');
}
add_action('admin_init', 'pd_register_settings');

/**
 * Admin Scripts
 */
function pd_admin_assets($hook) {
    if ($hook !== 'settings_page_propeller-display') return;
    wp_enqueue_media();
    wp_enqueue_script('pd-admin', PD_PLUGIN_URL . 'pd-admin.js', array('jquery'), null, true);
    wp_enqueue_style('pd-admin-style', PD_PLUGIN_URL . 'pd-admin.css');
}
add_action('admin_enqueue_scripts', 'pd_admin_assets');

/**
 * Admin Page
 */
function pd_render_admin_page() {
    $images = get_option('pd_images', array());
    if (!is_array($images)) $images = array();
    ?>
    <div class="wrap">
        <h1> Display Settings</h1>
        <form method="post" action="options.php">
            <?php settings_fields('pd_settings_group'); ?>

            <p><button type="button" id="pd-add-image" class="button button-primary">+ Add Image</button></p>

            <ul id="pd-images-list">
                <?php foreach ($images as $id => $data): 
                    $url     = isset($data['url']) ? $data['url'] : '';
                    $inertia = isset($data['inertia']) ? $data['inertia'] : 0.99;
                ?>
                    <li>
                        <input type="hidden" name="pd_images[<?php echo esc_attr($id); ?>][url]" value="<?php echo esc_url($url); ?>" class="pd-image-input" />
                        <img src="<?php echo esc_url($url); ?>" class="pd-preview" />
                        
                        <label>
                            Inertia:
                            <select name="pd_images[<?php echo esc_attr($id); ?>][inertia]">
                                <option value="0.99" <?php selected($inertia, 0.99); ?>>0.99 (Realistic)</option>
                                <option value="1" <?php selected($inertia, 1); ?>>1 (Infinite)</option>
                            </select>
                        </label>

                        <code>[propeller_image id="<?php echo esc_attr($id); ?>"]</code>
                        <button type="button" class="button pd-upload">Change</button>
                        <button type="button" class="button pd-remove">Remove</button>
                    </li>
                <?php endforeach; ?>
            </ul>

            <?php submit_button('Save Changes'); ?>
        </form>
    </div>
    <?php
}
