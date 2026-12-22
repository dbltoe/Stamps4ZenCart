<?php
/**
 * Stamps4ZenCart -- turning a label's base64 text back into the file.
 *
 * Stamps.com sends each label (a PNG or a PDF) as base64 text inside its JSON
 * answer, and the first print of a label waits in the admin's session the same
 * way. This is the one place that text is decoded. The bytes it returns are
 * only ever sent to the browser as an image or a PDF, or handed to the printer
 * page; nothing here, or anywhere in the plugin, runs them.
 *
 * s4z_classes.php loads this file with require_once.
 *
 * Written for PHP 7.4 through 8.5 and Zen Cart 1.5.8 through 3.0.0.
 *
 * @package  Stamps4ZenCart
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 */

if (!defined('IS_ADMIN_FLAG') || IS_ADMIN_FLAG !== true) {
    die('Illegal Access');
}

if (!function_exists('s4z_label_bytes')) {
    /**
     * The file a label's base64 text stands for, or '' when the text isn't
     * valid base64.
     *
     * @param mixed $text
     * @return string
     */
    function s4z_label_bytes($text)
    {
        $bytes = base64_decode((string)$text, true);
        return ($bytes === false) ? '' : $bytes;
    }
}
