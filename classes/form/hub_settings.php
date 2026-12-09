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

declare(strict_types=1);

namespace local_lmslabspages\form;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/formslib.php');

/**
 * Resource hub wizard, step 1: name, who it is for, main menu.
 *
 * @package     local_lmslabspages
 * @copyright   2024 BitAscii Solutions <bitascii.dev@gmail.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hub_settings extends \moodleform {
    /**
     * Form definition.
     */
    protected function definition() {
        $mform = $this->_form;
        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);
        $mform->addElement('hidden', 'step', 1);
        $mform->setType('step', PARAM_INT);

        $mform->addElement('text', 'name', get_string('hubname', 'local_lmslabspages'), ['size' => 50, 'maxlength' => 255]);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required', null, 'client');
        $mform->addHelpButton('name', 'hubname', 'local_lmslabspages');

        $mform->addElement('textarea', 'intro', get_string('hubintro', 'local_lmslabspages'), ['rows' => 3, 'cols' => 60]);
        $mform->setType('intro', PARAM_TEXT);
        $mform->addHelpButton('intro', 'hubintro', 'local_lmslabspages');

        $options = [
            'all' => get_string('audiencechoice_all', 'local_lmslabspages'),
            'public' => get_string('audiencechoice_public', 'local_lmslabspages'),
            'roles' => get_string('audiencechoice_roles', 'local_lmslabspages'),
            'people' => get_string('audiencechoice_people', 'local_lmslabspages'),
            'managers' => get_string('audiencechoice_managers', 'local_lmslabspages'),
        ];
        if (!empty($this->_customdata['keep'])) {
            // The hub's current audience is a mix this form can't show: offer to keep it.
            $options = ['keep' => get_string('audiencechoice_keep', 'local_lmslabspages', $this->_customdata['keep'])] + $options;
        }
        $radios = [];
        foreach ($options as $value => $label) {
            $radios[] = $mform->createElement('radio', 'audience', '', $label, $value);
        }
        $mform->addGroup($radios, 'audiencegroup', get_string('hubaudience', 'local_lmslabspages'), '<br>', false);
        $mform->setDefault('audience', 'all');
        $mform->addHelpButton('audiencegroup', 'hubaudience', 'local_lmslabspages');

        $roles = \local_lmslabspages\local\helpers\audience::selectable_roles();
        $mform->addElement(
            'autocomplete',
            'roles',
            get_string('audience_rolesname', 'local_lmslabspages'),
            $roles,
            ['multiple' => true, 'noselectionstring' => get_string('none')]
        );
        $mform->addHelpButton('roles', 'audience_rolesname', 'local_lmslabspages');
        $mform->hideIf('roles', 'audience', 'neq', 'roles');

        $mform->addElement('autocomplete', 'users', get_string('audience_usersname', 'local_lmslabspages'), [], [
            'ajax' => 'core_user/form_user_selector',
            'multiple' => true,
            'noselectionstring' => get_string('none'),
            'valuehtmlcallback' => [\local_lmslabspages\form\page::class, 'owner_label'],
        ]);
        $mform->hideIf('users', 'audience', 'neq', 'people');

        $mform->addElement(
            'advcheckbox',
            'showinprimarynav',
            get_string('showinprimarynav', 'local_lmslabspages'),
            get_string('hubinmenu_desc', 'local_lmslabspages')
        );
        $mform->setDefault('showinprimarynav', 1);
        $mform->addElement('text', 'title', get_string('menulabel', 'local_lmslabspages'), ['size' => 30, 'maxlength' => 255]);
        $mform->setType('title', PARAM_TEXT);
        $mform->addHelpButton('title', 'menulabel', 'local_lmslabspages');
        $mform->hideIf('title', 'showinprimarynav', 'notchecked');

        page::add_ownership_fields($mform);
        page::add_confirmation_fields($mform, 'hub', false);

        $this->add_action_buttons(true, get_string('savenext', 'local_lmslabspages'));
    }

    /**
     * Validation.
     *
     * @param array $data
     * @param array $files
     * @return array
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        if (trim((string) $data['name']) === '') {
            $errors['name'] = get_string('required');
        }
        if (($data['audience'] ?? '') === 'roles' && empty($data['roles'])) {
            $errors['roles'] = get_string('chooseroles', 'local_lmslabspages');
        }
        if (($data['audience'] ?? '') === 'people' && empty($data['users'])) {
            $errors['users'] = get_string('choosepeople', 'local_lmslabspages');
        }
        return $errors;
    }
}
