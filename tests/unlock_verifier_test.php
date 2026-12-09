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
 * Tests for the LMS Labs licence check.
 *
 * @package    local_lmslabspages
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_lmslabspages;

/**
 * Tests for the LMS Labs licence check.
 *
 * @covers \local_lmslabspages\unlock_verifier
 */
final class unlock_verifier_test extends \advanced_testcase {
    /**
     * Without credentials the plugin stays locked, and no call leaves the site.
     */
    public function test_locked_without_credentials(): void {
        $this->resetAfterTest();
        unlock_verifier::clear_cache();
        $this->assertFalse(unlock_verifier::is_unlocked(true));
        $this->assertStringContainsString('50', unlock_verifier::locked_message());
    }

    /**
     * Once lms-labs.com has confirmed the unlock, the site stays unlocked.
     */
    public function test_unlocked_once_confirmed(): void {
        $this->resetAfterTest();
        set_config(unlock_verifier::PERM_KEY, '1', 'local_lmslabspages');
        $this->assertTrue(unlock_verifier::is_unlocked());
    }
}
