<section id="about" class="section section--white">
  <div class="container about__grid">

    <!-- Imagen -->
    <div class="about__img" data-anim="zoom">
      <img 
        src="<?php echo esc_url( get_stylesheet_directory_uri() . '/img/alex.webp' ); ?>" 
        alt="<?php esc_attr_e('Efrain Samyn — Développeur WordPress à Castres','samyncreacion-child'); ?>" 
        class="portrait"
      />
    </div>

    <!-- Texto -->
    <div class="about__text" data-anim="up">
      <h2><?php esc_html_e('À propos','samyncreacion-child'); ?></h2>
      <p>
        <?php echo wp_kses_post(
          __("Je suis <strong>Efrain Samyn</strong>, développeur WordPress freelance basé à Castres. 
          Diplômé <em>Développeur intégrateur web</em> chez <strong>OpenClassrooms</strong>, 
          mon approche est simple : créer des sites <em>modernes</em>, <em>rapides</em> et <em>optimisés SEO</em>, 
          avec un design clair et un accompagnement humain.", 
          "samyncreacion-child")
        ); ?>
      </p>

      <ul class="about__list">
        <li>✔ <?php esc_html_e('Design personnalisé & responsive','samyncreacion-child'); ?></li>
        <li>✔ <?php esc_html_e('SEO technique pour Google France','samyncreacion-child'); ?></li>
        <li>✔ <?php esc_html_e('Formation express pour gérer votre site','samyncreacion-child'); ?></li>
      </ul>

      <a href="#contact" class="btn"><?php esc_html_e("Travaillons ensemble","samyncreacion-child"); ?></a>
    </div>

  </div>
</section>
