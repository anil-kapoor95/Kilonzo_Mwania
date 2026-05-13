<?php
/**
 * EXTERNAL PAGE WITH CUSTOM HEADER AND DYNAMIC WP MENU
 * ------------------------------------------------
 * This file includes the fix for displaying multi-level (dropdown) menus via CSS.
 */

// 1. BOOTSTRAP WORDPRESS
define( 'WP_USE_THEMES', false );

// Go one directory UP (../) to find wp-load.php
require_once(dirname(dirname(dirname(dirname(dirname(__FILE__))))) . '/wp-load.php');
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Knowledge Hub Library</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="icon" href="https://csf-sudan.org/wp-content/uploads/2024/01/favicon_512-1-70x70.png" sizes="32x32" />
    <link rel="icon" href="https://csf-sudan.org/wp-content/uploads/2024/01/favicon_512-1-300x300.png" sizes="192x192" />
    <link rel="apple-touch-icon" href="https://csf-sudan.org/wp-content/uploads/2024/01/favicon_512-1-300x300.png" />
    <meta name="msapplication-TileImage" content="https://csf-sudan.org/wp-content/uploads/2024/01/favicon_512-1-300x300.png" />
    
    <?php 
    wp_enqueue_script('jquery'); 
    wp_head(); 
    ?>

    <style>
        /* GLOBAL RESETS AND VARIABLES */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif; 
        }

        a {
            text-decoration: none;
            color: inherit;
        }
        
        .language-switcher a:hover { color: #FFF !important; }

        .inner-main-container {
            display: flex;
            width: 100%;
            background: #fff;
            justify-content: center;
        }

        /* --- HEADER CONTAINER --- */
        .custom-header {
            width: 100%;
        }
        
        /* #search-toggle { display: none; } */

        /* --- TOP ROW STYLING (Language, Account, Social) --- */
        .header-top-row {
            width: 1440px;
            display: flex;
            justify-content: flex-end; 
            align-items: center;
            gap: 20px; 
            padding: 10px 30px;
        }

        /* --- LANGUAGE SWITCHER STYLES (Unchanged) --- */
        .switch-language {
            margin: 0;
        }

        .switch-language .lang-item {
            display: block;
            font-size: 13px;
            text-align: center;
            padding: 0 20px;
            transition: all .15s ease;
            cursor: pointer;
            color: #000; 
        }

        .switch-language .active {
            color: #FFFFFF !important;
            background-color: #004393;
            border-radius: 25px;
            cursor: default;
        }

        /* --- MY ACCOUNT BUTTON STYLES (Unchanged) --- */
        .my-account-button {
            background-color: #004497 !important;
            font-family: "Montserrat", Sans-serif !important;
            font-size: 14px !important;
            font-weight: normal;
            font-style: normal;
            border-radius: 17px;
            padding: 8px 15px 8px 15px; 
            line-height: 1;
            text-decoration: none !important;
        }

        .my-account-button span {
            color: #FFFFFF;
            display: block;
            padding: 0; 
            text-align: center;
        }

        /* --- SOCIAL MEDIA ICON STYLES (Unchanged) --- */
        .icon-list-items {
            display: flex; 
            list-style-type: none;
            margin: 0 !important;
            padding: 0;
            gap: 15px; 
        }

        .icon-list-items a {
            color: #4a4a4a; 
            display: block;
        }

        .icon-list-items svg {
            width: 18px;
            height: 18px;
            fill: currentColor; 
        }

        /* --- BOTTOM ROW STYLING (Unchanged) --- */
        .header-bottom-row {
            width: 1440px;
            display: flex;
            justify-content: space-between; 
            align-items: center;
            padding: 15px 30px;
            height: 95px;
        }

        .logo-container {
            flex-grow: 0; 
            margin-right: 40px;
        }

        .menu-search-container {
            display: flex;
            justify-content: flex-end; 
            align-items: center;
            gap: 30px; 
            flex-grow: 1; 
        }

        /* --- DYNAMIC WP MENU STYLING (CRUCIAL CHANGES HERE) --- */
        .main-navigation {
            flex-grow: 1; 
            text-align: right; 
        }
        
        .main-menu {
            height: 50px;
            list-style: none;
            margin: 0 !important;
            padding: 0;
            display: flex; 
            justify-content: flex-end; 
            align-items: center;
            gap: 25px;
            font-size: 16px;
        }
        
        /* 1. Ensure top-level items are positioned for sub-menus */
        .main-menu > li {
            position: relative;
            color: #014393;
            font-weight: 500;
            margin: 5px 16px;
            padding: 12px 0;
        }
        
        .menu-item a {
            text-decoration: none !important;
            color: #014393;
        }
        
        .menu-item a:hover {
            text-decoration: none;
        }

        .menu-item a::after {
            content: "";
            background-color: #014393;
            height: 3px;
            width: 100%;
            display: inline-block;
            opacity: 0;
            position: absolute;
            bottom: -5px;
            left: 0;
            transition: all 0.2s ease-in;
        }

        .menu-item a:hover::after {
            content: "";
            opacity: 1;
            transition: all 0.2s ease-out;
            transform: translateY(-5px);
        }

        .sub-menu .menu-item a::after {
            display: none; /* No underline for sub-menu items */
        }

        li.menu-item-has-children::after {
            content: "\f0d7"; /* Font Awesome down arrow */
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            display: inline-block;
            color: #014393;
            font-size: 14px;
            margin-left: 5px;
        }

        .menu-item a:active:after {
            content: "";
            opacity: 1;
            transition: all 0.2s ease-out;
            transform: translateY(-5px);
        }

        /* 2. Style the dropdown (sub-menu) */
        .main-menu .sub-menu {
            position: absolute;
            top: 100%;
            left: 0;
            z-index: 99;
            min-width: 200px;
            background: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            list-style: none;
            text-align: left;
            margin: 0;
            display: none;
            border-radius: 5px;
            padding: 12px 0;
            font-size: 14px;
        }
        
        /* 3. Dropdown visibility on hover */
        .main-menu li:hover > .sub-menu {
            display: block;
        }

        /* 4. Style items within the dropdown */
        .main-menu .sub-menu li {
            display: block; /* Stack items vertically */
        }
        
        .main-menu .sub-menu li:last-child {
            border-bottom: none;
        }
        
        .main-menu .sub-menu a {
            padding: 10px 20px;
            display: block;
            white-space: nowrap; /* Prevent breaking menu text */
        }
        
        .main-menu .sub-menu a:hover {
            background-color: #f7f7f7;
            color: #004497;
        }
        
        /* --- 1. Hamburger Manu Hiding (Desktop) --- */
        .custom-mobile-trigger-wrap {
            display: none;
        }

        /* --- SEARCH BAR STYLING (Unchanged) --- */
        .search-icon-wrapper {
            list-style-type: none; 
            margin: 0;
            padding: 0;
            position: relative; 
            flex-shrink: 0; 
        }

        .search-icon-wrapper a {
            color: #004497;
            display: flex;
            align-items: center;
        }

        .is-search-form {
            position: absolute; 
            top: 100%; 
            right: 0; 
            transform: translateY(10px); 
            background: #fff;
            border: 1px solid #ddd;
            padding: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            z-index: 100;
            display: flex;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease, transform 0.3s ease;
        }

        .search-form-visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .is-search-input {
            border: 1px solid #ccc;
            padding: 8px 10px;
            font-size: 14px;
            border-radius: 4px;
            width: 200px;
        }

        .is-search-submit {
            background: #004497;
            border: none;
            color: #fff;
            padding: 8px;
            margin-left: 5px;
            cursor: pointer;
            border-radius: 4px;
        }
        .is-search-submit svg {
            width: 16px;
            height: 16px;
            fill: #FFFFFF;
        }

        .is-screen-reader-text {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            border: 0;
        }
        
        @media (max-width: 768px) {
            .main-menu {
              height: auto;
              gap: 0;
              flex-wrap: wrap;
              align-content: center;
            }
            
            .main-menu > li {
              margin: 0px 16px;
              padding: 3px 0;
            }
        }
    </style>
</head>

<body <?php body_class(); ?>>
   
    <header class="custom-header">
        <div class="inner-main-container">
            <div class="header-top-row">
               
                <?php
                if (isset($tpl['locale_arr']) && count($tpl['locale_arr']) > 1)
                {
                    // Find English and Arabic locales
                    $english_locale = null;
                    $arabic_locale = null;
                  
                    foreach ($tpl['locale_arr'] as $locale)
                    {
                        if (in_array($locale['iso'], ['en', 'en_US', 'en_GB']) || $locale['id'] == 1) {
                            $english_locale = $locale;
                        }
                        if (in_array($locale['iso'], ['ar', 'ar_SA']) || $locale['id'] == 2) {
                            $arabic_locale = $locale;
                        }
                    }
                  
                    if ($english_locale && $arabic_locale)
                    {
                        $current_locale_id = $controller->getLocaleId();
                      
                        // Base URL for PHPJabbers locale switching
                        $base = $_SERVER['SCRIPT_NAME'] . '?controller=pjLoad&action=pjActionSetLocale&locale=';
                        $iframe_param = isset($_GET['iframe']) ? '&iframe' : '';
                      
                        // Map PHPJabbers locale ID → WP Multilang language code
                        $wp_lang_map = array(
                            $english_locale['id'] => 'en',
                            $arabic_locale['id']   => 'ar'
                        );
                      
                        // Build final hrefs with proper query string and &lang=
                        $english_href = $base . $english_locale['id'] . $iframe_param .
                                        (empty($iframe_param) ? '?' : '&') . 'lang=' . $wp_lang_map[$english_locale['id']];
                                      
                        $arabic_href  = $base . $arabic_locale['id'] . $iframe_param .
                                        (empty($iframe_param) ? '?' : '&') . 'lang=' . $wp_lang_map[$arabic_locale['id']];
                      
                        $english_class = ($current_locale_id == $english_locale['id']) ? 'active' : '';
                        $arabic_class  = ($current_locale_id == $arabic_locale['id']) ? 'active' : '';
                        ?>
                        <div class="switch-language" id="language-switcher">
                            <a class="lang-item en-lang <?php echo $english_class; ?>"
                               id="english-link"
                               href="<?php echo $english_href; ?>">
                                English
                            </a>
                            <a class="lang-item ar-lang <?php echo $arabic_class; ?>"
                               id="arabic-link"
                               href="<?php echo $arabic_href; ?>">
                                عربى
                            </a>
                        </div>
                        <?php
                    }
                }
                ?>
                <a class="my-account-button" href="https://csf-sudan.org/profile/login/">
                    <span>My Account</span>
                </a>
                <ul class="icon-list-items">
                    <li class="icon-inline-item">
                        <a href="https://www.facebook.com/csfsudan">
                            <span class="span-icon-list-icon">
                                <svg aria-hidden="true" class="e-font-icon-svg e-fab-facebook-f" viewBox="0 0 320 512" xmlns="http://www.w3.org/2000/svg"><path d="M279.14 288l14.22-92.66h-88.91v-60.13c0-25.35 12.42-50.06 52.24-50.06h40.42V6.26S260.43 0 225.36 0c-73.22 0-121.08 44.38-121.08 124.72v70.62H22.89V288h81.39v224h100.17V288z"></path></svg>
                            </span>
                        </a>
                    </li>
                    <li class="icon-inline-item">
                        <a href="https://twitter.com/CsfSudan">
                            <span class="span-icon-list-icon">
                                <svg aria-hidden="true" class="e-font-icon-svg e-fab-x-twitter" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z"></path></svg>
                            </span>
                        </a>
                    </li>
                    <li class="icon-inline-item">
                        <a href="https://www.youtube.com/channel/UCebxIqXd-ZBrPa_sBlSPZ6g">
                            <span class="span-icon-list-icon">
                                <svg aria-hidden="true" class="e-font-icon-svg e-fab-youtube" viewBox="0 0 576 512" xmlns="http://www.w3.org/2000/svg"><path d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597c-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zm-317.51 213.508V175.185l142.739 81.205-142.739 81.201z"></path></svg>
                            </span>
                        </a>
                    </li>
                    <li class="icon-inline-item">
                        <a href="https://www.linkedin.com/company/conflict-sensitivity-facility">
                        <span class="span-icon-list-icon">
                            <svg aria-hidden="true" class="e-font-icon-svg e-fab-linkedin-in" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M100.28 448h-92.88v-299.1h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.58 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68v-145.6c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.28 61.9 111.28 142.3V448z"></path></svg>
                        </span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="inner-main-container" style="background-color: #ECEFF0;">
            <div class="header-bottom-row">
                <div class="logo-container">
                    <a href="https://csf-sudan.org">
                        <img width="256" height="55" src="https://csf-sudan.org/wp-content/uploads/2024/08/csf-website-logos_256x55px-01.svg" alt="CSF Sudan Logo">
                    </a>
                </div>
               
                <nav class="main-navigation" id="custom-library-menu">
                    <?php
                    wp_nav_menu( array(
                        'menu' => 'Main Menu',
                        'container' => false,
                        'menu_class' => 'main-menu',
                    ) );
                    ?>
                </nav>
            </div>
        </div>
           
    </header>
<!-- /.navbar navbar-default pjJlHeader -->

<!-- Language Selection Popup -->
<div id="language-popup-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.6); z-index: 9998; justify-content: center; align-items: center;">
    <div style="background: url(https://csf-sudan.org/wp-content/uploads/2024/09/footer-curve.svg) no-repeat, #FFF; padding: 40px 50px; border-radius: 12px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.3); max-width: 400px; width: 90%; z-index: 9999;background-size: 320%;background-position: 46% 100%;">
        <h2 style="margin: 0 0 20px 0; font-family: 'Montserrat', sans-serif; color: #004393; font-weight: 700;">Welcome to the Library</h2>
        <p style="margin-bottom: 30px; font-size: 18px; color: #333;">Select Language | اختر اللغة</p>
        
        <div style="display: flex; flex-direction: column; gap: 15px;">
            <a href="#" id="select-en" style="display: block; padding: 12px 20px; background: #004393; color: #fff; text-decoration: none; border-radius: 8px; font-size: 16px; font-weight: 600;">
                English
            </a>
            <a href="#" id="select-ar" style="display: block; padding: 12px 20px; background: #004497; color: #fff; text-decoration: none; border-radius: 8px; font-size: 16px; font-weight: 600;">
                عربى
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Check if user has already chosen a language this session
    if (sessionStorage.getItem('languageChosen')) {
        return; // Don't show popup again this session
    }

    // Show the popup
    document.getElementById('language-popup-overlay').style.display = 'flex';

    // Get the existing PHPJabbers switcher links (they contain the correct locale params)
    const englishLink = document.getElementById('english-link');
    const arabicLink = document.getElementById('arabic-link');

    if (!englishLink || !arabicLink) {
        console.warn('PHPJabbers language links not found.');
        return;
    }

    // English button in popup
    document.getElementById('select-en').addEventListener('click', function(e) {
        e.preventDefault();
        
        // Append &lang=en to the PHPJabbers English URL
        let url = new URL(englishLink.href, window.location.origin);
        url.searchParams.set('lang', 'en');
        
        sessionStorage.setItem('languageChosen', 'true');
        window.location.href = url.toString();
    });

    // Arabic button in popup
    document.getElementById('select-ar').addEventListener('click', function(e) {
        e.preventDefault();
        
        // Append &lang=ar to the PHPJabbers Arabic URL
        let url = new URL(arabicLink.href, window.location.origin);
        url.searchParams.set('lang', 'ar');
        
        sessionStorage.setItem('languageChosen', 'true');
        window.location.href = url.toString();
    });
});
</script>
</body>
</html>