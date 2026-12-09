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
 * External service definitions for local_lmslabspages.
 *
 * @package    local_lmslabspages
 * @copyright  2024 BitAscii Solutions <bitascii.dev@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

$functions = [
    'local_lmslabspages_page_delete' => [
        'classname' => 'local_lmslabspages\\external\\page\\delete',
        'description' => 'Delete a custom page or section',
        'type' => 'write',
        'ajax' => true,
        'capabilities' => 'local/lmslabspages:manage',
    ],
    'local_lmslabspages_page_move_up' => [
        'classname' => 'local_lmslabspages\\external\\page\\move_up',
        'description' => 'Move a custom page or section up',
        'type' => 'write',
        'ajax' => true,
        'capabilities' => 'local/lmslabspages:manage',
    ],
    'local_lmslabspages_page_move_down' => [
        'classname' => 'local_lmslabspages\\external\\page\\move_down',
        'description' => 'Move a custom page or section down',
        'type' => 'write',
        'ajax' => true,
        'capabilities' => 'local/lmslabspages:manage',
    ],
    'local_lmslabspages_feedback_submit' => [
        'classname' => 'local_lmslabspages\\external\\feedback\\submit',
        'description' => 'Save whether a custom page was helpful',
        'type' => 'write',
        'ajax' => true,
        'loginrequired' => true,
    ],
    'local_lmslabspages_ack_confirm' => [
        'classname' => 'local_lmslabspages\\external\\ack\\confirm',
        'description' => 'Record that the current user has read a custom page',
        'type' => 'write',
        'ajax' => true,
        'loginrequired' => true,
    ],
];
