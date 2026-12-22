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
 * Assignments table.
 *
 * @package     taskflowadapter_ksw
 * @copyright   2026 Wunderbyte GmbH <info@wunderbyte.at>
 * @author      David Ala
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace taskflowadapter_ksw\table;

use local_taskflow\table\assignments_table as base_assignments_table;

/**
 * Assignments table with the fixed filter row of local_taskflow.
 *
 * @package     taskflowadapter_ksw
 * @copyright   2026 Wunderbyte GmbH <info@wunderbyte.at>
 * @author      David Ala
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class assignments_table extends base_assignments_table {
    /**
     * Constructor.
     *
     * @param string $uniqueid
     */
    public function __construct($uniqueid) {
        parent::__construct($uniqueid);
        // Filters always visible, in one row with the search (no toggle button).
        // Own copy of the local_taskflow template with Bootstrap 4 and 5 classes. The table is lazy loaded,
        // so wunderbyte_table renders the container (assignments_list_container) in the browser.
        $this->tabletemplate = 'taskflowadapter_ksw/assignments_list';
    }
}
