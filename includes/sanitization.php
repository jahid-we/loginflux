<?php
/**
 * Sanitization
 *
 * @package Loginflux
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Clamp an integer setting value within a safe inclusive range.
 *
 * @param mixed $value   Raw input value.
 * @param int   $min     Minimum allowed value.
 * @param int   $max     Maximum allowed value.
 * @param int   $default Fallback default when value is empty or unset.
 * @return int
 */
function jzlf_clamp_int( $value, $min, $max, $default ) {
    if ( '' === $value || null === $value || ! is_numeric( $value ) ) {
        return $default;
    }

    $int = (int) $value;

    if ( $int < $min ) {
        return $min;
    }

    if ( $int > $max ) {
        return $max;
    }

    return $int;
}

/**
 * Sanitize a hex color and fall back to a default when invalid.
 *
 * @param mixed  $value   Raw color value.
 * @param string $default Valid default hex color.
 * @return string
 */
function jzlf_sanitize_hex_with_default( $value, $default ) {
    if ( ! is_string( $value ) ) {
        return $default;
    }

    $sanitized = sanitize_hex_color( $value );

    return $sanitized ? $sanitized : $default;
}

/**
 * Sanitize a CSS color value (hex, rgb/rgba, hsl/hsla, or transparent).
 * Prevents CSS injection when outputting into inline stylesheets.
 *
 * @param mixed  $value   Raw color value.
 * @param string $default Valid default CSS color.
 * @return string
 */
function jzlf_sanitize_css_color( $value, $default = 'rgba(255, 255, 255, 0.45)' ) {
    if ( ! is_string( $value ) ) {
        return $default;
    }

    $trimmed = trim( $value );

    if ( '' === $trimmed ) {
        return $default;
    }

    if ( 'transparent' === strtolower( $trimmed ) ) {
        return 'transparent';
    }

    // 3, 4, 6, or 8 digit hex color.
    $hex = sanitize_hex_color( $trimmed );
    if ( $hex ) {
        return $hex;
    }

    if ( preg_match( '/^#[0-9a-fA-F]{4}$/', $trimmed ) || preg_match( '/^#[0-9a-fA-F]{8}$/', $trimmed ) ) {
        return $trimmed;
    }

    // rgb() / rgba() with numeric or percentage channels.
    if ( preg_match( '/^rgba?\(\s*\d{1,3}%?\s*,\s*\d{1,3}%?\s*,\s*\d{1,3}%?(?:\s*,\s*(?:0|1|0?\.\d+))?\s*\)$/i', $trimmed ) ) {
        return $trimmed;
    }

    // hsl() / hsla().
    if ( preg_match( '/^hsla?\(\s*\d{1,3}(?:\.\d+)?(?:deg|rad|turn)?\s*,\s*\d{1,3}(?:\.\d+)?%\s*,\s*\d{1,3}(?:\.\d+)?%(?:\s*,\s*(?:0|1|0?\.\d+))?\s*\)$/i', $trimmed ) ) {
        return $trimmed;
    }

    return $default;
}

/**
 * Safely format a URL for use inside CSS url('...').
 *
 * @param string $url Raw URL.
 * @return string Empty string when invalid, otherwise safe URL.
 */
function jzlf_esc_css_url( $url ) {
    if ( ! is_string( $url ) || '' === trim( $url ) ) {
        return '';
    }

    $clean = esc_url_raw( trim( $url ), [ 'http', 'https' ] );

    if ( '' === $clean ) {
        return '';
    }

    // Escape characters that could break out of a single-quoted CSS url('...').
    return str_replace( [ '\\', "'", '"', '(', ')', "\r", "\n" ], [ '%5C', '%27', '%22', '%28', '%29', '', '' ], $clean );
}

/**
 * Sanitize Settings
 *
 * @param array $input Raw form input.
 * @return array Sanitized settings.
 */
function jzlf_sanitize_settings( $input ) {
    $sanitized = [];

    if ( ! is_array( $input ) ) {
        return $sanitized;
    }

    // Logo & Branding
    $sanitized['logo']          = isset( $input['logo'] ) ? esc_url_raw( $input['logo'], [ 'http', 'https' ] ) : '';
    $sanitized['logo_width']    = jzlf_clamp_int( $input['logo_width'] ?? null, 20, 400, 160 );
    $sanitized['logo_height']   = jzlf_clamp_int( $input['logo_height'] ?? null, 20, 300, 50 );
    $sanitized['form_subtitle'] = isset( $input['form_subtitle'] ) ? sanitize_text_field( $input['form_subtitle'] ) : '';

    // Background & Visual Effects
    $sanitized['bg_image']         = isset( $input['bg_image'] ) ? esc_url_raw( $input['bg_image'], [ 'http', 'https' ] ) : '';

    // Animation Master Enable
    $anim_enabled                  = ! empty( $input['animation_enable'] ) || ! empty( $input['aurora_enable'] );
    $sanitized['animation_enable'] = $anim_enabled ? '1' : '0';
    $sanitized['aurora_enable']    = $sanitized['animation_enable']; // backward compatibility

    // Animation Style Selection
    $valid_anim_types              = [ '1', '2', '3', '4', '5', '6', '7', '8' ];
    $sanitized['animation_type']   = ( isset( $input['animation_type'] ) && in_array( (string) $input['animation_type'], $valid_anim_types, true ) ) ? (string) $input['animation_type'] : '3';

    // Animation 1 (Pulse Orb & Cyber Grid)
    $sanitized['anim1_bg']         = jzlf_sanitize_hex_with_default( $input['anim1_bg'] ?? '', '#090d16' );
    $sanitized['anim1_color_1']    = jzlf_sanitize_hex_with_default( $input['anim1_color_1'] ?? '', '#3b82f6' );
    $sanitized['anim1_color_2']    = jzlf_sanitize_hex_with_default( $input['anim1_color_2'] ?? '', '#ec4899' );
    $sanitized['anim1_speed']      = jzlf_clamp_int( $input['anim1_speed'] ?? null, 3, 60, 12 );
    $sanitized['anim1_grid']       = ! empty( $input['anim1_grid'] ) ? '1' : '0';

    // Animation 2 (Nebula Glow & Noise)
    $sanitized['anim2_bg']         = jzlf_sanitize_hex_with_default( $input['anim2_bg'] ?? '', '#0b0f19' );
    $sanitized['anim2_color_1']    = jzlf_sanitize_hex_with_default( $input['anim2_color_1'] ?? '', '#06b6d4' );
    $sanitized['anim2_color_2']    = jzlf_sanitize_hex_with_default( $input['anim2_color_2'] ?? '', '#8b5cf6' );
    $sanitized['anim2_color_3']    = jzlf_sanitize_hex_with_default( $input['anim2_color_3'] ?? '', '#f43f5e' );
    $sanitized['anim2_speed']      = jzlf_clamp_int( $input['anim2_speed'] ?? null, 3, 60, 10 );
    $sanitized['anim2_noise']      = ! empty( $input['anim2_noise'] ) ? '1' : '0';

    // Animation 3 (Aurora Gradient Flow)
    $sanitized['bg_color']         = jzlf_sanitize_hex_with_default( $input['bg_color'] ?? '', '#030712' );
    $sanitized['aurora_color_1']   = jzlf_sanitize_hex_with_default( $input['aurora_color_1'] ?? '', '#030712' );
    $sanitized['aurora_color_2']   = jzlf_sanitize_hex_with_default( $input['aurora_color_2'] ?? '', '#1e1b4b' );
    $sanitized['aurora_color_3']   = jzlf_sanitize_hex_with_default( $input['aurora_color_3'] ?? '', '#0284c7' );
    $sanitized['aurora_color_4']   = jzlf_sanitize_hex_with_default( $input['aurora_color_4'] ?? '', '#4f46e5' );
    $sanitized['aurora_speed']     = jzlf_clamp_int( $input['aurora_speed'] ?? null, 3, 60, 15 );

    // Animation 4 (Ambient Mesh Spin)
    $sanitized['anim4_bg']         = jzlf_sanitize_hex_with_default( $input['anim4_bg'] ?? '', '#0f172a' );
    $sanitized['anim4_color_1']    = jzlf_sanitize_hex_with_default( $input['anim4_color_1'] ?? '', '#818cf8' );
    $sanitized['anim4_color_2']    = jzlf_sanitize_hex_with_default( $input['anim4_color_2'] ?? '', '#c084fc' );
    $sanitized['anim4_color_3']    = jzlf_sanitize_hex_with_default( $input['anim4_color_3'] ?? '', '#38bdf8' );
    $sanitized['anim4_speed']      = jzlf_clamp_int( $input['anim4_speed'] ?? null, 3, 60, 20 );

    // Animation 5 (Cosmic Starfield & Stardust)
    $sanitized['anim5_bg']         = jzlf_sanitize_hex_with_default( $input['anim5_bg'] ?? '', '#050814' );
    $sanitized['anim5_color_1']    = jzlf_sanitize_hex_with_default( $input['anim5_color_1'] ?? '', '#6366f1' );
    $sanitized['anim5_color_2']    = jzlf_sanitize_hex_with_default( $input['anim5_color_2'] ?? '', '#38bdf8' );
    $sanitized['anim5_speed']      = jzlf_clamp_int( $input['anim5_speed'] ?? null, 3, 60, 18 );
    $sanitized['anim5_stars']      = ! empty( $input['anim5_stars'] ) ? '1' : '0';

    // Animation 6 (Holographic Prism & Cyber Waves)
    $sanitized['anim6_bg']         = jzlf_sanitize_hex_with_default( $input['anim6_bg'] ?? '', '#0a0618' );
    $sanitized['anim6_color_1']    = jzlf_sanitize_hex_with_default( $input['anim6_color_1'] ?? '', '#f43f5e' );
    $sanitized['anim6_color_2']    = jzlf_sanitize_hex_with_default( $input['anim6_color_2'] ?? '', '#8b5cf6' );
    $sanitized['anim6_color_3']    = jzlf_sanitize_hex_with_default( $input['anim6_color_3'] ?? '', '#06b6d4' );
    $sanitized['anim6_speed']      = jzlf_clamp_int( $input['anim6_speed'] ?? null, 3, 60, 14 );
    $sanitized['anim6_lines']      = ! empty( $input['anim6_lines'] ) ? '1' : '0';

    // Animation 7 (Retro Synthwave & Neon Horizon)
    $sanitized['anim7_bg']         = jzlf_sanitize_hex_with_default( $input['anim7_bg'] ?? '', '#090514' );
    $sanitized['anim7_color_1']    = jzlf_sanitize_hex_with_default( $input['anim7_color_1'] ?? '', '#ff2a85' );
    $sanitized['anim7_color_2']    = jzlf_sanitize_hex_with_default( $input['anim7_color_2'] ?? '', '#00f2fe' );
    $sanitized['anim7_speed']      = jzlf_clamp_int( $input['anim7_speed'] ?? null, 3, 60, 12 );
    $sanitized['anim7_sun']        = ! empty( $input['anim7_sun'] ) ? '1' : '0';

    // Animation 8 (Liquid Morphing Blobs)
    $sanitized['anim8_bg']         = jzlf_sanitize_hex_with_default( $input['anim8_bg'] ?? '', '#030712' );
    $sanitized['anim8_color_1']    = jzlf_sanitize_hex_with_default( $input['anim8_color_1'] ?? '', '#6366f1' );
    $sanitized['anim8_color_2']    = jzlf_sanitize_hex_with_default( $input['anim8_color_2'] ?? '', '#ec4899' );
    $sanitized['anim8_color_3']    = jzlf_sanitize_hex_with_default( $input['anim8_color_3'] ?? '', '#06b6d4' );
    $sanitized['anim8_speed']      = jzlf_clamp_int( $input['anim8_speed'] ?? null, 3, 60, 16 );
    $sanitized['anim8_blur']       = jzlf_clamp_int( $input['anim8_blur'] ?? null, 20, 120, 60 );

    // Theme Colors & Styling
    $sanitized['primary_color']    = jzlf_sanitize_hex_with_default( $input['primary_color'] ?? '', '#6366f1' );
    $sanitized['hover_color']      = jzlf_sanitize_hex_with_default( $input['hover_color'] ?? '', '#4f46e5' );
    $sanitized['text_color']       = jzlf_sanitize_hex_with_default( $input['text_color'] ?? '', '#0f172a' );
    $sanitized['card_bg_color']    = jzlf_sanitize_css_color( $input['card_bg_color'] ?? '', 'rgba(255, 255, 255, 0.45)' );
    $sanitized['card_blur']        = jzlf_clamp_int( $input['card_blur'] ?? null, 0, 60, 28 );
    $sanitized['border_radius']    = jzlf_clamp_int( $input['border_radius'] ?? null, 0, 50, 24 );

    // Form Controls & Visibility
    $sanitized['hide_lost_password']   = ! empty( $input['hide_lost_password'] ) ? '1' : '0';
    $sanitized['hide_back_to_blog']    = ! empty( $input['hide_back_to_blog'] ) ? '1' : '0';
    $sanitized['hide_remember_me']     = ! empty( $input['hide_remember_me'] ) ? '1' : '0';
    $sanitized['hide_lang_switcher']   = ! empty( $input['hide_lang_switcher'] ) ? '1' : '0';
    $sanitized['username_placeholder'] = isset( $input['username_placeholder'] ) ? sanitize_text_field( $input['username_placeholder'] ) : '';
    $sanitized['password_placeholder'] = isset( $input['password_placeholder'] ) ? sanitize_text_field( $input['password_placeholder'] ) : '';
    $sanitized['footer_text']          = isset( $input['footer_text'] ) ? wp_kses_post( $input['footer_text'] ) : '';

    return $sanitized;
}