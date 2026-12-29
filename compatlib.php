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
 * Centralizes all version dependant code.
 * @package block_quiz_dyn_key
 * @copyright  2015 Valery Fremaux (valery.fremaux@gmail.com)
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_quiz_dyn_key;

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

/**
 * Compat class.
 */
class compat {

    /**
     * User fields.
     * @param mixed $prefix
     * @return mixed
     */
    public static function user_fields($prefix = 'u') {

        global $CFG;

        if ($CFG->branch < 400) {
            return get_all_user_name_fields(true, $prefix);
        } else {
            $fields = $prefix.'.id';
            $morefields = \core_user\fields::for_name()->with_userpic()->excluding('id')->get_required_fields();
            foreach ($morefields as &$f) {
                $f = $prefix.'.'.$f;
            }
            $fields .= ','.implode(',', $morefields);
            return $fields;
        }
    }
}
