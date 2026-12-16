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
 *
 * Datacleaner library file of related Moodle functions.
 *
 * @package    local_datacleaner
 * @copyright  2015 Nigel Cunningham <nigelc@catalyst-au.net>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * This function should be called instead of core_course_external::get_categories().
 *
 * See Issue #2.
 *
 * @return array Categories.
 */
function local_datacleaner_get_categories() {
    global $DB;
    static $categories = null;

    if (is_null($categories)) {
        // Fetch from database.
        // Preload the contexts too, so context_coursecat::instance() doesn't query once per category.
        $ctxfields = context_helper::get_preload_record_columns_sql('ctx');
        $categories = $DB->get_records_sql(
            "SELECT cc.*, $ctxfields
               FROM {course_categories} cc
          LEFT JOIN {context} ctx ON ctx.instanceid = cc.id AND ctx.contextlevel = :level",
            ['level' => CONTEXT_COURSECAT]
        );
        foreach ($categories as $category) {
            context_helper::preload_from_record($category);
        }

        // Sort by path.
        usort($categories, function ($a, $b) {
            return strcmp($a->path, $b->path);
        });

        // Convert all to array.
        for ($i = 0; $i < count($categories); $i++) {
            $categories[$i] = (array)$categories[$i];
        }
    }

    return $categories;
}

/**
 * Function used to handle mtrace into datacleaner logs
 *
 * @param string $message Message to output
 * @param string $eol End of line character
 */
function local_datacleaner_mtrace_wrapper(string $message, string $eol = ''): void {
    echo $message . $eol;
    \local_datacleaner\clean::log($message . $eol);
}
