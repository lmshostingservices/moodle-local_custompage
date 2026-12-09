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
 * Admin settings for local_lmslabspages.
 *
 * @package    local_lmslabspages
 * @copyright  2024 BitAscii Solutions <bitascii.dev@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// The category gets its own name so the settings page can use the plugin's name, which the Plugins overview links to.
$ADMIN->add('appearance', new admin_category('local_lmslabspages_category', new lang_string('pluginname', 'local_lmslabspages')));

$managepage = new admin_externalpage(
    'local_lmslabspages_manage',
    new lang_string('managepages', 'local_lmslabspages'),
    new moodle_url('/local/lmslabspages/index.php'),
    'local/lmslabspages:manage'
);
$ADMIN->add('local_lmslabspages_category', $managepage);
$ADMIN->add('local_lmslabspages_category', new admin_externalpage(
    'local_lmslabspages_confirmations',
    new lang_string('ackr_title', 'local_lmslabspages'),
    new moodle_url('/local/lmslabspages/confirmations.php'),
    'local/lmslabspages:viewconfirmations'
));

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_lmslabspages', new lang_string('intranetsettings', 'local_lmslabspages'));
    if ($ADMIN->fulltree) {
        // LMS Labs licence: say so on this settings page while the plugin is locked.
        if (optional_param('section', '', PARAM_ALPHANUMEXT) === 'local_lmslabspages') {
            if (!\local_lmslabspages\unlock_verifier::is_unlocked(true)) {
                \local_lmslabspages\unlock_verifier::show_unlock_notice();
            }
        }
        $settings->add(new admin_setting_heading(
            'local_lmslabspages/apicredentials',
            new lang_string('apicredentials', 'local_lmslabspages'),
            new lang_string('apicredentials_desc', 'local_lmslabspages')
        ));
        $settings->add(new admin_setting_configtext(
            'local_lmslabspages/siteid',
            new lang_string('siteid', 'local_lmslabspages'),
            new lang_string('siteid_desc', 'local_lmslabspages'),
            '',
            PARAM_TEXT
        ));
        $settings->add(new admin_setting_configpasswordunmask(
            'local_lmslabspages/apikey',
            new lang_string('apikey', 'local_lmslabspages'),
            new lang_string('apikey_desc', 'local_lmslabspages'),
            ''
        ));
        $setting = new admin_setting_configtext(
            'local_lmslabspages/homelabel',
            new lang_string('homelabel', 'local_lmslabspages'),
            new lang_string('homelabel_desc', 'local_lmslabspages'),
            '',
            PARAM_TEXT,
            30
        );
        $settings->add($setting);
        $setting = new admin_setting_configcheckbox(
            'local_lmslabspages/homeinmenu',
            new lang_string('homeinmenu', 'local_lmslabspages'),
            new lang_string('homeinmenu_desc', 'local_lmslabspages'),
            0
        );
        $settings->add($setting);
        $setting = new admin_setting_pickroles(
            'local_lmslabspages/homemenuroles',
            new lang_string('homemenuroles', 'local_lmslabspages'),
            new lang_string('homemenuroles_desc', 'local_lmslabspages'),
            []
        );
        $settings->add($setting);
        $setting = new admin_setting_confightmleditor(
            'local_lmslabspages/homeintro',
            new lang_string('homeintro', 'local_lmslabspages'),
            new lang_string('homeintro_desc', 'local_lmslabspages'),
            ''
        );
        $settings->add($setting);
    }
    $ADMIN->add('local_lmslabspages_category', $settings);

    // Also list it under Plugins > Local plugins, where people look for a plugin's settings.
    $ADMIN->add('localplugins', new admin_externalpage(
        'local_lmslabspages_pluginsettings',
        new lang_string('pluginname', 'local_lmslabspages'),
        new moodle_url('/admin/settings.php', ['section' => 'local_lmslabspages'])
    ));
}
