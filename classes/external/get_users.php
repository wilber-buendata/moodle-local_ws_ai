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
 * External function to get users.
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
use external_format_value;
use moodle_exception;

/**
 * get_users external API.
 */
class get_users extends external_api {

    /**
     * Describes the parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'page' => new external_value(PARAM_INT, 'Page number starting at 1', VALUE_DEFAULT, 1),
            'perpage' => new external_value(PARAM_INT, 'Items per page (1-200)', VALUE_DEFAULT, 50),
            'includesuspended' => new external_value(PARAM_BOOL, 'Include suspended users', VALUE_DEFAULT, true),
        ]);
    }

    /**
     * The actual function implementation.
     *
     * @param int $page
     * @param int $perpage
     * @param bool $includesuspended
     * @return array
     */
    public static function execute(int $page = 1, int $perpage = 50, bool $includesuspended = true): array {
        global $DB;

        $params = self::validate_parameters(self::execute_parameters(), [
            'page' => $page,
            'perpage' => $perpage,
            'includesuspended' => $includesuspended,
        ]);

        $context = context_system::instance();
        self::validate_context($context);
        require_capability('local/ws_ai:use_webservices', $context);

        $page = max(1, (int)$params['page']);
        $perpage = min(200, max(1, (int)$params['perpage']));

        // Exclude guest account (id = 1) and deleted users from the query.
        $where = 'deleted = 0 AND id != 1';
        $paramsql = [];
        if (!$params['includesuspended']) {
            $where .= ' AND suspended = 0';
        }

        $total = $DB->count_records_select('user', $where, $paramsql);
        $offset = ($page - 1) * $perpage;
        $records = $DB->get_records_select('user', $where, $paramsql, 'id ASC',
            'id, username, firstname, lastname, email, suspended, auth, confirmed, timecreated, timemodified',
            $offset, $perpage);

        $users = [];
        foreach ($records as $u) {
            $users[] = [
                'id' => (int)$u->id,
                'username' => (string)$u->username,
                'firstname' => (string)$u->firstname,
                'lastname' => (string)$u->lastname,
                'email' => (string)$u->email,
                'suspended' => (bool)$u->suspended,
                'auth' => (string)$u->auth,
                'confirmed' => (int)$u->confirmed,
                'timecreated' => (int)$u->timecreated,
                'timemodified' => (int)$u->timemodified,
            ];
        }

        $pages = ($perpage > 0) ? (int)ceil($total / $perpage) : 0;

        return [
            'data' => $users,
            'pagination' => [
                'total' => (int)$total,
                'page' => (int)$page,
                'perpage' => (int)$perpage,
                'pages' => (int)$pages,
            ],
        ];
    }

    /**
     * Describes the return structure.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'data' => new external_multiple_structure(
                new external_single_structure([
                    'id' => new external_value(PARAM_INT, 'User ID'),
                    'username' => new external_value(PARAM_USERNAME, 'Username'),
                    'firstname' => new external_value(PARAM_NOTAGS, 'First name'),
                    'lastname' => new external_value(PARAM_NOTAGS, 'Last name'),
                    'email' => new external_value(PARAM_EMAIL, 'Email'),
                    'suspended' => new external_value(PARAM_BOOL, 'Suspended flag'),
                    'auth' => new external_value(PARAM_ALPHANUMEXT, 'Auth method'),
                    'confirmed' => new external_value(PARAM_INT, 'Confirmed flag'),
                    'timecreated' => new external_value(PARAM_INT, 'Unix time created'),
                    'timemodified' => new external_value(PARAM_INT, 'Unix time modified'),
                ])
            ),
            'pagination' => new external_single_structure([
                'total' => new external_value(PARAM_INT, 'Total number of users (matching the filter)'),
                'page' => new external_value(PARAM_INT, 'Current page (1-based)'),
                'perpage' => new external_value(PARAM_INT, 'Items per page'),
                'pages' => new external_value(PARAM_INT, 'Total pages'),
            ]),
        ]);
    }
}
