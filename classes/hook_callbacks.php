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

namespace local_backup_testing;

use core_backup\hook\extend_restore_backup_areas;

/**
 * Hook callbacks for local_backup_testing.
 *
 * @package    local_backup_testing
 * @author     Benjamin Walker (benjaminwalker@catalyst-au.net)
 * @copyright  2025, Catalyst IT
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {

    /**
     * Adds coursebank backups to the restore page.
     *
     * @param extend_restore_backup_areas $hook
     */
    public static function extend_restore_backup_areas(extend_restore_backup_areas $hook) {
        $hook->add_heading(get_string('newfilearea', 'local_backup_testing'), get_string('description', 'local_backup_testing'));
        $hook->add_html(get_string('files', 'local_backup_testing'));
    }
}
