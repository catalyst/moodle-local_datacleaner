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

namespace local_datacleaner;

use PHPUnit\Framework\Attributes\CoversNothing;

/**
 * Deliberately broken tests, only used to see how CI reports each kind of problem.
 *
 * @package    local_datacleaner
 * @copyright  2026 Catalyst IT
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversNothing]
final class ci_breakage_test extends \advanced_testcase {
    /**
     * A normal assertion failure.
     */
    public function test_failing_assertion(): void {
        $this->assertSame('expected', 'actual');
    }

    /**
     * An uncaught exception.
     */
    public function test_exception(): void {
        throw new \moodle_exception('nonexistentstring', 'local_datacleaner');
    }

    /**
     * A database error.
     */
    public function test_database_error(): void {
        global $DB;
        $DB->get_records('local_datacleaner_no_such_table');
    }

    /**
     * Output during a test, which is risky.
     */
    public function test_risky_output(): void {
        echo "unexpected output\n";
        $this->assertTrue(true);
    }

    /**
     * A deprecation.
     */
    public function test_deprecation(): void {
        trigger_error('This is a deliberate deprecation', E_USER_DEPRECATED);
        $this->assertTrue(true);
    }

    /**
     * A skipped test.
     */
    public function test_skipped(): void {
        $this->markTestSkipped('Deliberately skipped.');
    }

    /**
     * An incomplete test.
     */
    public function test_incomplete(): void {
        $this->markTestIncomplete('Deliberately incomplete.');
    }
}
