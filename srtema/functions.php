<?php
/**
 * SMTI Modern functions.
 */
if (!defined('ABSPATH')) exit;

define('SMTI_VERSION', '1.1.0');
define('SMTI_DIR', get_template_directory());
define('SMTI_URI', get_template_directory_uri());

require_once SMTI_DIR . '/inc/theme-setup.php';
require_once SMTI_DIR . '/inc/enqueue.php';
require_once SMTI_DIR . '/inc/customizer.php';
require_once SMTI_DIR . '/inc/widgets.php';
require_once SMTI_DIR . '/inc/breadcrumbs.php';
require_once SMTI_DIR . '/inc/template-functions.php';
