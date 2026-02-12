<?php
/**
 * Template de la page d'accueil
 *
 * @package Portfolio_Axel
 */

get_header();
?>

<main>
  <section id="hero" class="hero section">
    <div class="hero__content">
      <p class="pill pill--soft"><?php echo esc_html(get_theme_mod('hero_badge', 'BTS SIO SISR — 1re année')); ?></p>
      <h1><?php echo esc_html(get_theme_mod('hero_title', 'Systèmes, réseaux et scripts pour faire tourner l’infrastructure.')); ?></h1>
      <p class="lead">
        <?php echo esc_html(get_theme_mod('hero_description', 'Je suis Lobry Axel, étudiant BTS SIO option SISR. Je mets en place des réseaux, assure la sécurité de base et développe des scripts PHP/Bash/HTML/CSS pour automatiser le quotidien.')); ?>
      </p>
      <div class="hero__actions">
        <a class="btn primary" href="#projects">Voir les projets</a>
        <a class="btn ghost" href="#contact">Contact rapide</a>
      </div>
      <div class="hero__chips">
        <?php
        $chips_raw = get_theme_mod('hero_chips', "Configuration IP & VLAN\nWireshark & analyse réseau\nCyber-sécurité de base\nScripts PHP / Bash / Web");
        $chips = array_filter(array_map('trim', explode("\n", $chips_raw)));
        foreach ($chips as $chip) :
          ?>
          <span class="chip"><?php echo esc_html($chip); ?></span>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="hero__visual">
      <div class="avatar-wrap" data-parallax="10">
        <?php
        $avatar_url = get_theme_mod('avatar_image', get_template_directory_uri() . '/assets/images/avatar.jpg');
        ?>
        <div class="avatar" style="background-image: linear-gradient(145deg, rgba(107, 141, 255, 0.45), rgba(164, 107, 255, 0.45)), url('<?php echo esc_url($avatar_url); ?>');" role="img" aria-label="Avatar"></div>
        <div class="avatar__ring"></div>
        <div class="avatar__glow"></div>
      </div>
      <div class="floating-card glass" data-parallax="16">
        <p class="eyebrow">Profil SISR</p>
        <h3>Infra + scripts</h3>
        <p>Réseaux, firewalls, scripts Bash/PowerShell et automatisation de tâches pour l’infrastructure.</p>
      </div>
    </div>
  </section>

  <section id="about" class="section about">
    <div class="section__header">
      <p class="eyebrow">À propos</p>
      <h2><?php echo esc_html(get_theme_mod('about_title', 'Étudiant SISR orienté infrastructure et automatisation')); ?></h2>
      <p class="lead">
        <?php echo esc_html(get_theme_mod('about_lead', 'En première année de BTS SIO SISR, je construis et sécurise des réseaux, j’administre des serveurs Windows / Linux et je développe des scripts pour simplifier l’administration.')); ?>
      </p>
    </div>
    <div class="about__grid">
      <div class="about__card glass">
        <h3>Parcours</h3>
        <p>BTS SIO SISR — 1re année. Focus sur le réseau, la cybersécurité de base et l’administration de serveurs.</p>
        <ul>
          <li>Topologies réseau, adressage IPv4, VLAN, routage</li>
          <li>Analyse de trames avec Wireshark</li>
          <li>Windows / Linux Server, services, DNS, DHCP et AD</li>
        </ul>
      </div>
      <div class="about__card glass">
        <h3>Approche pratique</h3>
        <p>Mise en place de labs SISR : câblage, virtualisation, configuration d’IP, tests de connectivité et dépannage.</p>
        <ul>
          <li>Changement d’adresses IP et configuration de plans d’adressage</li>
          <li>Connexion de postes clients à un réseau local ou à un domaine</li>
          <li>Utilisation d’outils comme Wireshark pour diagnostiquer les problèmes</li>
        </ul>
      </div>
      <div class="about__card glass highlight">
        <h3>Objectif</h3>
        <p>Devenir technicien / ingénieur systèmes et réseaux, avec une solide base en cybersécurité et en développement de scripts pour automatiser les tâches récurrentes.</p>
      </div>
    </div>
  </section>

  <section id="skills" class="section skills">
    <div class="section__header">
      <p class="eyebrow">Compétences</p>
      <h2><?php echo esc_html(get_theme_mod('skills_title', 'Compétences SISR & développement')); ?></h2>
    </div>
    <div class="skill-grid">
      <div class="skill glass">
        <div class="skill__icon">🌐</div>
        <div>
          <div class="skill__top">
            <h3><?php echo esc_html(get_theme_mod('skill_network_title', 'Réseau')); ?></h3><span class="badge">BTS SIO 1re année</span>
          </div>
          <p>
            <?php
            echo esc_html(
              get_theme_mod(
                'skill_network_desc',
                'Adressage IPv4, VLAN, routeurs et commutateurs, Wireshark pour analyser le trafic et résoudre les problèmes.'
              )
            );
            ?>
          </p>
        </div>
      </div>
      <div class="skill glass">
        <div class="skill__icon">🖥️</div>
        <div>
          <div class="skill__top">
            <h3><?php echo esc_html(get_theme_mod('skill_systems_title', 'Systèmes')); ?></h3><span class="badge">Confirmé</span>
          </div>
          <p>
            <?php
            echo esc_html(
              get_theme_mod(
                'skill_systems_desc',
                'Installation et administration de base de Windows Server et Linux (utilisateurs, droits, services, sauvegardes).'
              )
            );
            ?>
          </p>
        </div>
      </div>
      <div class="skill glass">
        <div class="skill__icon">⚙️</div>
        <div>
          <div class="skill__top">
            <h3><?php echo esc_html(get_theme_mod('skill_scripting_title', 'Scripting & automatisation')); ?></h3><span class="badge">En cours d’acquisition</span>
          </div>
          <p>
            <?php
            echo esc_html(
              get_theme_mod(
                'skill_scripting_desc',
                'Scripts Bash & PowerShell pour créer des utilisateurs, effectuer des sauvegardes ou automatiser des tâches simples.'
              )
            );
            ?>
          </p>
        </div>
      </div>
      <div class="skill glass">
        <div class="skill__icon">🛡️</div>
        <div>
          <div class="skill__top">
            <h3><?php echo esc_html(get_theme_mod('skill_security_title', 'Sécurité réseau')); ?></h3><span class="badge">Bases</span>
          </div>
          <p>
            <?php
            echo esc_html(
              get_theme_mod(
                'skill_security_desc',
                'Configuration de firewalls (pfSense / OPNsense), NAT, filtrage, bonnes pratiques de sécurisation de base.'
              )
            );
            ?>
          </p>
        </div>
      </div>
      <div class="skill glass">
        <div class="skill__icon">💻</div>
        <div>
          <div class="skill__top">
            <h3><?php echo esc_html(get_theme_mod('skill_web_title', 'Développement web')); ?></h3><span class="badge">HTML / CSS / PHP</span>
          </div>
          <p>
            <?php
            echo esc_html(
              get_theme_mod(
                'skill_web_desc',
                'Pages web en HTML/CSS, bases de PHP et scripts côté serveur simples pour afficher ou traiter des données.'
              )
            );
            ?>
          </p>
        </div>
      </div>
      <div class="skill glass">
        <div class="skill__icon">📦</div>
        <div>
          <div class="skill__top">
            <h3><?php echo esc_html(get_theme_mod('skill_virtualization_title', 'Virtualisation & outils')); ?></h3><span class="badge">Pratique</span>
          </div>
          <p>
            <?php
            echo esc_html(
              get_theme_mod(
                'skill_virtualization_desc',
                'VirtualBox pour créer des labs, surveillance de base, lecture de logs pour comprendre le comportement du réseau et des services.'
              )
            );
            ?>
          </p>
        </div>
      </div>
    </div>
    <div class="bars">
      <div class="bar">
        <span>Réseau & adressage IP</span>
        <div class="bar__track"><div class="bar__fill" style="width:88%"></div></div>
      </div>
      <div class="bar">
        <span>Administration systèmes</span>
        <div class="bar__track"><div class="bar__fill" style="width:80%"></div></div>
      </div>
      <div class="bar">
        <span>Sécurité & firewalls</span>
        <div class="bar__track"><div class="bar__fill" style="width:75%"></div></div>
      </div>
      <div class="bar">
        <span>Scripting & développement web</span>
        <div class="bar__track"><div class="bar__fill" style="width:82%"></div></div>
      </div>
    </div>
  </section>

  <section id="projects" class="section projects">
    <div class="section__header">
      <p class="eyebrow">Projets</p>
      <h2><?php echo esc_html(get_theme_mod('projects_title', 'Projets SISR & développement')); ?></h2>
      <p class="lead"><?php echo esc_html(get_theme_mod('projects_lead', 'Mises en situation : réseau, sécurité, scripts et automatisation.')); ?></p>
    </div>
    <div class="cards">
      <?php
      // Afficher les projets depuis les posts WordPress avec la catégorie "projets"
      $projects_query = new WP_Query(array(
        'post_type' => 'post',
        'category_name' => 'projets',
        'posts_per_page' => 6,
        'orderby' => 'date',
        'order' => 'DESC',
      ));

      if ($projects_query->have_posts()) :
          while ($projects_query->have_posts()) : $projects_query->the_post();
              $icon = get_post_meta(get_the_ID(), 'project_icon', true) ?: '📦';
              $tags = get_the_tags();
              ?>
              <article class="card glass">
                <div class="card__icon"><?php echo esc_html($icon); ?></div>
                <h3><?php the_title(); ?></h3>
                <p><?php the_excerpt(); ?></p>
                <?php if ($tags) : ?>
                  <?php foreach ($tags as $tag) : ?>
                    <span class="pill"><?php echo esc_html($tag->name); ?></span>
                  <?php endforeach; ?>
                <?php endif; ?>
              </article>
              <?php
          endwhile;
          wp_reset_postdata();
      else :
          // Projets par défaut si aucun post n'est trouvé
          $default_projects = array(
              array(
                  'icon' => '🌐',
                  'title' => 'Lab d’adressage & VLAN',
                  'desc'  => 'Mise en place d’un plan d’adressage, configuration de VLAN sur switch et tests de connectivité.',
                  'tags'  => array('Réseau', 'VLAN'),
              ),
              array(
                  'icon' => '🛡️',
                  'title' => 'Firewall pfSense en DMZ',
                  'desc'  => 'Configuration d’un pare-feu pfSense avec NAT, règles de filtrage et zone DMZ pour un serveur.',
                  'tags'  => array('Sécurité', 'pfSense'),
              ),
              array(
                  'icon' => '🧷',
                  'title' => 'Réseau d’entreprise simulé',
                  'desc'  => 'Création d’un réseau de petites entreprises avec routeur, switchs, postes clients et serveur.',
                  'tags'  => array('SISR', 'Topologie'),
              ),
              array(
                  'icon' => '💻',
                  'title' => 'Mini intranet PHP',
                  'desc'  => 'Réalisation d’un mini site intranet en PHP/HTML/CSS pour présenter des informations internes.',
                  'tags'  => array('PHP', 'HTML/CSS'),
              ),
              array(
                  'icon' => '⚙️',
                  'title' => 'Scripts Bash de sauvegarde',
                  'desc'  => 'Scripts Bash pour sauvegarder des dossiers importants et les envoyer vers un stockage réseau.',
                  'tags'  => array('Bash', 'Automatisation'),
              ),
              array(
                  'icon' => '🔍',
                  'title' => 'Analyse réseau avec Wireshark',
                  'desc'  => 'Captures et analyses de trames pour comprendre le fonctionnement des protocoles et détecter des anomalies.',
                  'tags'  => array('Wireshark', 'Diagnostic'),
              ),
          );

          foreach ($default_projects as $project) :
              ?>
              <article class="card glass">
                <div class="card__icon"><?php echo esc_html($project['icon']); ?></div>
                <h3><?php echo esc_html($project['title']); ?></h3>
                <p><?php echo esc_html($project['desc']); ?></p>
                <?php foreach ($project['tags'] as $tag) : ?>
                  <span class="pill"><?php echo esc_html($tag); ?></span>
                <?php endforeach; ?>
              </article>
              <?php
          endforeach;
      endif;
      ?>
    </div>
  </section>

  <section id="contact" class="section contact">
    <div class="section__header">
      <p class="eyebrow">Contact</p>
      <h2>Discutons de vos besoins</h2>
      <p class="lead"><?php echo esc_html(get_theme_mod('contact_lead', 'Un projet réseau, une mise en place de serveur ou un script d’automatisation à réaliser ? Écrivez-moi.')); ?></p>
    </div>
    <form class="contact__form glass" id="portfolio-contact-form">
      <?php wp_nonce_field('portfolio_contact_action', 'portfolio_contact_nonce'); ?>
      <div class="form__row">
        <label for="name">Nom</label>
        <input id="name" name="name" type="text" required placeholder="Votre nom">
      </div>
      <div class="form__row">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required placeholder="votre@email.com">
      </div>
      <div class="form__row">
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="4" required placeholder="Décrivez votre besoin ou votre projet."></textarea>
      </div>
      <button type="submit" class="btn primary full glow-btn">Envoyer</button>
      <p class="form__feedback" role="status" aria-live="polite"></p>
    </form>
  </section>
</main>

<?php
get_footer();


