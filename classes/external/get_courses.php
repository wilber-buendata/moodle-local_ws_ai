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
 * External function to get courses.
 *
 * @package   local_ws_ai
 * @category  external
 * @copyright 2025
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_ws_ai\external;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/externallib.php');

use context_system;
use external_api;
use external_function_parameters;
use external_single_structure;
use external_multiple_structure;
use external_value;

/**
 * get_courses external API.
 */
class get_courses extends external_api {

    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'page' => new external_value(PARAM_INT, 'Page number starting at 1', VALUE_DEFAULT, 1),
            'perpage' => new external_value(PARAM_INT, 'Items per page (1-200)', VALUE_DEFAULT, 50),
            'includehidden' => new external_value(PARAM_BOOL, 'Include hidden courses', VALUE_DEFAULT, true),
            'includefrontpage' => new external_value(PARAM_BOOL, 'Include site front page (course id=1)', VALUE_DEFAULT, false),
        ]);
    }

    /**
     * Implementation.
     *
     * @param int $page
     * @param int $perpage
     * @param bool $includehidden
     * @param bool $includefrontpage
     * @return array
     */
    public static function execute(int $page = 1, int $perpage = 50, bool $includehidden = true, bool $includefrontpage = false): array {
        global $DB;

        $params = self::validate_parameters(self::execute_parameters(), [
            'page' => $page,
            'perpage' => $perpage,
            'includehidden' => $includehidden,
            'includefrontpage' => $includefrontpage,
        ]);

        $context = context_system::instance();
        self::validate_context($context);
        require_capability('local/ws_ai:use_webservices', $context);

        $page = max(1, (int)$params['page']);
        $perpage = min(200, max(1, (int)$params['perpage']));

        $where = '1 = 1';
        $paramsql = [];
        if (!$params['includehidden']) {
            $where .= ' AND visible = 1';
        }
        if (!$params['includefrontpage']) {
            $where .= ' AND id <> 1';
        }

        $total = $DB->count_records_select('course', $where, $paramsql);
        $offset = ($page - 1) * $perpage;
        $records = $DB->get_records_select('course', $where, $paramsql, 'id ASC',
            'id, shortname, fullname, idnumber, category AS categoryid, visible, startdate, enddate, timecreated, timemodified',
            $offset, $perpage);

        $courses = [];
        foreach ($records as $c) {
            $courses[] = [
                'id' => (int)$c->id,
                'shortname' => (string)$c->shortname,
                'fullname' => (string)$c->fullname,
                'idnumber' => (string)$c->idnumber,
                'categoryid' => (int)$c->categoryid,
                'visible' => (bool)$c->visible,
                'startdate' => (int)$c->startdate,
                'enddate' => (int)$c->enddate,
                'timecreated' => (int)$c->timecreated,
                'timemodified' => (int)$c->timemodified,
            ];
        }

        $pages = ($perpage > 0) ? (int)ceil($total / $perpage) : 0;

        return [
            'data' => $courses,
            'pagination' => [
                'total' => (int)$total,
                'page' => (int)$page,
                'perpage' => (int)$perpage,
                'pages' => (int)$pages,
            ],
        ];
    }

    /**
     * Returns.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'data' => new external_multiple_structure(
                new external_single_structure([
                    'id' => new external_value(PARAM_INT, 'Course ID'),
                    'shortname' => new external_value(PARAM_TEXT, 'Short name'),
                    'fullname' => new external_value(PARAM_TEXT, 'Full name'),
                    'idnumber' => new external_value(PARAM_RAW, 'ID number'),
                    'categoryid' => new external_value(PARAM_INT, 'Category ID'),
                    'visible' => new external_value(PARAM_BOOL, 'Visibility flag'),
                    'startdate' => new external_value(PARAM_INT, 'Unix start date'),
                    'enddate' => new external_value(PARAM_INT, 'Unix end date'),
                    'timecreated' => new external_value(PARAM_INT, 'Unix time created'),
                    'timemodified' => new external_value(PARAM_INT, 'Unix time modified'),
                ])
            ),
            'pagination' => new external_single_structure([
                'total' => new external_value(PARAM_INT, 'Total number of courses (matching the filter)'),
                'page' => new external_value(PARAM_INT, 'Current page (1-based)'),
                'perpage' => new external_value(PARAM_INT, 'Items per page'),
                'pages' => new external_value(PARAM_INT, 'Total pages'),
            ]),
        ]);
    }
}
