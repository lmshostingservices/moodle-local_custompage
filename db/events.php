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
 * Event observers: page access follows role and account changes straight away.
 *
 * @package     local_lmslabspages
 * @copyright   2024 BitAscii Solutions <bitascii.dev@gmail.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$observers = [
    ['eventname' => '\core\event\role_assigned', 'callback' => '\local_lmslabspages\observer::role_changed'],
    ['eventname' => '\core\event\role_unassigned', 'callback' => '\local_lmslabspages\observer::role_changed'],
    ['eventname' => '\core\event\user_updated', 'callback' => '\local_lmslabspages\observer::user_changed'],
    ['eventname' => '\core\event\user_deleted', 'callback' => '\local_lmslabspages\observer::user_changed'],
];
