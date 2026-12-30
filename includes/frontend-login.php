<?php
/**
 * Frontend Login Page Customization
 *
 * @package Loginflux
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Filter Login Body Classes
 *
 * @param array $classes Array of login body classes.
 * @return array
 */
function jzlf_login_body_class( $classes ) {
    $settings = jzlf_get_settings();

    if ( ! empty( $settings['bg_image'] ) ) {
        $classes[] = 'loginflux-has-bg-image';
    } elseif ( ! empty( $settings['animation_enable'] ) && '1' === (string) $settings['animation_enable'] ) {
        $anim_type = ! empty( $settings['animation_type'] ) ? (string) $settings['animation_type'] : '3';
        switch ( $anim_type ) {
            case '1':
                $classes[] = 'loginflux-anim-1-active';
                if ( empty( $settings['anim1_grid'] ) || '1' !== (string) $settings['anim1_grid'] ) {
                    $classes[] = 'loginflux-grid-disabled';
                }
                break;
            case '2':
                $classes[] = 'loginflux-anim-2-active';
                if ( empty( $settings['anim2_noise'] ) || '1' !== (string) $settings['anim2_noise'] ) {
                    $classes[] = 'loginflux-noise-disabled';
                }
                break;
            case '4':
                $classes[] = 'loginflux-anim-4-active';
                break;
            case '5':
                $classes[] = 'loginflux-anim-5-active';
                if ( empty( $settings['anim5_stars'] ) || '1' !== (string) $settings['anim5_stars'] ) {
                    $classes[] = 'loginflux-stars-disabled';
                }
                break;
            case '6':
                $classes[] = 'loginflux-anim-6-active';
                if ( empty( $settings['anim6_lines'] ) || '1' !== (string) $settings['anim6_lines'] ) {
                    $classes[] = 'loginflux-lines-disabled';
                }
                break;
            case '7':
                $classes[] = 'loginflux-anim-7-active';
                if ( empty( $settings['anim7_sun'] ) || '1' !== (string) $settings['anim7_sun'] ) {
                    $classes[] = 'loginflux-sun-disabled';
                }
                break;
            case '8':
                $classes[] = 'loginflux-anim-8-active';
                break;
            case '3':
            default:
                $classes[] = 'loginflux-anim-3-active';
                $classes[] = 'loginflux-aurora-active';
                break;
        }
    }

    // Element Visibility Classes
    if ( ! empty( $settings['hide_lost_password'] ) && '1' === (string) $settings['hide_lost_password'] ) {
        $classes[] = 'loginflux-hide-lost-password';
    }
    if ( ! empty( $settings['hide_back_to_blog'] ) && '1' === (string) $settings['hide_back_to_blog'] ) {
        $classes[] = 'loginflux-hide-back-to-blog';
    }
    if ( ! empty( $settings['hide_remember_me'] ) && '1' === (string) $settings['hide_remember_me'] ) {
        $classes[] = 'loginflux-hide-remember-me';
    }
    if ( ! empty( $settings['hide_lang_switcher'] ) && '1' === (string) $settings['hide_lang_switcher'] ) {
        $classes[] = 'loginflux-hide-lang-switcher';
    }

    return $classes;
}
add_filter( 'login_body_class', 'jzlf_login_body_class' );

/**
 * Enqueue Login Page CSS & Dynamic Inline Styles
 */
function jzlf_login_enqueue_style() {
    $settings = jzlf_get_settings();

    wp_enqueue_style(
        'loginflux-login-style',
        LOGINFLUX_URL . 'css/loginflux-style.css',
        [],
        LOGINFLUX_VERSION
    );

    // Calculate dynamic branding & form values safely for CSS context.
    $default_logo  = jzlf_esc_css_url( LOGINFLUX_URL . 'images/logo.png' );
    $logo_url      = ! empty( $settings['logo'] ) ? jzlf_esc_css_url( $settings['logo'] ) : $default_logo;
    if ( '' === $logo_url ) {
        $logo_url = $default_logo;
    }

    $logo_width    = jzlf_clamp_int( $settings['logo_width'] ?? null, 20, 400, 160 ) . 'px';
    $logo_height   = jzlf_clamp_int( $settings['logo_height'] ?? null, 20, 300, 50 ) . 'px';
    $primary_color = jzlf_sanitize_hex_with_default( $settings['primary_color'] ?? '', '#6366f1' );
    $hover_color   = jzlf_sanitize_hex_with_default( $settings['hover_color'] ?? '', '#4f46e5' );
    $text_color    = jzlf_sanitize_hex_with_default( $settings['text_color'] ?? '', '#0f172a' );
    $card_bg       = jzlf_sanitize_css_color( $settings['card_bg_color'] ?? '', 'rgba(255, 255, 255, 0.45)' );
    $card_blur     = jzlf_clamp_int( $settings['card_blur'] ?? null, 0, 60, 28 ) . 'px';
    $border_radius = jzlf_clamp_int( $settings['border_radius'] ?? null, 0, 50, 24 ) . 'px';

    $vars = [
        "--loginflux-primary: {$primary_color};",
        "--loginflux-primary-hover: {$hover_color};",
        "--loginflux-text: {$text_color};",
        "--loginflux-card-bg: {$card_bg};",
        "--loginflux-card-blur: {$card_blur};",
        "--loginflux-radius: {$border_radius};",
        "--loginflux-logo: url('{$logo_url}');",
        "--loginflux-logo-width: {$logo_width};",
        "--loginflux-logo-height: {$logo_height};",
    ];

    // Emit background image variable OR only the active animation's variables.
    $bg_img_url = ! empty( $settings['bg_image'] ) ? jzlf_esc_css_url( $settings['bg_image'] ) : '';

    if ( '' !== $bg_img_url ) {
        $vars[] = "--loginflux-bg-img: url('{$bg_img_url}');";
    } elseif ( ! empty( $settings['animation_enable'] ) && '1' === (string) $settings['animation_enable'] ) {
        $anim_type = ! empty( $settings['animation_type'] ) ? (string) $settings['animation_type'] : '3';

        switch ( $anim_type ) {
            case '1':
                $vars[] = '--loginflux-anim1-bg: ' . jzlf_sanitize_hex_with_default( $settings['anim1_bg'] ?? '', '#090d16' ) . ';';
                $vars[] = '--loginflux-anim1-color1: ' . jzlf_sanitize_hex_with_default( $settings['anim1_color_1'] ?? '', '#3b82f6' ) . ';';
                $vars[] = '--loginflux-anim1-color2: ' . jzlf_sanitize_hex_with_default( $settings['anim1_color_2'] ?? '', '#ec4899' ) . ';';
                $vars[] = '--loginflux-anim1-speed: ' . jzlf_clamp_int( $settings['anim1_speed'] ?? null, 3, 60, 12 ) . 's;';
                break;
            case '2':
                $vars[] = '--loginflux-anim2-bg: ' . jzlf_sanitize_hex_with_default( $settings['anim2_bg'] ?? '', '#0b0f19' ) . ';';
                $vars[] = '--loginflux-anim2-color1: ' . jzlf_sanitize_hex_with_default( $settings['anim2_color_1'] ?? '', '#06b6d4' ) . ';';
                $vars[] = '--loginflux-anim2-color2: ' . jzlf_sanitize_hex_with_default( $settings['anim2_color_2'] ?? '', '#8b5cf6' ) . ';';
                $vars[] = '--loginflux-anim2-color3: ' . jzlf_sanitize_hex_with_default( $settings['anim2_color_3'] ?? '', '#f43f5e' ) . ';';
                $vars[] = '--loginflux-anim2-speed: ' . jzlf_clamp_int( $settings['anim2_speed'] ?? null, 3, 60, 10 ) . 's;';
                break;
            case '4':
                $vars[] = '--loginflux-anim4-bg: ' . jzlf_sanitize_hex_with_default( $settings['anim4_bg'] ?? '', '#0f172a' ) . ';';
                $vars[] = '--loginflux-anim4-color1: ' . jzlf_sanitize_hex_with_default( $settings['anim4_color_1'] ?? '', '#818cf8' ) . ';';
                $vars[] = '--loginflux-anim4-color2: ' . jzlf_sanitize_hex_with_default( $settings['anim4_color_2'] ?? '', '#c084fc' ) . ';';
                $vars[] = '--loginflux-anim4-color3: ' . jzlf_sanitize_hex_with_default( $settings['anim4_color_3'] ?? '', '#38bdf8' ) . ';';
                $vars[] = '--loginflux-anim4-speed: ' . jzlf_clamp_int( $settings['anim4_speed'] ?? null, 3, 60, 20 ) . 's;';
                break;
            case '5':
                $vars[] = '--loginflux-anim5-bg: ' . jzlf_sanitize_hex_with_default( $settings['anim5_bg'] ?? '', '#050814' ) . ';';
                $vars[] = '--loginflux-anim5-color1: ' . jzlf_sanitize_hex_with_default( $settings['anim5_color_1'] ?? '', '#6366f1' ) . ';';
                $vars[] = '--loginflux-anim5-color2: ' . jzlf_sanitize_hex_with_default( $settings['anim5_color_2'] ?? '', '#38bdf8' ) . ';';
                $vars[] = '--loginflux-anim5-speed: ' . jzlf_clamp_int( $settings['anim5_speed'] ?? null, 3, 60, 18 ) . 's;';
                break;
            case '6':
                $vars[] = '--loginflux-anim6-bg: ' . jzlf_sanitize_hex_with_default( $settings['anim6_bg'] ?? '', '#0a0618' ) . ';';
                $vars[] = '--loginflux-anim6-color1: ' . jzlf_sanitize_hex_with_default( $settings['anim6_color_1'] ?? '', '#f43f5e' ) . ';';
                $vars[] = '--loginflux-anim6-color2: ' . jzlf_sanitize_hex_with_default( $settings['anim6_color_2'] ?? '', '#8b5cf6' ) . ';';
                $vars[] = '--loginflux-anim6-color3: ' . jzlf_sanitize_hex_with_default( $settings['anim6_color_3'] ?? '', '#06b6d4' ) . ';';
                $vars[] = '--loginflux-anim6-speed: ' . jzlf_clamp_int( $settings['anim6_speed'] ?? null, 3, 60, 14 ) . 's;';
                break;
            case '7':
                $vars[] = '--loginflux-anim7-bg: ' . jzlf_sanitize_hex_with_default( $settings['anim7_bg'] ?? '', '#090514' ) . ';';
                $vars[] = '--loginflux-anim7-color1: ' . jzlf_sanitize_hex_with_default( $settings['anim7_color_1'] ?? '', '#ff2a85' ) . ';';
                $vars[] = '--loginflux-anim7-color2: ' . jzlf_sanitize_hex_with_default( $settings['anim7_color_2'] ?? '', '#00f2fe' ) . ';';
                $vars[] = '--loginflux-anim7-speed: ' . jzlf_clamp_int( $settings['anim7_speed'] ?? null, 3, 60, 12 ) . 's;';
                break;
            case '8':
                $vars[] = '--loginflux-anim8-bg: ' . jzlf_sanitize_hex_with_default( $settings['anim8_bg'] ?? '', '#030712' ) . ';';
                $vars[] = '--loginflux-anim8-color1: ' . jzlf_sanitize_hex_with_default( $settings['anim8_color_1'] ?? '', '#6366f1' ) . ';';
                $vars[] = '--loginflux-anim8-color2: ' . jzlf_sanitize_hex_with_default( $settings['anim8_color_2'] ?? '', '#ec4899' ) . ';';
                $vars[] = '--loginflux-anim8-color3: ' . jzlf_sanitize_hex_with_default( $settings['anim8_color_3'] ?? '', '#06b6d4' ) . ';';
                $vars[] = '--loginflux-anim8-speed: ' . jzlf_clamp_int( $settings['anim8_speed'] ?? null, 3, 60, 16 ) . 's;';
                $vars[] = '--loginflux-anim8-blur: ' . jzlf_clamp_int( $settings['anim8_blur'] ?? null, 20, 120, 60 ) . 'px;';
                break;
            case '3':
            default:
                $bg_color = jzlf_sanitize_hex_with_default( $settings['bg_color'] ?? '', '#030712' );
                $vars[]   = '--loginflux-bg-color: ' . $bg_color . ';';
                $vars[]   = '--loginflux-aurora-1: ' . jzlf_sanitize_hex_with_default( $settings['aurora_color_1'] ?? '', $bg_color ) . ';';
                $vars[]   = '--loginflux-aurora-2: ' . jzlf_sanitize_hex_with_default( $settings['aurora_color_2'] ?? '', '#1e1b4b' ) . ';';
                $vars[]   = '--loginflux-aurora-3: ' . jzlf_sanitize_hex_with_default( $settings['aurora_color_3'] ?? '', '#0284c7' ) . ';';
                $vars[]   = '--loginflux-aurora-4: ' . jzlf_sanitize_hex_with_default( $settings['aurora_color_4'] ?? '', '#4f46e5' ) . ';';
                $vars[]   = '--loginflux-aurora-speed: ' . jzlf_clamp_int( $settings['aurora_speed'] ?? null, 3, 60, 15 ) . 's;';
                break;
        }
    }

    $dynamic_css = ':root{' . implode( '', $vars ) . '}';

    wp_add_inline_style( 'loginflux-login-style', $dynamic_css );
}
add_action( 'login_enqueue_scripts', 'jzlf_login_enqueue_style' );

/**
 * Change Login Logo URL to Site Home
 */
function jzlf_login_logo_url() {
    return home_url( '/' );
}
add_filter( 'login_headerurl', 'jzlf_login_logo_url' );

/**
 * Change Login Logo Title / Header Text
 */
function jzlf_login_logo_title() {
    return get_bloginfo( 'name' );
}
add_filter( 'login_headertext', 'jzlf_login_logo_title' );

/**
 * Render Custom Subtitle below logo
 *
 * @param string $message Existing login header message.
 * @return string
 */
function jzlf_login_custom_subtitle( $message ) {
    $settings = jzlf_get_settings();

    if ( ! empty( $settings['form_subtitle'] ) ) {
        $subtitle_html = sprintf(
            '<div class="loginflux-custom-subtitle">%s</div>',
            esc_html( $settings['form_subtitle'] )
        );
        $message = $subtitle_html . $message;
    }

    return $message;
}
add_filter( 'login_message', 'jzlf_login_custom_subtitle' );

/**
 * Conditionally disable language switcher dropdown
 *
 * @param bool $display Whether to display the language switcher.
 * @return bool
 */
function jzlf_login_display_language_dropdown( $display ) {
    $settings = jzlf_get_settings();
    if ( ! empty( $settings['hide_lang_switcher'] ) && '1' === (string) $settings['hide_lang_switcher'] ) {
        return false;
    }
    return $display;
}
add_filter( 'login_display_language_dropdown', 'jzlf_login_display_language_dropdown' );

/**
 * Render Custom Placeholders and Custom Footer Content
 */
function jzlf_login_footer_customizations() {
    $settings = jzlf_get_settings();

    // Custom Input Placeholders via JS
    $user_placeholder = ! empty( $settings['username_placeholder'] ) ? $settings['username_placeholder'] : '';
    $pass_placeholder = ! empty( $settings['password_placeholder'] ) ? $settings['password_placeholder'] : '';
    $has_footer_text  = ! empty( $settings['footer_text'] );

    if ( '' === $user_placeholder && '' === $pass_placeholder && ! $has_footer_text ) {
        return;
    }

    // Custom Footer Text
    if ( $has_footer_text ) {
        echo '<div class="loginflux-custom-footer">' . wp_kses_post( $settings['footer_text'] ) . '</div>';
    }
    ?>
    <script>
    (function() {
        function lfInitFooterAndPlaceholders() {
            <?php if ( '' !== $user_placeholder ) : ?>
            var userField = document.getElementById('user_login');
            if (userField) {
                userField.setAttribute('placeholder', '<?php echo esc_js( $user_placeholder ); ?>');
            }
            <?php endif; ?>
            <?php if ( '' !== $pass_placeholder ) : ?>
            var passField = document.getElementById('user_pass');
            if (passField) {
                passField.setAttribute('placeholder', '<?php echo esc_js( $pass_placeholder ); ?>');
            }
            <?php endif; ?>
            <?php if ( $has_footer_text ) : ?>
            var loginBox = document.getElementById('login');
            var footerElem = document.querySelector('.loginflux-custom-footer');
            if (loginBox && footerElem && footerElem.parentNode !== loginBox) {
                loginBox.appendChild(footerElem);
            }
            <?php endif; ?>
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', lfInitFooterAndPlaceholders);
        } else {
            lfInitFooterAndPlaceholders();
        }
    })();
    </script>
    <?php
}
add_action( 'login_footer', 'jzlf_login_footer_customizations' );

