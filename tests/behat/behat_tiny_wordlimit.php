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

// NOTE: no MOODLE_INTERNAL test here, this file may be required by behat before including /config.php.

require_once(__DIR__ . '/../../../../../../../lib/behat/behat_base.php');

/**
 * Behat steps in plugin tiny_wordlimit
 *
 * @package    tiny_wordlimit
 * @category   test
 * @copyright  2025 André Menrath <andre.menrath@uni-graz.at>, University of Graz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_tiny_wordlimit extends behat_base {
    /**
     * Disable tiny_autosave.
     *
     * Causes timeouts on small CI servers.
     *
     * @When /^I disable the tiny_autosave plugin$/
     * @param string $plugin Plugin we look for
     * @param string $plugintype The type of the plugin
     */
    #[\core\attribute\example('I disable the tiny_autosave plugin')]
    public function i_disable_the_tiny_autosave_plugin() {
        $class = core_plugin_manager::resolve_plugininfo_class('tiny');
        $class::enable_plugin('autosave', false);
    }
}
