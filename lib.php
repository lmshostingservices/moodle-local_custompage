<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Library functions for local_lmslabspages plugin.
 *
 * @package    local_lmslabspages
 * @copyright  2024 BitAscii Solutions <bitascii.dev@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

declare(strict_types=1);

if (!defined('CONTEXT_LMSLABSPAGES')) {
    define('CONTEXT_LMSLABSPAGES', 76);
}

/**
 * Stop here with the locked message unless the plugin is unlocked for this site (LMS Labs licence).
 *
 * Creating and managing pages needs the unlock. Pages that already exist stay readable, so links
 * people have bookmarked keep working. Call this after the page URL and context are set.
 */
function local_lmslabspages_require_unlocked(): void {
    global $OUTPUT;
    if (\local_lmslabspages\unlock_verifier::is_unlocked(true)) {
        return;
    }
    echo $OUTPUT->header();
    echo $OUTPUT->notification(\local_lmslabspages\unlock_verifier::locked_message(), 'warning');
    if (has_capability('moodle/site:config', \core\context\system::instance())) {
        echo $OUTPUT->single_button(
            new moodle_url('/admin/settings.php', ['section' => 'local_lmslabspages']),
            get_string('apicredentials', 'local_lmslabspages'),
            'get'
        );
    }
    echo $OUTPUT->footer();
    exit;
}

/**
 * Legacy after_config callback (Moodle 4.4). On 4.5+ the \core\hook\after_config hook is used instead
 * and core skips this function because a hook callback is registered.
 */
function local_lmslabspages_after_config(): void {
    \local_lmslabspages\hook_callbacks::register_context_level();
}

/**
 * Serve the plugin's files (page body images, documents, card images), applying the page's audience.
 *
 * @param stdClass $course
 * @param stdClass|null $cm
 * @param context $context
 * @param string $filearea
 * @param array $args
 * @param bool $forcedownload
 * @param array $options
 * @return bool false if the file is not found or not visible; otherwise the file is sent and the script ends.
 */
function local_lmslabspages_pluginfile(
    $course,
    $cm,
    $context,
    string $filearea,
    array $args,
    bool $forcedownload,
    array $options = []
): bool {
    if (!in_array($filearea, ['content', 'documents', 'cardimage'], true) || $context->contextlevel != CONTEXT_LMSLABSPAGES) {
        return false;
    }

    $page = \local_lmslabspages\local\models\page::get_record(['id' => $context->instanceid]);
    if (!$page) {
        return false;
    }
    \local_lmslabspages\permission::require_login_for_page($page);
    if (!\local_lmslabspages\permission::can_view_page($page)) {
        return false;
    }

    $filename = array_pop($args);
    $filepath = $args ? '/' . implode('/', $args) . '/' : '/';
    $file = get_file_storage()->get_file($context->id, 'local_lmslabspages', $filearea, 0, $filepath, $filename);
    if (!$file || $file->is_directory()) {
        return false;
    }

    send_stored_file($file, DAYSECS, 0, $forcedownload, $options);
}
