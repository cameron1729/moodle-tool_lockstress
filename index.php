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

require_once(__DIR__ . '/../../config.php');

use core\lock\lock_config;
use core\output\notification;

$resource = optional_param('resource', 'default', PARAM_ALPHANUMEXT);
$delay = optional_param('delay', 0.0, PARAM_FLOAT);
$locktimeout = optional_param('locktimeout', 10, PARAM_INT);
$run = optional_param('run', 0, PARAM_BOOL);

require_login();
$context = context_system::instance();
require_capability('moodle/site:config', $context);

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/lockstress/index.php', [
    'resource' => $resource,
    'delay' => $delay,
    'locktimeout' => $locktimeout,
]));
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('pluginname', 'local_lockstress'));
$PAGE->set_heading(format_string($SITE->fullname));

$results = null;
$error = null;

if ($run) {
    require_sesskey();

    $resource = $resource ?: 'default';
    $delay = max(0.0, $delay);
    $locktimeout = max(0, $locktimeout);

    $transaction = $DB->start_delegated_transaction();
    $factory = lock_config::get_lock_factory('local_lockstress');
    $lock = $factory->get_lock($resource, $locktimeout);

    if (!$lock) {
        $transaction->rollback(new \moodle_exception('error:cantacquirelock', 'local_lockstress', '', $resource));
    }

    $countbefore = $DB->count_records('local_lockstress', ['resource' => $resource]);
    $inserted = false;

    if (!$countbefore) {
        $record = (object) [
            'resource' => $resource,
            'recordvalue' => (string)microtime(true),
            'insertedby' => $USER->id,
            'timecreated' => time(),
        ];
        $DB->insert_record('local_lockstress', $record);
        $inserted = true;
    }

    $lock->release();

    if ($delay > 0) {
        usleep((int)($delay * 1_000_000));
    }

    try {
        $transaction->allow_commit();
        $countafter = $DB->count_records('local_lockstress', ['resource' => $resource]);
        $results = [
            'resource' => $resource,
            'countbefore' => $countbefore,
            'inserted' => $inserted,
            'countafter' => $countafter,
        ];
    } catch (\Throwable $exception) {
        $error = $exception->getMessage();
    }
}

echo $OUTPUT->header();

if ($run) {
    if ($results) {
        $summary = get_string('lockstress:resultsummary', 'local_lockstress', (object) [
            'resource' => $results['resource'],
            'countbefore' => $results['countbefore'],
            'countafter' => $results['countafter'],
            'inserted' => $results['inserted'] ? get_string('yes') : get_string('no'),
        ]);
        echo $OUTPUT->notification($summary, notification::NOTIFY_SUCCESS);
    } else if ($error) {
        echo $OUTPUT->notification($error, notification::NOTIFY_ERROR);
    }
}

echo $OUTPUT->heading(get_string('pluginname', 'local_lockstress'), 2);

echo $OUTPUT->box_start();
echo \html_writer::tag('p', get_string('lockstress:description', 'local_lockstress'));
echo $OUTPUT->box_end();

$formurl = new moodle_url('/local/lockstress/index.php');
$mform = \html_writer::start_tag('form', [
    'method' => 'get',
    'action' => $formurl,
    'class' => 'mform',
]);
$mform .= \html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
$mform .= \html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'run', 'value' => 1]);

$mform .= \html_writer::start_div('fitem');
$mform .= \html_writer::start_div('fitemtitle');
$mform .= \html_writer::label(get_string('lockstress:fieldresource', 'local_lockstress'), 'id_resource');
$mform .= \html_writer::end_div();
$mform .= \html_writer::start_div('felement ftext');
$mform .= \html_writer::empty_tag('input', [
    'type' => 'text',
    'name' => 'resource',
    'id' => 'id_resource',
    'value' => $resource,
    'class' => 'form-control',
]);
$mform .= \html_writer::end_div();
$mform .= \html_writer::end_div();

$mform .= \html_writer::start_div('fitem');
$mform .= \html_writer::start_div('fitemtitle');
$mform .= \html_writer::label(get_string('lockstress:fielddelay', 'local_lockstress'), 'id_delay');
$mform .= \html_writer::end_div();
$mform .= \html_writer::start_div('felement ftext');
$mform .= \html_writer::empty_tag('input', [
    'type' => 'number',
    'step' => '0.1',
    'min' => '0',
    'name' => 'delay',
    'id' => 'id_delay',
    'value' => $delay,
    'class' => 'form-control',
]);
$mform .= \html_writer::end_div();
$mform .= \html_writer::end_div();

$mform .= \html_writer::start_div('fitem');
$mform .= \html_writer::start_div('fitemtitle');
$mform .= \html_writer::label(get_string('lockstress:fieldlocktimeout', 'local_lockstress'), 'id_locktimeout');
$mform .= \html_writer::end_div();
$mform .= \html_writer::start_div('felement ftext');
$mform .= \html_writer::empty_tag('input', [
    'type' => 'number',
    'min' => '0',
    'name' => 'locktimeout',
    'id' => 'id_locktimeout',
    'value' => $locktimeout,
    'class' => 'form-control',
]);
$mform .= \html_writer::end_div();
$mform .= \html_writer::end_div();

$mform .= \html_writer::start_div('fitem');
$mform .= \html_writer::start_div('fitemtitle');
$mform .= '&nbsp;';
$mform .= \html_writer::end_div();
$mform .= \html_writer::start_div('felement');
$mform .= \html_writer::empty_tag('input', [
    'type' => 'submit',
    'value' => get_string('lockstress:runlabel', 'local_lockstress'),
    'class' => 'btn btn-primary',
]);
$mform .= \html_writer::end_div();
$mform .= \html_writer::end_div();

$mform .= \html_writer::end_tag('form');

echo $mform;

echo $OUTPUT->footer();
