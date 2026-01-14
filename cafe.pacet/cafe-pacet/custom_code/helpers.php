<?php
/**
 * Custom Helper Functions for Cafe POS System
 * Created by developer team - various coding styles included
 * Last updated: January 2026
 */

// Function with detailed comments and mixed style
function formatPrice($price, $currency = 'Rp') {
    // Some developers like inline comments
    $formatted = number_format($price, 0, ',', '.'); // Indonesian format

    // Others prefer block comments
    /*
     * This function formats prices for display
     * Supports different currencies
     */
    return $currency . ' ' . $formatted;
}

// Another function with different indentation style
function    calculateDiscount($originalPrice, $discountPercent) {
    // Mixed spacing style - some developers do this
    $discountAmount = ($originalPrice * $discountPercent) / 100;

    // Return the discounted price
    return $originalPrice - $discountAmount;
}

/*
 * Class for handling cart operations
 * Written in a more object-oriented style
 */
class CartHelper {

    // Some developers use tabs, others spaces
    public static function getTotalItems($cartItems) {
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['quantity']; // Inline comment style
        }
        return $total;
    }

    // Method with different naming convention
    public static function calculate_cart_total($cart_items, $include_tax = true) {
        $subtotal = 0;

        // Loop through items
        foreach ($cart_items as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        // Add tax if required
        if ($include_tax) {
            $tax_rate = 0.10; // 10% tax
            $subtotal += $subtotal * $tax_rate;
        }

        return $subtotal;
    }
}

// Function with verbose comments
function validateEmailFormat($email) {
    // This is how some developers write validation
    // They add lots of comments to explain logic

    // First check if email is not empty
    if (empty($email)) {
        return false;
    }

    // Use PHP's built-in filter
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    // Additional custom validation could go here
    // For now, just return true
    return true;
}

// Arrow function style (PHP 7.4+)
$formatDate = fn($date) => date('d/m/Y', strtotime($date));

// Some developers mix styles in the same file
function mixedStyleFunction($param1, $param2) {
    // This function demonstrates mixed coding styles

    $result = [];

    // Some use single quotes
    $result['message'] = 'Processing data...';

    // Others use double quotes
    $result["status"] = "success";

    // Different ways to concatenate
    $result['full_message'] = $result['message'] . ' ' . $param1 . ' and ' . $param2;

    // Or using double quotes with variables
    $result["alternative"] = "Processing $param1 and $param2";

    return $result;
}

// Function with unusual formatting
function   unusualFormatting   (   $input   )   {
    // Some developers have weird spacing habits
    $output   =   strtoupper  (   $input   )   ;

    // They might add extra spaces everywhere
    return    $output    ;
}

// End of file - different comment styles
# Some use hash comments
// Others use double slash
/* Or block comments */