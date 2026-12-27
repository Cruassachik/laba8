<?php
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form']);
    register_nav_menus(['main' => 'Главное меню']);
});

add_action('wp_enqueue_scripts', function () {
    $uri = get_template_directory_uri();
    wp_enqueue_style('cloudnest-fonts', 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap', [], null);
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css', [], '6.5.2');
    wp_enqueue_style('cloudnest', get_stylesheet_uri(), [], '1.0');
    wp_enqueue_script('cloudnest', $uri . '/assets/script.js', [], '1.0', true);
});

add_action('wp_head', function () {
    if (!has_site_icon()) {
        echo '<link rel="icon" type="image/svg+xml" href="' . esc_url(get_template_directory_uri() . '/assets/favicon.svg') . '">';
    }
});

// Ссылка на блок главной страницы
function cloudnest_anchor($id) {
    return (is_front_page() ? '' : home_url('/')) . '#' . $id;
}

/* ---- Ограничение пользователя одной рубрикой ---- */

// Возвращает ID разрешенной рубрики или 0, если ограничения нет
function cloudnest_allowed_category() {
    if (current_user_can('edit_others_posts')) return 0; // админ и редактор
    $id = (int) get_user_meta(get_current_user_id(), 'cloudnest_category', true);
    return ($id && term_exists($id, 'category')) ? $id : 0;
}

// Поле в профиле пользователя (видит только администратор)
function cloudnest_category_field($user) {
    if (!current_user_can('manage_options')) return;
    echo '<h2>Рубрика для публикаций</h2><table class="form-table"><tr><th><label for="cloudnest_category">Разрешенная рубрика</label></th><td>';
    wp_dropdown_categories([
        'name' => 'cloudnest_category',
        'id' => 'cloudnest_category',
        'hide_empty' => false,
        'show_option_none' => 'Без ограничения',
        'option_none_value' => 0,
        'selected' => (int) get_user_meta($user->ID, 'cloudnest_category', true),
    ]);
    echo '</td></tr></table>';
}
add_action('show_user_profile', 'cloudnest_category_field');
add_action('edit_user_profile', 'cloudnest_category_field');

function cloudnest_category_save($user_id) {
    if (!current_user_can('manage_options') || !isset($_POST['cloudnest_category'])) return;
    update_user_meta($user_id, 'cloudnest_category', absint($_POST['cloudnest_category']));
}
add_action('personal_options_update', 'cloudnest_category_save');
add_action('edit_user_profile_update', 'cloudnest_category_save');

// В редакторе видна только разрешенная рубрика
add_filter('rest_category_query', function ($args) {
    $id = cloudnest_allowed_category();
    if ($id) $args['include'] = [$id];
    return $args;
});

// При сохранении запись всегда попадает в нее
add_action('wp_after_insert_post', function ($post_id, $post) {
    $id = cloudnest_allowed_category();
    if ($id && $post->post_type === 'post') {
        wp_set_post_categories($post_id, [$id]);
    }
}, 10, 2);
