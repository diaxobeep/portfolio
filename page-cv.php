<?php
/**
 * Template pour la page CV
 *
 * @package Portfolio_Axel
 */

get_header();
?>

<main class="cv-container" style="max-width: 1000px; margin: 0 auto; padding: 120px clamp(20px, 6vw, 80px) clamp(60px, 8vw, 120px);">
  <a href="<?php echo esc_url(home_url('/')); ?>" class="back-link" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 20px; border-radius: 12px; background: var(--glass); border: 1px solid var(--border); color: var(--text); font-weight: 600; margin-bottom: 40px; transition: all 0.2s ease;">← Retour au portfolio</a>

  <div class="cv-header" style="text-align: center; margin-bottom: 60px;">
    <h1 style="font-size: clamp(36px, 5vw, 48px); margin-bottom: 8px; background: linear-gradient(135deg, var(--accent), var(--accent-2)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">LOBRY AXEL</h1>
    <span class="status" style="display: inline-block; padding: 8px 16px; border-radius: 20px; background: var(--glass); border: 1px solid var(--border); font-weight: 600; font-size: 14px; color: var(--muted); margin-top: 12px;">ÉTUDIANT</span>
  </div>

  <div class="cv-grid" style="display: grid; grid-template-columns: 320px 1fr; gap: 40px; margin-top: 40px;">
    <aside class="cv-sidebar" style="display: flex; flex-direction: column; gap: 32px;">
      <section class="cv-section glass" style="border-radius: var(--radius); padding: 24px;">
        <h2 style="font-size: 20px; margin-bottom: 20px; color: var(--text); padding-bottom: 12px; border-bottom: 2px solid var(--border);">Informations personnelles</h2>
        <div class="info-item" style="margin-bottom: 16px;">
          <strong style="color: var(--text); display: block; margin-bottom: 4px; font-weight: 600;">Date de naissance</strong>
          <span style="color: var(--muted); font-size: 14px;">Né le 22/12/2007</span>
        </div>
        <div class="info-item" style="margin-bottom: 16px;">
          <strong style="color: var(--text); display: block; margin-bottom: 4px; font-weight: 600;">Permis</strong>
          <span style="color: var(--muted); font-size: 14px;">Permis B</span>
        </div>
        <div class="info-item" style="margin-bottom: 16px;">
          <strong style="color: var(--text); display: block; margin-bottom: 4px; font-weight: 600;">Mobilité</strong>
          <span style="color: var(--muted); font-size: 14px;">Disponible</span>
        </div>
      </section>

      <section class="cv-section glass" style="border-radius: var(--radius); padding: 24px;">
        <h2 style="font-size: 20px; margin-bottom: 20px; color: var(--text); padding-bottom: 12px; border-bottom: 2px solid var(--border);">Mon expérience</h2>
        <p style="color: var(--muted); line-height: 1.7; margin-bottom: 16px;">Grâce à mes expériences variées, j'ai appris à observer, comprendre et m'adapter rapidement à différents contextes, des services publics à l'aide sociale, tout en développant des compétences utiles pour le domaine informatique.</p>
      </section>

      <section class="cv-section glass" style="border-radius: var(--radius); padding: 24px;">
        <h2 style="font-size: 20px; margin-bottom: 20px; color: var(--text); padding-bottom: 12px; border-bottom: 2px solid var(--border);">Compétences professionnelles</h2>
        <div class="skills-grid" style="display: grid; gap: 16px;">
          <div class="skill-category" style="margin-bottom: 20px;">
            <strong style="color: var(--text); display: block; margin-bottom: 8px; font-weight: 600;">Langages et outils</strong>
            <ul style="padding-left: 20px; margin: 0; color: var(--muted);">
              <li style="margin-bottom: 10px; line-height: 1.7;">Python</li>
              <li style="margin-bottom: 10px; line-height: 1.7;">Intelligence artificielle (bases)</li>
            </ul>
          </div>
          <div class="skill-category" style="margin-bottom: 20px;">
            <strong style="color: var(--text); display: block; margin-bottom: 8px; font-weight: 600;">Informatique</strong>
            <ul style="padding-left: 20px; margin: 0; color: var(--muted);">
              <li style="margin-bottom: 10px; line-height: 1.7;">Résolution de problèmes</li>
              <li style="margin-bottom: 10px; line-height: 1.7;">Apprentissage rapide</li>
              <li style="margin-bottom: 10px; line-height: 1.7;">Logique et adaptation</li>
            </ul>
          </div>
          <div class="skill-category" style="margin-bottom: 20px;">
            <strong style="color: var(--text); display: block; margin-bottom: 8px; font-weight: 600;">Soft skills</strong>
            <ul style="padding-left: 20px; margin: 0; color: var(--muted);">
              <li style="margin-bottom: 10px; line-height: 1.7;">Esprit d'équipe</li>
              <li style="margin-bottom: 10px; line-height: 1.7;">Rigueur</li>
              <li style="margin-bottom: 10px; line-height: 1.7;">Autonomie</li>
              <li style="margin-bottom: 10px; line-height: 1.7;">Curiosité</li>
            </ul>
          </div>
          <div class="skill-category" style="margin-bottom: 20px;">
            <strong style="color: var(--text); display: block; margin-bottom: 8px; font-weight: 600;">Autres</strong>
            <ul style="padding-left: 20px; margin: 0; color: var(--muted);">
              <li style="margin-bottom: 10px; line-height: 1.7;">Bonne condition physique</li>
              <li style="margin-bottom: 10px; line-height: 1.7;">Esprit sportif</li>
            </ul>
          </div>
        </div>
      </section>

      <section class="cv-section glass" style="border-radius: var(--radius); padding: 24px;">
        <h2 style="font-size: 20px; margin-bottom: 20px; color: var(--text); padding-bottom: 12px; border-bottom: 2px solid var(--border);">Coordonnées</h2>
        <div class="info-item" style="margin-bottom: 16px;">
          <strong style="color: var(--text); display: block; margin-bottom: 4px; font-weight: 600;">Adresse</strong>
          <span style="color: var(--muted); font-size: 14px;">3 résidence des Capucines<br>62161 Marœuil</span>
        </div>
        <div class="info-item" style="margin-bottom: 16px;">
          <strong style="color: var(--text); display: block; margin-bottom: 4px; font-weight: 600;">Téléphone</strong>
          <span style="color: var(--muted); font-size: 14px;">06 51 71 33 75</span>
        </div>
        <div class="info-item" style="margin-bottom: 16px;">
          <strong style="color: var(--text); display: block; margin-bottom: 4px; font-weight: 600;">Email</strong>
          <span style="color: var(--muted); font-size: 14px;">lobryaxel22@gmail.com</span>
        </div>
      </section>
    </aside>

    <div class="cv-main" style="display: flex; flex-direction: column; gap: 40px;">
      <section class="cv-section glass" style="border-radius: var(--radius); padding: 24px;">
        <h2 style="font-size: 20px; margin-bottom: 20px; color: var(--text); padding-bottom: 12px; border-bottom: 2px solid var(--border);">Expérience professionnelle</h2>
        
        <div class="experience-item" style="margin-bottom: 28px; padding-bottom: 28px; border-bottom: 1px solid var(--border);">
          <div class="item-header" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
            <div>
              <h3 class="item-title" style="font-size: 18px; font-weight: 700; color: var(--text); margin: 0;">Épicerie Sociale – Arras</h3>
              <p class="item-role" style="color: var(--accent-2); font-weight: 600; font-size: 15px;">Employé bénévole</p>
            </div>
            <span class="item-date" style="color: var(--muted); font-size: 14px; font-weight: 500;">2024</span>
          </div>
          <p style="color: var(--muted); line-height: 1.7; margin-bottom: 16px;">Participation à la gestion et à la distribution des produits alimentaires.</p>
        </div>

        <div class="experience-item" style="margin-bottom: 28px; padding-bottom: 28px; border-bottom: 1px solid var(--border);">
          <div class="item-header" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
            <div>
              <h3 class="item-title" style="font-size: 18px; font-weight: 700; color: var(--text); margin: 0;">Commissariat de Police - Arras</h3>
              <p class="item-role" style="color: var(--accent-2); font-weight: 600; font-size: 15px;">Stagiaire d'observation</p>
            </div>
            <span class="item-date" style="color: var(--muted); font-size: 14px; font-weight: 500;">2021</span>
          </div>
          <p style="color: var(--muted); line-height: 1.7; margin-bottom: 16px;">Découverte du fonctionnement des services administratifs et de sécurité.</p>
        </div>
      </section>

      <section class="cv-section glass" style="border-radius: var(--radius); padding: 24px;">
        <h2 style="font-size: 20px; margin-bottom: 20px; color: var(--text); padding-bottom: 12px; border-bottom: 2px solid var(--border);">Parcours scolaire</h2>
        
        <div class="education-item" style="margin-bottom: 28px; padding-bottom: 28px; border-bottom: 1px solid var(--border);">
          <div class="item-header" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
            <div>
              <h3 class="item-title" style="font-size: 18px; font-weight: 700; color: var(--text); margin: 0;">Lycée Guy Mollet - Arras</h3>
              <p class="item-role" style="color: var(--accent-2); font-weight: 600; font-size: 15px;">BTS SIO (Services Informatiques aux Organisations) – 1ère année en cours</p>
            </div>
            <span class="item-date" style="color: var(--muted); font-size: 14px; font-weight: 500;">2024 – Aujourd'hui</span>
          </div>
          <p style="color: var(--muted); line-height: 1.7; margin-bottom: 16px;">Formation axée sur l'informatique, la programmation et la gestion de projets numériques.</p>
        </div>

        <div class="education-item" style="margin-bottom: 28px; padding-bottom: 28px; border-bottom: 1px solid var(--border);">
          <div class="item-header" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
            <div>
              <h3 class="item-title" style="font-size: 18px; font-weight: 700; color: var(--text); margin: 0;">Lycée Robespierre - Arras</h3>
              <p class="item-role" style="color: var(--accent-2); font-weight: 600; font-size: 15px;">Baccalauréat général - Spécialités Mathématiques et NSI (Numérique et Sciences Informatiques)</p>
            </div>
            <span class="item-date" style="color: var(--muted); font-size: 14px; font-weight: 500;">2021-2024</span>
          </div>
          <p style="color: var(--muted); line-height: 1.7; margin-bottom: 16px;">Acquisition de bases solides en programmation et raisonnement logique. Développement de la rigueur et de l'autonomie à travers des projets variés.</p>
        </div>
      </section>

      <section class="cv-section glass" style="border-radius: var(--radius); padding: 24px;">
        <h2 style="font-size: 20px; margin-bottom: 20px; color: var(--text); padding-bottom: 12px; border-bottom: 2px solid var(--border);">Intérêts principaux</h2>
        <div class="interests-list" style="display: flex; flex-wrap: wrap; gap: 12px; margin-top: 12px;">
          <span class="interest-tag" style="padding: 8px 14px; border-radius: 12px; background: rgba(107, 141, 255, 0.12); border: 1px solid rgba(107, 141, 255, 0.2); color: var(--accent-2); font-weight: 600; font-size: 14px;">Sport et activité physique</span>
          <span class="interest-tag" style="padding: 8px 14px; border-radius: 12px; background: rgba(107, 141, 255, 0.12); border: 1px solid rgba(107, 141, 255, 0.2); color: var(--accent-2); font-weight: 600; font-size: 14px;">Informatique et nouvelles technologies</span>
          <span class="interest-tag" style="padding: 8px 14px; border-radius: 12px; background: rgba(107, 141, 255, 0.12); border: 1px solid rgba(107, 141, 255, 0.2); color: var(--accent-2); font-weight: 600; font-size: 14px;">Gestion et économie</span>
          <span class="interest-tag" style="padding: 8px 14px; border-radius: 12px; background: rgba(107, 141, 255, 0.12); border: 1px solid rgba(107, 141, 255, 0.2); color: var(--accent-2); font-weight: 600; font-size: 14px;">Intérêt pour l'argent et la finance</span>
        </div>
      </section>
    </div>
  </div>

  <style>
    @media (max-width: 900px) {
      .cv-grid {
        grid-template-columns: 1fr !important;
      }
      .cv-sidebar {
        order: 2;
      }
      .cv-main {
        order: 1;
      }
    }
    @media print {
      .back-link {
        display: none !important;
      }
      .cv-container {
        padding: 40px 20px !important;
      }
      body {
        background: white !important;
        color: #000 !important;
      }
      .cv-section {
        background: white !important;
        border: 1px solid #ddd !important;
        box-shadow: none !important;
      }
    }
  </style>
</main>

<?php
get_footer();


