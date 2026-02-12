<?php
/**
 * Portfolio Lobry Axel - Functions
 *
 * @package Portfolio_Axel
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Configuration du thème
 */
function portfolio_axel_setup() {
    // Support des traductions
    load_theme_textdomain('portfolio-axel', get_template_directory() . '/languages');

    // Support des images à la une
    add_theme_support('post-thumbnails');

    // Support des titres automatiques
    add_theme_support('title-tag');

    // Support HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Support des menus
    register_nav_menus(array(
        'primary' => __('Menu Principal', 'portfolio-axel'),
    ));

    // Support des formats de posts
    add_theme_support('post-formats', array(
        'aside',
        'image',
        'video',
        'quote',
        'link',
    ));

    // Support de l'éditeur Gutenberg
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_editor_style('style-editor.css');
}
add_action('after_setup_theme', 'portfolio_axel_setup');

/**
 * Enqueue des scripts et styles
 */
function portfolio_axel_scripts() {
    // Styles
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap', array(), null);
    wp_enqueue_style('portfolio-axel-style', get_stylesheet_uri(), array('google-fonts'), wp_get_theme()->get('Version'));

    // Scripts
    wp_enqueue_script('portfolio-axel-script', get_template_directory_uri() . '/assets/js/main.js', array(), wp_get_theme()->get('Version'), true);
    
    // Localiser le script pour AJAX
    wp_localize_script('portfolio-axel-script', 'portfolioAjax', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
    ));
}
add_action('wp_enqueue_scripts', 'portfolio_axel_scripts');

/**
 * Enregistrement des zones de widgets
 */
function portfolio_axel_widgets_init() {
    register_sidebar(array(
        'name'          => __('Footer', 'portfolio-axel'),
        'id'            => 'footer-1',
        'description'   => __('Widgets affichés dans le footer', 'portfolio-axel'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'portfolio_axel_widgets_init');

/**
 * Personnalisation du formulaire de contact
 */
function portfolio_axel_contact_form_handler() {
    if (!isset($_POST['portfolio_contact_nonce']) || !wp_verify_nonce($_POST['portfolio_contact_nonce'], 'portfolio_contact_action')) {
        wp_send_json_error(array('message' => __('Erreur de sécurité', 'portfolio-axel')));
        return;
    }

    $name = sanitize_text_field($_POST['name'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    $message = sanitize_textarea_field($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        wp_send_json_error(array('message' => __('Tous les champs sont requis', 'portfolio-axel')));
        return;
    }

    // Envoi de l'email (utilise l'email de l'admin WordPress)
    $to = get_option('admin_email');
    $subject = sprintf(__('Nouveau message depuis le portfolio de %s', 'portfolio-axel'), get_bloginfo('name'));
    $body = sprintf(
        __("Nom: %s\nEmail: %s\n\nMessage:\n%s", 'portfolio-axel'),
        $name,
        $email,
        $message
    );
    $headers = array('Content-Type: text/plain; charset=UTF-8', 'From: ' . $name . ' <' . $email . '>');

    $sent = wp_mail($to, $subject, $body, $headers);

    if ($sent) {
        wp_send_json_success(array('message' => __('Message envoyé avec succès !', 'portfolio-axel')));
    } else {
        wp_send_json_error(array('message' => __('Erreur lors de l\'envoi', 'portfolio-axel')));
    }
}
add_action('wp_ajax_portfolio_contact', 'portfolio_axel_contact_form_handler');
add_action('wp_ajax_nopriv_portfolio_contact', 'portfolio_axel_contact_form_handler');

/**
 * Ajout de variables CSS personnalisées
 */
function portfolio_axel_customizer_css() {
    ?>
    <style type="text/css">
        :root {
            --site-accent: <?php echo esc_attr(get_theme_mod('accent_color', '#6b8dff')); ?>;
            --site-accent-2: <?php echo esc_attr(get_theme_mod('accent_color_2', '#a46bff')); ?>;
        }
    </style>
    <?php
}
add_action('wp_head', 'portfolio_axel_customizer_css');

/**
 * Réglages du Customizer pour rendre le contenu éditable
 */
function portfolio_axel_customize_register($wp_customize) {
    // Section Hero
    $wp_customize->add_section('portfolio_axel_hero', array(
        'title'       => __('Section Accueil (Hero)', 'portfolio-axel'),
        'priority'    => 30,
        'description' => __('Texte de présentation et puces principales.', 'portfolio-axel'),
    ));

    $wp_customize->add_setting('hero_badge', array(
        'default'           => 'BTS SIO SISR — 1re année',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('hero_badge', array(
        'label'   => __('Badge sous le nom', 'portfolio-axel'),
        'section' => 'portfolio_axel_hero',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('hero_title', array(
        'default'           => 'Systèmes, réseaux et scripts pour faire tourner l’infrastructure.',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('hero_title', array(
        'label'   => __('Titre principal', 'portfolio-axel'),
        'section' => 'portfolio_axel_hero',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('hero_description', array(
        'default'           => 'Je suis Lobry Axel, étudiant BTS SIO option SISR. Je mets en place des réseaux, assure la sécurité de base et développe des scripts PHP/Bash/HTML/CSS pour automatiser le quotidien.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('hero_description', array(
        'label'   => __('Texte de présentation', 'portfolio-axel'),
        'section' => 'portfolio_axel_hero',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('hero_chips', array(
        'default'           => "Configuration IP & VLAN\nWireshark & analyse réseau\nCyber-sécurité de base\nScripts PHP / Bash / Web",
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('hero_chips', array(
        'label'       => __('Puces (une par ligne)', 'portfolio-axel'),
        'section'     => 'portfolio_axel_hero',
        'type'        => 'textarea',
        'description' => __('Chaque ligne sera affichée comme une puce sous le hero.', 'portfolio-axel'),
    ));

    $wp_customize->add_setting('avatar_image', array(
        'default'           => get_template_directory_uri() . '/assets/images/avatar.jpg',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'avatar_image', array(
        'label'    => __('Photo de profil', 'portfolio-axel'),
        'section'  => 'portfolio_axel_hero',
        'settings' => 'avatar_image',
    )));

    // Section À propos
    $wp_customize->add_section('portfolio_axel_about', array(
        'title'       => __('Section À propos', 'portfolio-axel'),
        'priority'    => 31,
        'description' => __('Texte de présentation SISR.', 'portfolio-axel'),
    ));

    $wp_customize->add_setting('about_title', array(
        'default'           => 'Étudiant SISR orienté infrastructure et automatisation',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('about_title', array(
        'label'   => __('Titre de section', 'portfolio-axel'),
        'section' => 'portfolio_axel_about',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('about_lead', array(
        'default'           => 'En première année de BTS SIO SISR, je construis et sécurise des réseaux, j’administre des serveurs Windows / Linux et je développe des scripts pour simplifier l’administration.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('about_lead', array(
        'label'   => __('Paragraphe de présentation', 'portfolio-axel'),
        'section' => 'portfolio_axel_about',
        'type'    => 'textarea',
    ));

    // Section Compétences
    $wp_customize->add_section('portfolio_axel_skills', array(
        'title'       => __('Section Compétences', 'portfolio-axel'),
        'priority'    => 32,
        'description' => __('Titre et contenu des compétences SISR et développement.', 'portfolio-axel'),
    ));

    $wp_customize->add_setting('skills_title', array(
        'default'           => 'Compétences SISR & développement',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('skills_title', array(
        'label'   => __('Titre de section', 'portfolio-axel'),
        'section' => 'portfolio_axel_skills',
        'type'    => 'text',
    ));

    // Compétences individuelles (titres + descriptions)
    $skills = array(
        'network' => __('Bloc Réseau', 'portfolio-axel'),
        'systems' => __('Bloc Systèmes', 'portfolio-axel'),
        'scripting' => __('Bloc Scripting & automatisation', 'portfolio-axel'),
        'security' => __('Bloc Sécurité', 'portfolio-axel'),
        'web' => __('Bloc Développement web', 'portfolio-axel'),
        'virtualization' => __('Bloc Virtualisation & outils', 'portfolio-axel'),
    );

    foreach ($skills as $key => $label) {
        $wp_customize->add_setting("skill_{$key}_title", array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("skill_{$key}_title", array(
            'label'   => sprintf(__('%s – titre', 'portfolio-axel'), $label),
            'section' => 'portfolio_axel_skills',
            'type'    => 'text',
        ));

        $wp_customize->add_setting("skill_{$key}_desc", array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control("skill_{$key}_desc", array(
            'label'   => sprintf(__('%s – description', 'portfolio-axel'), $label),
            'section' => 'portfolio_axel_skills',
            'type'    => 'textarea',
        ));
    }

    // Section Projets
    $wp_customize->add_section('portfolio_axel_projects', array(
        'title'       => __('Section Projets', 'portfolio-axel'),
        'priority'    => 33,
        'description' => __('Texte d’introduction des projets.', 'portfolio-axel'),
    ));

    $wp_customize->add_setting('projects_title', array(
        'default'           => 'Projets SISR & développement',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('projects_title', array(
        'label'   => __('Titre de section', 'portfolio-axel'),
        'section' => 'portfolio_axel_projects',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('projects_lead', array(
        'default'           => 'Mises en situation : réseau, sécurité, scripts et automatisation.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('projects_lead', array(
        'label'   => __('Paragraphe d’introduction', 'portfolio-axel'),
        'section' => 'portfolio_axel_projects',
        'type'    => 'textarea',
    ));

    // Section Contact
    $wp_customize->add_section('portfolio_axel_contact', array(
        'title'       => __('Section Contact', 'portfolio-axel'),
        'priority'    => 34,
        'description' => __('Texte d’intro du formulaire de contact.', 'portfolio-axel'),
    ));

    $wp_customize->add_setting('contact_lead', array(
        'default'           => 'Un projet réseau, une mise en place de serveur ou un script d’automatisation à réaliser ? Écrivez-moi.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('contact_lead', array(
        'label'   => __('Paragraphe de contact', 'portfolio-axel'),
        'section' => 'portfolio_axel_contact',
        'type'    => 'textarea',
    ));
}
add_action('customize_register', 'portfolio_axel_customize_register');

/**
 * Désactiver les emojis par défaut (optionnel, pour performance)
 */
function portfolio_axel_disable_emojis() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
}
add_action('init', 'portfolio_axel_disable_emojis');

/**
 * Limiter la longueur des extraits
 */
function portfolio_axel_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'portfolio_axel_excerpt_length');

/**
 * Modifier le texte "En savoir plus" des extraits
 */
function portfolio_axel_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'portfolio_axel_excerpt_more');


