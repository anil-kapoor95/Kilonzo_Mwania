<?php
/**
 * EXTERNAL PAGE WITH CUSTOM HEADER AND DYNAMIC WP MENU
 * ------------------------------------------------
 * This file includes the fix for displaying multi-level (dropdown) menus via CSS.
 */

// 1. BOOTSTRAP WORDPRESS
define( 'WP_USE_THEMES', false );

// Go one directory UP (../) to find wp-load.php
require_once(dirname(dirname(dirname(dirname(__FILE__)))) . '/wp-load.php');
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Knowledge Hub</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
    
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
            color: #FFFFFF;
            background-color: #004393;
            border-radius: 25px;
            cursor: default;
        }

        /* --- MY ACCOUNT BUTTON STYLES (Unchanged) --- */
        .my-account-button {
            background-color: #004497;
            font-family: "Montserrat", Sans-serif;
            font-size: 14px;
            font-weight: normal;
            font-style: normal;
            border-radius: 17px;
            padding: 8px 15px 8px 15px; 
            line-height: 1; 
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
            margin: 0;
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
            margin: 0;
            padding: 0;
            display: flex; 
            justify-content: flex-end; 
            align-items: center;
            gap: 25px;
            font-family: "Montserrat", Sans-serif;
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
    </style>
</head>

<body <?php body_class(); ?>>
    
    <header class="custom-header">
        <div class="inner-main-container">
            <div class="header-top-row">
                <div class="switch-language" id="language-switcher">
                    <a class="lang-item en-lang active" id="english-link" href="https://csf-sudan.org/">English</a>
                    <a class="lang-item ar-lang" id="arabic-link" href="https://csf-sudan.org/ar/">عربى</a>
                </div>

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
                                <svg aria-hidden="true" class="e-font-icon-svg e-fab-youtube" viewBox="0 0 576 512" xmlns="http://www.w3.org/2000/svg"><path d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zm-317.51 213.508V175.185l142.739 81.205-142.739 81.201z"></path></svg>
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
                <div class="menu-search-container">
                    <nav class="main-navigation">
                        <?php
                        // --- DYNAMIC WP MENU CALL: REMOVED 'depth => 1' to allow sub-menus to generate ---
                        wp_nav_menu( array(
                            'menu' => 'Main Menu', 
                            'container' => false, 
                            'menu_class' => 'main-menu', 
                            // Removed 'depth' argument
                        ) );
                        ?>
                    </nav>
                    
                    <li class="astm-search-menu is-menu is-dropdown menu-item search-icon-wrapper">
                        <a href="#" role="button" aria-label="Search Icon Link" id="search-toggle">
                            <svg width="20" height="20" class="search-icon" role="img" viewBox="2 9 20 5" focusable="false" aria-label="Search">
                                <path class="search-icon-path" d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"></path>
                            </svg>
                        </a>
                        
                        <form class="is-search-form is-form-style is-form-style-3 is-form-id-0 search-form-hidden" id="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get" role="search">
                            <label for="is-search-input-0">
                                <span class="is-screen-reader-text">Search for:</span>
                                <input type="search" id="is-search-input-0" name="s" value="" class="is-search-input" placeholder="Search here...">
                            </label>
                            <button type="submit" class="is-search-submit">
                                <span class="is-screen-reader-text">Search Button</span>
                                <span class="is-search-icon">
                                    <svg focusable="false" aria-label="Search" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24px"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"></path></svg>
                                </span>
                            </button>
                        </form>
                    </li>
                </div>
            </div>

            
        </div> </header>

<?php
mt_srand();
$index = mt_rand(1, 9999);
?>
<div id="pjWrapper">
	<div class="container-fluid pjJlContainer">
		<?php
		if(!empty($tpl['arr']))
		{ 
			?>
			<div class="row pjJlListResults pjJlListResultsAlt">
				<?php
				foreach($tpl['arr'] as $k => $v)
				{ 
					$job_title = stripslashes($v['job_title'] . " / " . $v['job_refid']);
					if ($tpl['option_arr']['o_seo_url'] == 'No')
					{
						$url = $_SERVER['SCRIPT_NAME'] . '?controller=pjLoad&amp;action=pjActionView&amp;id=' . $v['id'] .(isset($_GET['iframe']) ? '&amp;iframe' : NULL);
						if(!empty($tpl['option_arr']['o_job_page']))
						{
							$url = $tpl['option_arr']['o_job_page'] . '?controller=pjLoad&amp;action=pjActionView&amp;id=' . $v['id'];
						}
					} else {
						$path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
						$path = $path == '/' ? '' : $path;
						$url = $path .'/'. $controller->friendlyURL($v['job_title']) . "-". $v['id'] . ".html";
					}
					$map = array(
						1 => 'pjJlResultTypeLightGreen',
						2 => 'pjJlResultTypeRed',
						3 => 'pjJlResultTypeBlue',
						4 => 'pjJlResultTypeOrange',
						5 => 'pjJlResultTypePurple',
						6 => 'pjJlResultTypeGreen'
					);
					?>
					<div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
						<a href="<?php echo $url;?>" class="pjJlResult">
							<p class="text-capitalize pjJlResultTitle"><?php echo html_entity_decode($job_title);?></p><!-- /.pjJlResultTitle -->
							
							<p class="pjJlResultSubTitle">Administrative/Clerical Jobs</p><!-- /.pjJlResultSubTitle -->
																	
							<span class="label label-default pjJlResultType <?php echo $map[$v['type_id']]; ?>"><?php echo $v['type_title'];?></span><!-- /.clearfix -->
																	
							<ul class="list-inline pjJlResultMeta">
								<li>
									<dl>
										<dt><?php _pj__('front_post_on');?>: </dt>
										<dd class="text-capitalize"><?php echo date($tpl['option_arr']['o_date_format'], strtotime($v['created']));?></dd>
									</dl>
								</li>
																	
								<?php
								if(!empty($v['company_name']))
								{
									?>
									<li>
										<dl>
											<dt><?php _pj__('front_label_company_name');?>: </dt>
											<dd class="text-capitalize"><?php echo pjSanitize::html($v['company_name']);?></dd>
										</dl>
									</li>
									<?php
								}
								if(!empty($v['lang_city'])) 
								{
									?>
									<li>
										<dl>
											<dt><?php _pj__('front_location');?>: </dt>
											<dd class="text-capitalize"><?php echo pjSanitize::html($v['lang_city']);?></dd>
										</dl>
									</li>
									<?php
								}else{
									if(!empty($v['address_city']))
									{
										?>
										<li>
											<dl>
												<dt><?php _pj__('front_location');?>: </dt>
												<dd class="text-capitalize"><?php echo pjSanitize::html($v['address_city']);?></dd>
											</dl>
										</li>
										<?php
									}
								} 
								?>
							</ul><!-- /.list-inline pjJlResultMeta -->
																	
							<p>
								<?php echo pjUtil::truncateDescription(pjUtil::html2txt(html_entity_decode($v['job_description'])), 200, ' ');?>
							</p>
																	
							<div class="pjJlResultActions">
								<button type="button" class="btn btn-default pjJlBtn pjJlBtnPrimary pjJlBtnViewDetails"><?php _pj__('front_btn_view_details');?></button>
							</div><!-- /.pjJlResultActions --><!-- /.col-lg-10 col-md-10 col-sm-10 col-xs-10 pjJlResultContent --><!-- /.row -->
						</a>
					</div><!-- /.col-lg-4 col-md-4 col-sm-6 col-xs-6 -->
					<?php
				} 
				?>
			</div><!-- /.row pjJlListResults pjJlListResultsAlt -->
			<?php
		}else{
			_pj__('front_label_no_found');
		} 
		?>
	</div><!-- /.container-fluid pjJlContainer -->
</div><!-- /.pjWrapper -->

<?php include_once dirname(__FILE__) . '/elements/loadjs.php';?>

<?php get_footer(); ?>
    
</body>
</html>