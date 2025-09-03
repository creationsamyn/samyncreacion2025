<?php
$is_home = is_front_page() || is_home();
$site_name = get_bloginfo('name');
$site_desc = get_bloginfo('description');
$lang = function_exists('pll_current_language') ? pll_current_language('slug') : substr(get_locale(),0,2);
$inLanguage = ($lang === 'es') ? 'es-ES' : 'fr-FR';

// Título + descripción dinámicos
if ($is_home) {
  $title = "Samyn Creacion | Développeur Intégrateur Web WordPress & Photographe";
  if ($lang === 'es') $title = "Samyn Creacion | Desarrollador Web WordPress & Fotógrafo";
  $desc  = "Développeur intégrateur WordPress, SEO et photo en Occitanie et en France.";
  if ($lang === 'es') $desc = "Desarrollador WordPress, SEO y fotografía en Occitania y toda Francia.";
} else {
  $title = wp_get_document_title();
  $desc  = wp_strip_all_tags( get_the_excerpt() ?: $site_desc );
}

// Imagen social (fallback)
$og_img = get_stylesheet_directory_uri().'/assets/img/hero.webp';
$canonical = function_exists('wp_get_canonical_url') ? wp_get_canonical_url() : get_permalink();
?>
<title><?php echo esc_html($title); ?></title>
<meta name="description" content="<?php echo esc_attr($desc); ?>">
<link rel="canonical" href="<?php echo esc_url($canonical); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Open Graph / Twitter -->
<meta property="og:type" content="<?php echo $is_home ? 'website':'article'; ?>">
<meta property="og:site_name" content="<?php echo esc_attr($site_name); ?>">
<meta property="og:title" content="<?php echo esc_attr($title); ?>">
<meta property="og:description" content="<?php echo esc_attr($desc); ?>">
<meta property="og:url" content="<?php echo esc_url($canonical); ?>">
<meta property="og:image" content="<?php echo esc_url($og_img); ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo esc_attr($title); ?>">
<meta name="twitter:description" content="<?php echo esc_attr($desc); ?>">
<meta name="twitter:image" content="<?php echo esc_url($og_img); ?>">

<!-- JSON-LD -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebSite",
      "@id": "https://samyncreacion.com/#website",
      "url": "https://samyncreacion.com/",
      "name": "Samyn Creacion (samyncreacion)",
      "inLanguage": "<?php echo $inLanguage; ?>",
      "publisher": { "@id": "https://samyncreacion.com/#person" },
      "potentialAction": {
        "@type": "SearchAction",
        "target": "https://samyncreacion.com/?s={search_term_string}",
        "query-input": "required name=search_term_string"
      }
    },
    {
      "@type": "Person",
      "@id": "https://samyncreacion.com/#person",
      "name": "Efrain Samyn",
      "jobTitle": "Développeur intégrateur web & spécialiste WordPress",
      "url": "https://samyncreacion.com/",
      "image": "<?php echo esc_url( get_stylesheet_directory_uri().'/assets/img/efrain.jpg' ); ?>",
      "description": "Freelance basé à Castres (Tarn) : sites WordPress rapides et SEO.",
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "Castres",
        "addressRegion": "Occitanie",
        "postalCode": "81100",
        "addressCountry": "FR"
      },
      "email": "mailto:alsamyn@gmail.com",
      "sameAs": [
        "https://www.linkedin.com/in/efrainsamyn",
        "https://github.com/creationsamyn"
      ]
      <?php /* Si NO quieres mostrar teléfono, no lo incluyas.
      ,"telephone": "+33 6 95 75 43 81"
      */ ?>
    }
    <?php if (!$is_home) : ?>,
    {
      "@type": "WebPage",
      "@id": "<?php echo esc_url($canonical); ?>#webpage",
      "url": "<?php echo esc_url($canonical); ?>",
      "name": "<?php echo esc_html($title); ?>",
      "inLanguage": "<?php echo $inLanguage; ?>",
      "isPartOf": { "@id": "https://samyncreacion.com/#website" },
      "description": "<?php echo esc_html($desc); ?>"
    }
    <?php endif; ?>
  ]
}
</script>

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">

  <div class="container nav" role="navigation" aria-label="<?php esc_attr_e('Navigation principale','samyncreacion-child'); ?>">
    <!-- Logo -->
    <a class="brand" href="<?php echo esc_url( home_url('/') ); ?>" aria-label="<?php esc_attr_e('Aller au début','samyncreacion-child'); ?>">
      <img 
        src="<?php echo esc_url( get_stylesheet_directory_uri() . '/img/logo.webp' ); ?>" 
        alt="<?php bloginfo('name'); ?>"
        width="255"
        height="63"
        class="brand__logo"
      />
    </a>
     <?php echo do_shortcode('[gtranslate]'); ?>

    <!-- Botón hamburguesa -->
    <button class="hamburger" aria-expanded="false" aria-controls="primary-menu" aria-label="<?php esc_attr_e('Ouvrir le menu','samyncreacion-child'); ?>">
      <span></span><span></span><span></span>
    </button>

    <!-- Menú WP -->
    <nav id="primary-menu" class="menu" role="menubar">
      <?php
      wp_nav_menu(array(
        'theme_location' => 'main-menu',
        'menu_class'     => 'nav__list',
        'container'      => false,
        'link_before'    => '<span itemprop="name">',
        'link_after'     => '</span>',
      ));
      ?>
      <a role="menuitem" class="btn nav-cta" href="#contact">Devis gratuit</a>
    </nav>
    
  </div>
</header>
 <?php get_template_part('templates_parts/acceuil'); ?>


  
