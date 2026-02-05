<?php
// ------------------------------
// Load Google Fonts - Poppins
// ------------------------------
function load_poppins_font() {
    wp_enqueue_style(
        'poppins-google-font',
        'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap',
        array(),
        null
    );
}
add_action( 'wp_enqueue_scripts', 'load_poppins_font' );
		
/* ================================
   VeryDerm Loader (isolé)
================================ */
// CSS + JS loader
add_action('wp_enqueue_scripts', function () {

    // CSS du loader
    wp_enqueue_style(
        'veryderm-loader',
        get_stylesheet_directory_uri() . '/assets/css/loader.css',
        [],
        '1.0'
    );

    // JS du loader
    wp_enqueue_script(
        'veryderm-loader',
        get_stylesheet_directory_uri() . '/assets/js/loader.js',
        [],
        '1.0',
        true
    );
});

// HTML du loader juste après <body>
add_action('wp_body_open', function () {
    if (is_front_page()) : ?>
        <div id="vd-loader">
            <img 
                src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/veryderm-loader3.png"
                alt="VeryDerm"
                class="vd-loader-logo"
            >
        </div>
    <?php endif;
});

/* ================================
   Charger la notice globale
================================ */
$notice_file = get_stylesheet_directory() . '/assets/php/notice.php';

if ( file_exists( $notice_file ) ) {
    require_once $notice_file;
}

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'veryderm-notice',
        get_stylesheet_directory_uri() . '/assets/css/notice.css',
        [],
        '1.0'
    );
});

    wp_enqueue_style(
        'veryderm-images',
        get_stylesheet_directory_uri() . '/assets/css/images.css',
        [],
        '1.0'
    );
    
     wp_enqueue_style(
        'veryderm-buttons',
        get_stylesheet_directory_uri() . '/assets/css/buttons.css',
        [],
        '1.0'
    );
    
    add_action('wp_enqueue_scripts', function () {

    wp_enqueue_style(
        'veryderm-typography',
        get_stylesheet_directory_uri() . '/assets/css/typography.css',
        [],
        '1.0'
    );
    });
add_action( 'wp_enqueue_scripts', function() {

    if ( is_front_page() ) {
        wp_enqueue_script(
            'best-selling-animation',
            get_stylesheet_directory_uri() . '/assets/js/best-selling-animation.js',
            [],
            filemtime( get_stylesheet_directory() . '/assets/js/best-selling-animation.js' ),
            true
        );
    }

});


add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('newsletter-popup', get_stylesheet_directory_uri() . '/assets/css/newsletter-popup.css', array(), '1.0');
    wp_enqueue_script('newsletter-popup', get_stylesheet_directory_uri() . '/assets/js/newsletter-popup.js', array(), '1.0', true);
});

add_action('wp_ajax_send_newsletter', 'send_newsletter_email');
add_action('wp_ajax_nopriv_send_newsletter', 'send_newsletter_email');

function send_newsletter_email() {
    if(isset($_POST['newsletter_email']) && is_email($_POST['newsletter_email'])){
        $to = 'newsletter@veryderm.ch';
        $subject = 'Nouvelle inscription newsletter VeryDerm';
        $message = "Nouvelle inscription :\n\n";
        $message .= "Email : " . sanitize_email($_POST['newsletter_email']) . "\n";
        $message .= "16+ confirmé : " . (isset($_POST['age_confirm']) ? 'Oui' : 'Non') . "\n";
        $message .= "Consentement RGPD : " . (isset($_POST['consent']) ? 'Oui' : 'Non') . "\n";

        $headers = array('Content-Type: text/plain; charset=UTF-8');

        wp_mail($to, $subject, $message, $headers);

        echo "Merci ! Votre inscription a bien été enregistrée.";
    } else {
        echo "Veuillez entrer une adresse email valide.";
    }
    wp_die();
}

	
// Inclure le shortcode contact de manière sécurisée
if( file_exists( get_stylesheet_directory() . '/inc/contact-shortcode.php' ) ) {
    require get_stylesheet_directory() . '/inc/contact-shortcode.php';
}

function astra_child_enqueue_contact_css() {
    $post = get_post();
    if( $post && has_shortcode( $post->post_content, 'veryderm_contact' ) ) {
        wp_enqueue_style('contact-page', get_stylesheet_directory_uri() . '/assets/css/contact-page.css', array(), '1.0');
        wp_enqueue_style('fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css');
    }
}
add_action('wp_enqueue_scripts', 'astra_child_enqueue_contact_css');



// =======================================
// Enqueue scripts pour animation ML2 automatique
// =======================================
function enqueue_ml2_animation_auto() {
    // Anime.js depuis CDN
    wp_enqueue_script(
        'anime-js', 
        'https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js', 
        array(), 
        null, 
        true
    );

    // Script d'animation personnalisé
    wp_enqueue_script(
        'ml2-animation-auto', 
        get_stylesheet_directory_uri() . '/assets/js/ml2-animation-auto.js', 
        array('anime-js'), 
        null, 
        true
    );
}
add_action('wp_enqueue_scripts', 'enqueue_ml2_animation_auto');


/**
 * Charge les fichiers CSS et JS pour l'effet hover
 * image produit WooCommerce (Astra Child)
 */


function astra_child_product_hover_assets() {

  wp_enqueue_style(
    'astra-child-product-hover',
    get_stylesheet_directory_uri() . '/assets/css/product-hover.css',
    array(),
    '1.0'
  );

  wp_enqueue_script(
    'astra-child-product-hover',
    get_stylesheet_directory_uri() . '/assets/js/product-hover.js',
    array(),
    '1.0',
    true
  );
}
add_action('wp_enqueue_scripts', 'astra_child_product_hover_assets');



function enqueue_ml2_animation_styles() {
    wp_enqueue_style(
        'ml2-animation-css',
        get_stylesheet_directory_uri() . '/assets/css/ml2-animation.css',
        array(),
        null
    );
}
add_action('wp_enqueue_scripts', 'enqueue_ml2_animation_styles');

	
// ======================================
// Charger le style.css du thème enfant
// ======================================
function astra_child_enqueue_styles() {
    // Charge d'abord le style du thème parent Astra
    wp_enqueue_style( 'astra-parent-style', get_template_directory_uri() . '/style.css' );

    // Ensuite charge le style du thème enfant
    wp_enqueue_style( 'astra-child-style', get_stylesheet_directory_uri() . '/style.css', array('astra-parent-style'), wp_get_theme()->get('Version') );
}
add_action( 'wp_enqueue_scripts', 'astra_child_enqueue_styles' );

@ini_set('upload_max_filesize', '64M');
@ini_set('post_max_size', '64M');
@ini_set('memory_limit', '256M');

add_action('wp_footer', function() {
    // Vérifier qu'on est sur la page d'accueil
    if (!is_front_page()) return;

    ?>
    <style>
    #custom-home-popup {
        display: none;
        position: fixed;
        top:0; left:0;
        width:100%; height:100%;
        background: rgba(0,0,0,0.7);
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }
    #custom-home-popup .popup-content {
        background: #fff;
        padding: 30px;
        max-width: 400px;
        width: 90%;
        text-align: center;
        border-radius: 12px;
        position: relative;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        animation: popupFade 0.5s ease;
    }
    #custom-home-popup .popup-close {
        position: absolute;
        top: 10px;
        right: 15px;
        cursor: pointer;
        font-size: 22px;
        font-weight: bold;
    }
    @keyframes popupFade {
        from { transform: scale(0.8); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    </style>

    <div id="custom-home-popup">
        <div class="popup-content">
            <span class="popup-close">&times;</span>
            <h2>Bienvenue sur notre site !</h2>
            <p>Profitez de -10% sur votre première commande.</p>
        </div>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        var popup = document.getElementById('custom-home-popup');
        // Afficher après 1.5s
        setTimeout(function() {
            popup.style.display = 'flex';
        }, 1500);

        // Fermer le popup
        popup.querySelector('.popup-close').addEventListener('click', function() {
            popup.style.display = 'none';
        });
    });
    </script>
    <?php
});