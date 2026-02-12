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
    $script_relative_path = file_exists(get_template_directory() . '/assets/js/main.js')
        ? '/assets/js/main.js'
        : '/main.js';
    wp_enqueue_script('portfolio-axel-script', get_template_directory_uri() . $script_relative_path, array(), wp_get_theme()->get('Version'), true);
    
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
 * Récupérer un thème mod multi-lignes sous forme de tableau.
 */
function portfolio_axel_get_theme_mod_lines($setting_id, $default_value = '') {
    $raw_value = get_theme_mod($setting_id, $default_value);
    $lines = preg_split('/\r\n|\r|\n/', (string) $raw_value);
    $lines = array_map('trim', $lines);

    return array_values(array_filter($lines, static function ($line) {
        return $line !== '';
    }));
}

/**
 * Convertir des lignes "clé | valeur" en tableau structuré.
 */
function portfolio_axel_parse_key_value_lines($raw_lines, $delimiter = '|') {
    $lines = is_array($raw_lines) ? $raw_lines : preg_split('/\r\n|\r|\n/', (string) $raw_lines);
    $rows = array();

    foreach ($lines as $line) {
        $line = trim((string) $line);
        if ($line === '') {
            continue;
        }

        $parts = array_map('trim', explode($delimiter, $line, 2));
        $rows[] = array(
            'label' => $parts[0] ?? '',
            'value' => $parts[1] ?? '',
        );
    }

    return $rows;
}

/**
 * Convertir des lignes délimitées en colonnes (ex: "a | b | c").
 */
function portfolio_axel_parse_delimited_rows($raw_lines, $expected_columns = 4, $delimiter = '|') {
    $lines = is_array($raw_lines) ? $raw_lines : preg_split('/\r\n|\r|\n/', (string) $raw_lines);
    $rows = array();

    foreach ($lines as $line) {
        $line = trim((string) $line);
        if ($line === '') {
            continue;
        }

        $parts = array_map('trim', explode($delimiter, $line));
        if ($expected_columns > 0) {
            $parts = array_pad($parts, $expected_columns, '');
            $parts = array_slice($parts, 0, $expected_columns);
        }

        $rows[] = $parts;
    }

    return $rows;
}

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
 * Réglages du Customizer pour les pages CV / Projets.
 */
function portfolio_axel_customize_portfolio_pages_register($wp_customize) {
    // Section CV
    $wp_customize->add_section('portfolio_axel_cv_page', array(
        'title'       => __('Page CV', 'portfolio-axel'),
        'priority'    => 35,
        'description' => __('Contenu affiché sur la page CV.', 'portfolio-axel'),
    ));

    $wp_customize->add_setting('cv_header_name', array(
        'default'           => 'LOBRY AXEL',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('cv_header_name', array(
        'label'   => __('Nom affiché', 'portfolio-axel'),
        'section' => 'portfolio_axel_cv_page',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('cv_header_role', array(
        'default'           => 'Étudiant',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('cv_header_role', array(
        'label'   => __('Statut / rôle', 'portfolio-axel'),
        'section' => 'portfolio_axel_cv_page',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('cv_back_label', array(
        'default'           => 'Retour au portfolio',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('cv_back_label', array(
        'label'   => __('Texte du bouton retour', 'portfolio-axel'),
        'section' => 'portfolio_axel_cv_page',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('cv_profile_summary', array(
        'default'           => 'Grâce à mes expériences variées, j’ai appris à observer, comprendre et m’adapter rapidement à différents contextes, des services publics à l’aide sociale, tout en développant des compétences utiles pour le domaine informatique.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('cv_profile_summary', array(
        'label'   => __('Résumé "Mon expérience"', 'portfolio-axel'),
        'section' => 'portfolio_axel_cv_page',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('cv_personal_info', array(
        'default'           => "Date de naissance | Né le 22/12/2007\nPermis | Permis B\nMobilité | Disponible",
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('cv_personal_info', array(
        'label'       => __('Informations personnelles', 'portfolio-axel'),
        'section'     => 'portfolio_axel_cv_page',
        'type'        => 'textarea',
        'description' => __('Une ligne par information au format : Titre | Valeur', 'portfolio-axel'),
    ));

    $wp_customize->add_setting('cv_skills', array(
        'default'           => "Langages et outils | Python, Intelligence artificielle (bases)\nInformatique | Résolution de problèmes, apprentissage rapide, logique et adaptation\nSoft skills | Esprit d’équipe, rigueur, autonomie, curiosité\nAutres | Bonne condition physique et esprit sportif",
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('cv_skills', array(
        'label'       => __('Compétences professionnelles', 'portfolio-axel'),
        'section'     => 'portfolio_axel_cv_page',
        'type'        => 'textarea',
        'description' => __('Une ligne par catégorie au format : Catégorie | Détails', 'portfolio-axel'),
    ));

    $wp_customize->add_setting('cv_contact_info', array(
        'default'           => "Adresse | 3 résidence des Capucines; 62161 Marœuil\nTéléphone | 06 51 71 33 75\nEmail | lobryaxel22@gmail.com",
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('cv_contact_info', array(
        'label'       => __('Coordonnées', 'portfolio-axel'),
        'section'     => 'portfolio_axel_cv_page',
        'type'        => 'textarea',
        'description' => __('Une ligne par donnée au format : Libellé | Valeur (utilisez ";" pour un retour à la ligne).', 'portfolio-axel'),
    ));

    $wp_customize->add_setting('cv_experiences', array(
        'default'           => "Épicerie Sociale – Arras | Employé bénévole | 2024 | Participation à la gestion et à la distribution des produits alimentaires.\nCommissariat de Police – Arras | Stagiaire d’observation | 2021 | Découverte du fonctionnement des services administratifs et de sécurité.",
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('cv_experiences', array(
        'label'       => __('Expériences professionnelles', 'portfolio-axel'),
        'section'     => 'portfolio_axel_cv_page',
        'type'        => 'textarea',
        'description' => __('Une ligne par expérience : Structure | Rôle | Période | Description', 'portfolio-axel'),
    ));

    $wp_customize->add_setting('cv_education', array(
        'default'           => "Lycée Guy Mollet – Arras | BTS SIO (Services Informatiques aux Organisations) — 1re année en cours | 2024 – Aujourd’hui | Formation axée sur l’informatique, la programmation et la gestion de projets numériques.\nLycée Robespierre – Arras | Baccalauréat général – Spécialités Mathématiques et NSI | 2021 – 2024 | Acquisition de bases solides en programmation et raisonnement logique. Développement de la rigueur et de l’autonomie à travers des projets variés.",
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('cv_education', array(
        'label'       => __('Parcours scolaire', 'portfolio-axel'),
        'section'     => 'portfolio_axel_cv_page',
        'type'        => 'textarea',
        'description' => __('Une ligne par formation : Établissement | Diplôme | Période | Description', 'portfolio-axel'),
    ));

    $wp_customize->add_setting('cv_interests', array(
        'default'           => "Sport et activité physique\nInformatique et nouvelles technologies\nGestion et économie (intérêt pour l’argent et la finance)",
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('cv_interests', array(
        'label'       => __('Intérêts principaux', 'portfolio-axel'),
        'section'     => 'portfolio_axel_cv_page',
        'type'        => 'textarea',
        'description' => __('Une ligne par centre d’intérêt.', 'portfolio-axel'),
    ));

    // Section Projets personnels
    $wp_customize->add_section('portfolio_axel_personal_projects_page', array(
        'title'       => __('Page Projets personnels', 'portfolio-axel'),
        'priority'    => 36,
        'description' => __('Contenu de la page dédiée à vos projets personnels.', 'portfolio-axel'),
    ));

    $wp_customize->add_setting('personal_projects_title', array(
        'default'           => 'Projets personnels',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('personal_projects_title', array(
        'label'   => __('Titre de page', 'portfolio-axel'),
        'section' => 'portfolio_axel_personal_projects_page',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('personal_projects_intro', array(
        'default'           => 'Une sélection de projets personnels orientés produit, développement web et mobile.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('personal_projects_intro', array(
        'label'   => __('Texte d’introduction', 'portfolio-axel'),
        'section' => 'portfolio_axel_personal_projects_page',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('personal_projects_items', array(
        'default'           => "🌐 | 2e Cerveau | Plateforme web d’organisation | https://2emecerveau.site | J’ai créé une plateforme web pour centraliser les tâches, les idées et les priorités afin de mieux s’organiser au quotidien. | Productivité, Web app, Organisation\n📱 | Coach AI Fitness iOS | Application mobile coaching sportif |  | Développement d’une application mobile iOS de coaching fitness assistée par IA avec suivi personnalisé et recommandations d’entraînement. | iOS, IA, Fitness",
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('personal_projects_items', array(
        'label'       => __('Liste des projets personnels', 'portfolio-axel'),
        'section'     => 'portfolio_axel_personal_projects_page',
        'type'        => 'textarea',
        'description' => __('Une ligne par projet : Icône | Titre | Sous-titre | URL | Description | Tags (séparés par virgules)', 'portfolio-axel'),
    ));

    // Section Projets professionnels
    $wp_customize->add_section('portfolio_axel_professional_projects_page', array(
        'title'       => __('Page Projets professionnels', 'portfolio-axel'),
        'priority'    => 37,
        'description' => __('Projets réalisés en cours / en contexte professionnel.', 'portfolio-axel'),
    ));

    $wp_customize->add_setting('professional_projects_title', array(
        'default'           => 'Projets professionnels',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('professional_projects_title', array(
        'label'   => __('Titre de page', 'portfolio-axel'),
        'section' => 'portfolio_axel_professional_projects_page',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('professional_projects_intro', array(
        'default'           => 'Projets réalisés en cours pour développer mes compétences en systèmes, réseaux et administration d’infrastructures.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('professional_projects_intro', array(
        'label'   => __('Texte d’introduction', 'portfolio-axel'),
        'section' => 'portfolio_axel_professional_projects_page',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('professional_projects_items', array(
        'default'           => "🖥️ | Serveur Proxmox | Virtualisation d’infrastructure |  | Mise en place d’un serveur Proxmox pour héberger plusieurs machines virtuelles de test (Linux/Windows) avec segmentation réseau. | Proxmox, Virtualisation, Réseau\n🔐 | Pare-feu et segmentation réseau | Sécurisation d’un environnement de lab |  | Déploiement et configuration d’un pare-feu (règles NAT, filtrage, journalisation) pour sécuriser les flux entre plusieurs sous-réseaux. | Sécurité, Firewall, VLAN\n🧰 | Services d’infrastructure | DNS, DHCP et supervision |  | Déploiement de services réseau essentiels (DNS/DHCP), documentation et tests de bon fonctionnement dans un environnement pédagogique. | DNS, DHCP, Administration",
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('professional_projects_items', array(
        'label'       => __('Liste des projets professionnels', 'portfolio-axel'),
        'section'     => 'portfolio_axel_professional_projects_page',
        'type'        => 'textarea',
        'description' => __('Une ligne par projet : Icône | Titre | Sous-titre | URL | Description | Tags (séparés par virgules)', 'portfolio-axel'),
    ));
}
add_action('customize_register', 'portfolio_axel_customize_portfolio_pages_register');

/**
 * Définition des pages indispensables du portfolio.
 */
function portfolio_axel_get_required_pages() {
    return array(
        'cv' => array(
            'title'    => 'CV',
            'slug'     => 'cv',
            'template' => 'page-cv.php',
        ),
        'personal_projects' => array(
            'title'    => 'Projets personnels',
            'slug'     => 'projets-personnels',
            'template' => 'page-projets-personnels.php',
        ),
        'professional_projects' => array(
            'title'    => 'Projets professionnels',
            'slug'     => 'projets-professionnels',
            'template' => 'page-projets-professionnels.php',
        ),
    );
}

/**
 * Créer les pages portfolio si elles n'existent pas.
 */
function portfolio_axel_ensure_required_pages() {
    $created_pages = array();

    foreach (portfolio_axel_get_required_pages() as $page_key => $page_config) {
        $existing_page = get_page_by_path($page_config['slug']);

        if ($existing_page instanceof WP_Post) {
            $page_id = $existing_page->ID;
        } else {
            $page_id = wp_insert_post(array(
                'post_title'   => $page_config['title'],
                'post_name'    => $page_config['slug'],
                'post_type'    => 'page',
                'post_status'  => 'publish',
                'post_content' => '',
            ));

            if (is_wp_error($page_id) || !$page_id) {
                continue;
            }
        }

        if (!empty($page_config['template'])) {
            update_post_meta($page_id, '_wp_page_template', $page_config['template']);
        }

        $created_pages[$page_key] = (int) $page_id;
    }

    return $created_pages;
}

/**
 * Créer un menu principal par défaut avec les pages portfolio.
 */
function portfolio_axel_ensure_primary_menu($page_ids = array()) {
    $locations = get_nav_menu_locations();
    if (!empty($locations['primary'])) {
        return;
    }

    $menu_name = __('Menu Principal Portfolio', 'portfolio-axel');
    $menu = wp_get_nav_menu_object($menu_name);
    $menu_id = $menu ? (int) $menu->term_id : wp_create_nav_menu($menu_name);
    if (is_wp_error($menu_id) || !$menu_id) {
        return;
    }

    $has_existing_items = !empty(wp_get_nav_menu_items($menu_id));

    if (!$has_existing_items) {
        $menu_items = array(
            array(
                'type'  => 'custom',
                'title' => __('Accueil', 'portfolio-axel'),
                'url'   => home_url('/'),
            ),
            array(
                'type'    => 'page',
                'page_id' => $page_ids['cv'] ?? 0,
            ),
            array(
                'type'    => 'page',
                'page_id' => $page_ids['personal_projects'] ?? 0,
            ),
            array(
                'type'    => 'page',
                'page_id' => $page_ids['professional_projects'] ?? 0,
            ),
            array(
                'type'  => 'custom',
                'title' => __('Contact', 'portfolio-axel'),
                'url'   => home_url('/#contact'),
            ),
        );

        foreach ($menu_items as $item) {
            if ($item['type'] === 'page' && !empty($item['page_id'])) {
                wp_update_nav_menu_item($menu_id, 0, array(
                    'menu-item-object-id' => (int) $item['page_id'],
                    'menu-item-object'    => 'page',
                    'menu-item-type'      => 'post_type',
                    'menu-item-status'    => 'publish',
                ));
                continue;
            }

            if ($item['type'] === 'custom') {
                wp_update_nav_menu_item($menu_id, 0, array(
                    'menu-item-title'  => $item['title'],
                    'menu-item-url'    => $item['url'],
                    'menu-item-status' => 'publish',
                    'menu-item-type'   => 'custom',
                ));
            }
        }
    }

    $locations['primary'] = (int) $menu_id;
    set_theme_mod('nav_menu_locations', $locations);
}

/**
 * Préparer l'installation du thème (pages + menu).
 */
function portfolio_axel_bootstrap_theme_pages() {
    $page_ids = portfolio_axel_ensure_required_pages();
    portfolio_axel_ensure_primary_menu($page_ids);
}
add_action('after_switch_theme', 'portfolio_axel_bootstrap_theme_pages');
add_action('admin_init', 'portfolio_axel_bootstrap_theme_pages');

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


