<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the
 * installation. You don't have to use the web site, you can
 * copy this file to "wp-config.php" and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://codex.wordpress.org/Editing_wp-config.php
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define('DB_NAME', 'swifkjio_wp601');

/** MySQL database username */
define('DB_USER', 'swifkjio_wp601');

/** MySQL database password */
define('DB_PASSWORD', '1(3FSO0V!p');

/** MySQL hostname */
define('DB_HOST', 'localhost');

/** Database Charset to use in creating database tables. */
define('DB_CHARSET', 'utf8mb4');

/** The Database Collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         'nd97qbqkju0usisuk4bnboszst52hy4njzelwkb7hcbbhe1zhj5rzixtqomky2jg');
define('SECURE_AUTH_KEY',  'uimqk2lba6f4fx4vvxkd3hxuxzfbia7nbcvszzlmlpptwllrbvsm1moefnz30gfq');
define('LOGGED_IN_KEY',    'zx0spqhzrjgjg18zq6kitv9qpsdgidrddfgqpgdwtnupz1pjpetst4n9sgxmofnl');
define('NONCE_KEY',        'luiehd6yjochbvuuvlptm5ekowdsjj4witbv7nkpfoa7slmrl4zri4prufg6ax6x');
define('AUTH_SALT',        'szev0pgromzvq6o2dz0ctusegentmhjy2hojlltntne6aiyiz6gh0ceukhc8egit');
define('SECURE_AUTH_SALT', 'm6l3jmlv4aipq2fp1iznh97hq9wsjyd9aygex1ytcaa5zoemmlue5aluxdg4wksl');
define('LOGGED_IN_SALT',   'y35p8t0uncjwjaxqw057njggr3eafbnyunlewdxlaregltjy0geukvjuuv0wdk30');
define('NONCE_SALT',       'dz9v7rqn8qfrhc6wxvhbajc2la7cqklyswcrjgt2sqzpde5xh0ijrhbkxhjebwpy');

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix  = 'wpxl_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the Codex.
 *
 * @link https://codex.wordpress.org/Debugging_in_WordPress
 */
define('WP_DEBUG', false);

/* That's all, stop editing! Happy blogging. */

/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');
