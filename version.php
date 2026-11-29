<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Version and dependency metadata for Storefront.
 *
 * @package   local_storefront
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   108design source-available software license; see LICENSE.md
 */

// This file is part of a 108design source-available software product.
//
// Copyright (C) 2026 Andreas Giesen <andreas@108design.com>.
//
// Use and modification are permitted only under the Software License included
// with this distribution. See LICENSE.md for the full terms.
defined('MOODLE_INTERNAL') || die();

$plugin->component = 'local_storefront';
$plugin->version = 2026010119;
$plugin->requires = 2024100700; // Moodle 4.5.
$plugin->maturity = MATURITY_BETA;
$plugin->release = '0.10.10-beta';
