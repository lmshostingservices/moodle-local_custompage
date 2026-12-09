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

namespace local_lmslabspages;

use advanced_testcase;
use local_lmslabspages\custom_context\context_lmslabspages;
use local_lmslabspages\event\lmslabspages_viewed;
use stdClass;

/**
 * Event tests for local_lmslabspages.
 *
 * @package    local_lmslabspages
 * @copyright  2024 BitAscii Solutions <bitascii.dev@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_lmslabspages\event\lmslabspages_viewed
 * @group      local_lmslabspages
 */
final class event_test extends advanced_testcase {
    /**
     * Viewed event should snapshot the real custom pages table.
     */
    public function test_lmslabspages_viewed_uses_local_lmslabspages_table(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $pagedata = new stdClass();
        $pagedata->name = 'Viewed page';
        $pagedata->title = '';
        $page = \local_lmslabspages\local\helpers\page::create_page($pagedata);
        $context = context_lmslabspages::instance((int) $page->get('id'));

        $event = lmslabspages_viewed::create_from_object($page->to_record(), $context);

        $this->assertSame('local_lmslabspages', $event->objecttable);
        $snapshot = $event->get_record_snapshot('local_lmslabspages', (int) $page->get('id'));
        $this->assertSame((int) $page->get('id'), (int) $snapshot->id);
        $this->assertSame('Viewed page', $snapshot->name);
    }
}
