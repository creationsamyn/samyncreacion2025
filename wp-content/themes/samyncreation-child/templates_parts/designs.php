<section id="designs" class="section section--white">
  <div class="container">
    <div class="section__head abajo">
      <h2><?php esc_html_e('Designs & Maquettes','samyncreacion-child'); ?></h2>
    </div>

    <p class="portfolio-intro1">
      <?php esc_html_e("Ces maquettes réalisées sur", "samyncreacion-child"); ?> 
      <strong>Adobe XD</strong> <?php esc_html_e("et", "samyncreacion-child"); ?> <strong>Figma</strong> 
      <?php esc_html_e("illustrent mon processus créatif : transformer une idée en une interface claire, moderne et intuitive avant le développement. Chaque design reflète l’importance de l’ergonomie, de la cohérence visuelle et de l’expérience utilisateur.", "samyncreacion-child"); ?>
    </p>

    <div class="portfolio">
      <?php 
      // Lista de imágenes de maquettes
      $designs = [
        [ 'file' => 'maqueta1.webp', 'alt' => 'Design Toys & Tails' ],
        [ 'file' => 'maqueta2.webp', 'alt' => 'Design NeoTech' ],
        [ 'file' => 'maqueta3.webp', 'alt' => 'Design Podcast App' ],
      ];

      foreach ($designs as $design) : ?>
        <div class="work" data-anim="zoom">
          <img 
            src="<?php echo esc_url( get_stylesheet_directory_uri() . '/img/' . $design['file'] ); ?>" 
            alt="<?php echo esc_attr( $design['alt'] ); ?>" 
            loading="lazy" 
          />
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
