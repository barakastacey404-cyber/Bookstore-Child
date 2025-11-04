<?php
/**
 * Custom functionality for Book Store test assignment
 * ---------------------------------------------------
 * Features:
 *  - Registers a "Book" Custom Post Type
 *  - Displays Book details (title, author, ISBN, price)
 *  - Links to WooCommerce products using ISBN → SKU match
 *  - Adds "Buy with Stripe" button that adds item to cart
 *  - Auto redirects to checkout for a smooth Stripe test flow
 */

// ✅ 1. Register Custom Post Type: Book
function register_book_post_type() {
    $labels = array(
        'name'               => 'Books',
        'singular_name'      => 'Book',
        'menu_name'          => 'Books',
        'name_admin_bar'     => 'Book',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Book',
        'new_item'           => 'New Book',
        'edit_item'          => 'Edit Book',
        'view_item'          => 'View Book',
        'all_items'          => 'All Books',
        'search_items'       => 'Search Books',
        'not_found'          => 'No books found.',
        'not_found_in_trash' => 'No books found in Trash.'
    );

    $args = array(
        'labels'             => $labels,
        'description'        => 'Books available in the online store',
        'public'             => true,
        'supports'           => array('title', 'editor', 'excerpt', 'thumbnail'),
        'show_in_rest'       => true,
        'has_archive'        => true,
        'menu_icon'          => 'dashicons-book-alt',
    );

    register_post_type('book', $args);
}
add_action('init', 'register_book_post_type');


// ✅ 2. Display Book details + “Buy with Stripe” button
function display_book_details($content) {
    // Apply only on single Book pages
    if (!is_singular('book')) {
        return $content;
    }

    global $post;

    // Get ACF fields
    $author = get_field('author');
    $isbn   = get_field('isbn');
    $price  = get_field('price');

    // Build Book details section
    $output  = '<div class="book-info" style="border:1px solid #ddd;padding:20px;border-radius:10px;margin-top:20px;background:#f9f9f9;">';
    $output .= '<h2 style="margin-top:0;">' . esc_html(get_the_title()) . '</h2>';

    if ($author) {
        $output .= '<p><strong>Author:</strong> ' . esc_html($author) . '</p>';
    }

    if ($isbn) {
        $output .= '<p><strong>ISBN:</strong> ' . esc_html($isbn) . '</p>';
    }

    if ($price) {
        $output .= '<p><strong>Price:</strong> $' . esc_html($price) . '</p>';
    }

    // ✅ WooCommerce integration: find product by SKU (ISBN)
    if (function_exists('wc_get_product_id_by_sku')) {
        $product_id = wc_get_product_id_by_sku($isbn);

        if ($product_id) {
            // Create Add-to-Cart link (redirect to checkout)
            $add_to_cart_url = esc_url(wc_get_cart_url() . '?add-to-cart=' . $product_id);

            $output .= '<a href="' . $add_to_cart_url . '" class="button buy-with-stripe" 
                style="background:#635bff;color:#fff;padding:12px 24px;border-radius:6px;display:inline-block;margin-top:10px;text-decoration:none;font-weight:600;">
                💳 Buy Now with Stripe
            </a>';
        } else {
            $output .= '<p style="color:red;"><em>⚠️ Product not linked. Ensure ISBN matches WooCommerce product SKU.</em></p>';
        }
    } else {
        $output .= '<p style="color:red;"><em>⚠️ WooCommerce is not active.</em></p>';
    }

    $output .= '</div>';

    return $content . $output;
}
add_filter('the_content', 'display_book_details');


// ✅ 3. Auto redirect to checkout after adding to cart
function auto_redirect_to_checkout() {
    if (isset($_GET['add-to-cart'])) {
        wp_safe_redirect(wc_get_checkout_url());
        exit;
    }
}
add_action('template_redirect', 'auto_redirect_to_checkout');
?>
