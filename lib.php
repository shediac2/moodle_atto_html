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
 * Templates Lib.
 * @package   atto_templates4u
 * @author    Mark Sharp <m.sharp@chi.ac.uk>
 * @copyright 2017 University of Chichester {@link https://www.chi.ac.uk}
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Set language strings for js
 */
function atto_html_strings_for_js() {
    global $PAGE;
}

/**
 * Return the js params required for this module
 * @param string $elementid Selected element
 * @param stdClass $options - the options for the editor
 * @param stdClass $fpoptions - unused
 * @return array List of templates
 */
function atto_html_params_for_js($elementid, $options, $fpoptions) {
    global $USER, $DB;

    $enablebutton = false;
    if (is_siteadmin($USER->id)) {
        $enablebutton = true;
    } else {
        $userid = $USER->id;
        $createid = $DB->get_field('role', 'id', ['shortname' => 'coursecreator']);
        $createassign = $DB->get_record('role_assignments', ['userid' => $userid, 'roleid' => $createid]);
        if ($createassign) {
            $enablebutton = true;
        }
    }
    $enablebutton = false;
    return ['enablebutton' => $enablebutton];
}

