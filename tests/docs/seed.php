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

/**
 * Example data of the documentation captures: three accounts, a role and one course with Smart URL and URL activities,
 * all with invented names. It can run again: the course is made once. The option --remove deletes the example data.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../../../config.php');
require_once($CFG->libdir . '/clilib.php');
require_once($CFG->libdir . '/testing/generator/lib.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->dirroot . '/user/lib.php');

[$options] = cli_get_params(['remove' => false]);

\core\session\manager::set_user(get_admin());

$shortname = 'SU-FILM';
$system = context_system::instance();
$people = [
    'suadmin' => ['Elena', 'Rocamora'],
    'suteacher' => ['Tomás', 'Aguirre'],
    'sustudent' => ['Lía', 'Montero'],
];

if ($options['remove']) {
    if ($course = $DB->get_record('course', ['shortname' => $shortname])) {
        delete_course($course, false);
        $bin = new \tool_recyclebin\category_bin($course->category);
        foreach ($bin->get_items() as $item) {
            if ($item->shortname === $shortname) {
                $bin->delete_item($item);
            }
        }
    }
    foreach (array_keys($people) as $username) {
        if ($user = $DB->get_record('user', ['username' => $username, 'deleted' => 0])) {
            delete_user($user);
        }
    }
    if ($roleid = $DB->get_field('role', 'id', ['shortname' => 'susiteadmin'])) {
        delete_role($roleid);
    }
    cli_writeln('Example data removed.');
    exit(0);
}

$password = getenv('DOCS_PASSWORD');
if (!$password) {
    cli_error('Set DOCS_PASSWORD with the password of the example accounts.');
}

$generator = new testing_data_generator();
$ids = [];
foreach ($people as $username => [$firstname, $lastname]) {
    $user = $DB->get_record('user', ['username' => $username, 'deleted' => 0]);
    if (!$user) {
        $user = $generator->create_user([
            'username' => $username,
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $username . '@example.com',
            'password' => $password,
        ]);
    }
    update_internal_user_password($user, $password);
    $ids[$username] = (int) $user->id;
}

$siteadmin = (int) $DB->get_field('role', 'id', ['shortname' => 'susiteadmin']);
if (!$siteadmin) {
    $siteadmin = create_role('Documentation site administrator (Smart URL)', 'susiteadmin', '');
    set_role_contextlevels($siteadmin, [CONTEXT_SYSTEM]);
}
assign_capability('moodle/site:config', CAP_ALLOW, $siteadmin, $system->id, true);
role_assign($siteadmin, $ids['suadmin'], $system->id);
role_assign((int) $DB->get_field('role', 'id', ['shortname' => 'manager'], MUST_EXIST), $ids['suadmin'], $system->id);

if ($DB->record_exists('course', ['shortname' => $shortname])) {
    cli_writeln('Example data ready.');
    exit(0);
}

$course = $generator->create_course([
    'shortname' => $shortname,
    'fullname' => 'Film Workshop',
    'numsections' => 2,
    'enablecompletion' => 1,
]);
$generator->enrol_user($ids['suteacher'], $course->id, 'editingteacher');
$generator->enrol_user($ids['sustudent'], $course->id, 'student');
$section = $DB->get_record('course_sections', ['course' => $course->id, 'section' => 1], '*', MUST_EXIST);
course_update_section($course, $section, ['name' => 'Open movies']);

/**
 * A minimal cover picture, drawn here so that the example data needs no image file.
 *
 * @param int[] $sky Colour of the sky as red, green and blue.
 * @return string The PNG content.
 */
function mod_smarturl_docs_cover(array $sky): string {
    $image = imagecreatetruecolor(1200, 600);
    imagefilledrectangle($image, 0, 0, 1200, 600, imagecolorallocate($image, ...$sky));
    imagefilledellipse($image, 930, 160, 170, 170, imagecolorallocate($image, 250, 204, 21));
    imagefilledpolygon($image, [0, 600, 340, 230, 700, 600], imagecolorallocate($image, 15, 118, 110));
    imagefilledpolygon($image, [360, 600, 790, 300, 1200, 600], imagecolorallocate($image, 19, 78, 74));
    ob_start();
    imagepng($image);
    return (string) ob_get_clean();
}

$common = [
    'courseid' => (int) $course->id,
    'section' => 1,
    'completion' => 2,
    'completionview' => 1,
];
$created = \mod_smarturl\external\create_instances::execute([
    $common + [
        'name' => 'Storyboard guide',
        'externalurl' => 'https://library.example.org/guides/storyboard.pdf',
        'idnumber' => 'su-storyboard',
        'intro' => '<p>How to plan a short film shot by shot.</p>',
        'showdescription' => 1,
        'metadata' => [
            ['key' => 'resource_type', 'value' => 'Reading'],
            ['key' => 'language', 'value' => 'en'],
            ['key' => 'requirement', 'value' => 'Mandatory'],
            ['key' => 'area', 'value' => 'Animation'],
            ['key' => 'authors', 'value' => 'Elena Rocamora'],
        ],
    ],
    $common + [
        'name' => 'Big Buck Bunny',
        'externalurl' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ',
        'idnumber' => 'su-bunny',
        'intro' => '<p>A short film made with free tools by the Blender Foundation.</p>',
        'presentationjson' => json_encode(['course' => 'CARD', 'cardwidth' => 50]),
        'translationsjson' => json_encode(['es' => [
            'title' => 'Big Buck Bunny (corto)',
            'description' => '<p>Un cortometraje de la Blender Foundation hecho con herramientas libres.</p>',
            'format' => FORMAT_HTML,
        ]]),
        'metadata' => [
            ['key' => 'resource_type', 'value' => 'Video'],
            ['key' => 'language', 'value' => 'en'],
            ['key' => 'requirement', 'value' => 'Recommended'],
            ['key' => 'duration', 'value' => '9:56'],
            ['key' => 'authors', 'value' => 'Blender Foundation'],
            ['key' => 'license', 'value' => 'CC BY 3.0'],
        ],
    ],
    $common + [
        'name' => 'Background art',
        'externalurl' => 'https://library.example.org/gallery/backgrounds',
        'idnumber' => 'su-backgrounds',
        'presentationjson' => json_encode(['course' => 'IMAGE', 'cardwidth' => 33, 'poster' => 'UPLOAD']),
    ],
]);

$context = context_module::instance($created[2]['cmid']);
get_file_storage()->create_file_from_string([
    'contextid' => $context->id,
    'component' => 'mod_smarturl',
    'filearea' => 'poster',
    'itemid' => 0,
    'filepath' => '/',
    'filename' => 'backgrounds.png',
], mod_smarturl_docs_cover([186, 230, 253]));

$links = [
    'Blender manual' => ['https://docs.blender.org/manual/en/latest/', 'The reference of the tool used in the workshop.'],
    'Open movie archive' => ['https://library.example.org/open-movies', 'Short films that can be studied and reused.'],
];
foreach ($links as $name => [$url, $intro]) {
    $generator->create_module('url', [
        'course' => $course->id,
        'section' => 2,
        'name' => $name,
        'externalurl' => $url,
        'intro' => $intro,
    ]);
}

rebuild_course_cache($course->id, true);
cli_writeln('Example data ready.');
