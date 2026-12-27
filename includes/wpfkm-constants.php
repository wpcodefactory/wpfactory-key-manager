<?php
/**
 * WPFactory Key Manager - Constants
 *
 * Every plugin bundles its own copy of this library. On a site with several copies, `wpfactory_key_manager()` comes
 * from the copy that loads first and the classes come from the copy that loads last. So a constant that the classes
 * use must not depend on that function: the function of an older copy does not define it.
 *
 * Composer loads this file by itself (see `files` in composer.json), once per site, also when an older copy loads
 * first. The files that use the constant require it as well.
 *
 * @version 1.1.3
 * @since   1.1.3
 *
 * @author  WPFactory
 */

defined( 'WPFKM_WEBSITE_URL' ) || define( 'WPFKM_WEBSITE_URL', 'https://wpfactory.com' );
