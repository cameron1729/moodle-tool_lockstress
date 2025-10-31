<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

$string['pluginname'] = 'Lock stress test';
$string['error:cantacquirelock'] = 'Unable to obtain the required lock for resource "{$a}".';
$string['privacy:metadata'] = 'The Lock stress test plugin stores debug rows so that duplicate insertions can be inspected during testing.';
$string['privacy:metadata:local_lockstress'] = 'Lock acquisition diagnostics created by the testing tool.';
$string['privacy:metadata:local_lockstress:resource'] = 'Identifier of the lock used when inserting the row.';
$string['privacy:metadata:local_lockstress:recordvalue'] = 'Arbitrary payload stored alongside the diagnostic row.';
$string['privacy:metadata:local_lockstress:insertedby'] = 'The user who executed the lock stress test.';
$string['privacy:metadata:local_lockstress:timecreated'] = 'The time the diagnostic row was created.';
$string['lockstress:description'] = 'Use this tool in two browser sessions to reproduce the classic lock race: hit the button here, then quickly do the same in another session while the first request is still sleeping. The diagnostic table records whether duplicate rows were created.';
$string['lockstress:fieldresource'] = 'Resource key';
$string['lockstress:fielddelay'] = 'Delay after releasing the lock (seconds)';
$string['lockstress:fieldlocktimeout'] = 'Lock acquisition timeout (seconds)';
$string['lockstress:runlabel'] = 'Run stress test';
$string['lockstress:resultsummary'] = 'Resource "{$a->resource}" before: {$a->countbefore}, after: {$a->countafter}, inserted: {$a->inserted}.';
