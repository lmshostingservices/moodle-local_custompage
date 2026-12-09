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
 * Install steps for local_lmslabspages: take over pages made with local_custompage.
 *
 * @package    local_lmslabspages
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Move pages, their contexts, files, settings and permissions across from local_custompage.
 *
 * Pages keep their ids and their contexts keep their ids, so links, blocks and role overrides
 * on each page carry over. Moved rows are removed from the old tables, so uninstalling
 * local_custompage afterwards removes nothing that now belongs to this plugin.
 *
 * @return bool
 */
function xmldb_local_lmslabspages_install() {
    global $CFG, $DB;
    require_once($CFG->dirroot . '/local/lmslabspages/lib.php');

    $dbman = $DB->get_manager();
    if (!$dbman->table_exists('local_custompages')) {
        return true;
    }

    // Settings.
    foreach ((array) get_config('local_custompage') as $name => $value) {
        if ($name !== 'version') {
            set_config($name, $value, 'local_lmslabspages');
        }
    }

    $fix = function (?string $text): ?string {
        if ($text === null) {
            return null;
        }
        return str_replace(
            ['local_custompage\\custompage\\', 'local_custompage', '/local/custompage/', 'local-custompage'],
            ['local_lmslabspages\\lmslabspages\\', 'local_lmslabspages', '/local/lmslabspages/', 'local-lmslabspages'],
            $text
        );
    };

    $transaction = $DB->start_delegated_transaction();

    // Pages keep their ids, so the instanceid of every page context stays valid.
    $pageids = [];
    foreach ($DB->get_records('local_custompages', null, 'id ASC') as $page) {
        foreach (['content', 'cardsummary', 'designcss', 'designcsscompiled'] as $field) {
            if (property_exists($page, $field)) {
                $page->$field = $fix($page->$field);
            }
        }
        $DB->import_record('local_lmslabspages', $page);
        $pageids[] = (int) $page->id;
    }
    $children = [
        'local_custompage_audience' => 'local_lmslabspages_audience',
        'local_custompage_feedback' => 'local_lmslabspages_feedback',
        'local_custompage_ack' => 'local_lmslabspages_ack',
        'local_custompage_standard' => 'local_lmslabspages_standard',
    ];
    foreach ($children as $old => $new) {
        if (!$dbman->table_exists($old)) {
            continue;
        }
        foreach ($DB->get_records($old, null, 'id ASC') as $row) {
            if (isset($row->classname)) {
                $row->classname = $fix($row->classname);
            }
            if (isset($row->configdata)) {
                $row->configdata = $fix($row->configdata);
            }
            $DB->import_record($new, $row);
        }
    }
    foreach (
        ['local_lmslabspages', 'local_lmslabspages_audience', 'local_lmslabspages_feedback',
            'local_lmslabspages_ack', 'local_lmslabspages_standard'] as $table
    ) {
        $DB->get_manager()->reset_sequence(new xmldb_table($table));
    }

    // Page contexts move from the old context level (75) to this plugin's level.
    $DB->set_field('context', 'contextlevel', CONTEXT_LMSLABSPAGES, ['contextlevel' => 75]);
    $DB->set_field('role_context_levels', 'contextlevel', CONTEXT_LMSLABSPAGES, ['contextlevel' => 75]);

    // Blocks on page views.
    foreach (
        ['local-custompage-view' => 'local-lmslabspages-view', 'local-custompage-home' => 'local-lmslabspages-home',
            'local-custompage-*' => 'local-lmslabspages-*'] as $old => $new
    ) {
        $DB->set_field('block_instances', 'pagetypepattern', $new, ['pagetypepattern' => $old]);
    }

    // Files (page bodies, documents, card images) keep their context and item ids.
    $fs = get_file_storage();
    $files = $DB->get_records('files', ['component' => 'local_custompage']);
    foreach ($files as $filerecord) {
        $file = $fs->get_file_instance($filerecord);
        if ($file->is_directory()) {
            $file->delete();
            continue;
        }
        if (
            !$fs->file_exists(
                $file->get_contextid(),
                'local_lmslabspages',
                $file->get_filearea(),
                $file->get_itemid(),
                $file->get_filepath(),
                $file->get_filename()
            )
        ) {
            $fs->create_file_from_storedfile(['component' => 'local_lmslabspages'], $file);
        }
        $file->delete();
    }

    // Role permissions and overrides.
    foreach (
        $DB->get_records_select(
            'role_capabilities',
            $DB->sql_like('capability', ':cap'),
            ['cap' => 'local/custompage:%']
        ) as $rc
    ) {
        $newcap = str_replace('local/custompage:', 'local/lmslabspages:', $rc->capability);
        if (
            !$DB->record_exists('role_capabilities', ['roleid' => $rc->roleid, 'contextid' => $rc->contextid,
                'capability' => $newcap])
        ) {
            unset($rc->id);
            $rc->capability = $newcap;
            $DB->insert_record('role_capabilities', $rc);
        }
    }

    // Clear the old tables so the old plugin's uninstall finds nothing to delete.
    foreach (array_keys($children) as $old) {
        if ($dbman->table_exists($old)) {
            $DB->delete_records($old);
        }
    }
    $DB->delete_records('local_custompages');

    $transaction->allow_commit();

    \core\context_helper::reset_caches();
    \cache_helper::purge_all();
    return true;
}
