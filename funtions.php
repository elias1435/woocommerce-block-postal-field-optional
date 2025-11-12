<?php

add_filter( 'woocommerce_checkout_fields', function( $fields ) {
	if ( isset( $fields['billing']['billing_postcode'] ) ) {
		$fields['billing']['billing_postcode']['required'] = false;
	}
	if ( isset( $fields['shipping']['shipping_postcode'] ) ) {
		$fields['shipping']['shipping_postcode']['required'] = false;
	}
	return $fields;
}, 20 );


/**
 * Make postcode optional for ALL countries (Checkout Block + classic).
 * Put in a small plugin or your child theme's functions.php
 */
add_filter( 'woocommerce_get_country_locale_base', function( $locale ) {
	if ( isset( $locale['postcode'] ) ) {
		$locale['postcode']['required'] = false;
	} else {
		$locale['postcode'] = array( 'required' => false );
	}
	return $locale;
}, 999 );

/**
 * Also override every per-country locale Woo defines.
 */
add_filter( 'woocommerce_get_country_locale', function( $locale ) {
	foreach ( $locale as $country_code => &$fields ) {
		if ( isset( $fields['postcode'] ) ) {
			$fields['postcode']['required'] = false;
		} else {
			$fields['postcode'] = array( 'required' => false );
		}
	}
	return $locale;
}, 999 );


add_filter( 'woocommerce_postcode_is_valid', function( $is_valid, $postcode, $country ) {
    // Allow empty always; if not empty, keep core validation.
    if ( '' === trim( (string) $postcode ) ) {
        return true;
    }
    return $is_valid;
}, 10, 3 );
