<?php
/** Meridian bootstrap. Client-specific code belongs in a child theme. */
if (!defined('ABSPATH')) exit;
define('MERIDIAN_VERSION', '0.1.7');
foreach (['setup','content-types','settings','fields','images','query','ordering','assets','blocks','patterns','starter','admin','showcase'] as $module) {
    require_once get_template_directory() . '/inc/' . $module . '.php';
}
