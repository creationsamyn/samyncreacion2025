<section id="portfolio"
  class="section section--white"
  aria-label="<?php esc_attr_e('Mon portfolio','samyncreacion-child'); ?>"
>
  <div class="container">
    <div class="section__head">
      <h2><?php esc_html_e('Mon portfolio','samyncreacion-child'); ?></h2>
    </div>

    <p class="portfolio-intro1">
      <?php esc_html_e('Des sites web modernes et performants, présentés en vidéo pour mieux illustrer mon savoir-faire.','samyncreacion-child'); ?>
    </p>

    <div class="portfolio">
      <?php
      $videos = ['futurista','nathalimota','monique','printit','Studio-Koukaki','lapetiteepicerie','medi'];
      $base_uri = get_stylesheet_directory_uri() . '/video/';
      $base_dir = get_stylesheet_directory()      . '/video/';

      foreach ($videos as $slug):
        $mp4    = $base_uri . $slug . '.mp4';
        $poster = file_exists($base_dir.$slug.'.webp') ? $base_uri.$slug.'.webp'
                 : (file_exists($base_dir.$slug.'.jpg') ? $base_uri.$slug.'.jpg' : '');
      ?>
        <div class="work" data-anim="zoom">
          <figure class="work__figure">
            <!-- preload=metadata: muestra miniatura sin descargar todo -->
            <video
              class="video-work"
              playsinline
              muted
              controls
              preload="metadata"
              <?php if($poster) echo 'poster="'.esc_url($poster).'"'; ?>
              disablepictureinpicture
              controlsList="nofullscreen nodownload noplaybackrate noremoteplayback"
              data-src="<?php echo esc_url($mp4); ?>"
              aria-label="<?php echo esc_attr($slug); ?>">
            </video>
          </figure>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
