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

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/course/moodleform_mod.php');
require_once($CFG->dirroot . '/mod/url/locallib.php');

use mod_smarturl\completion\rule_registry;
use mod_smarturl\local\metadata\metadata_repository;
use mod_smarturl\local\metadata\metadata_type_manager;
use mod_smarturl\local\metadata\param_def_manager;
use mod_smarturl\local\activity_content;
use mod_smarturl\local\field_access;
use mod_smarturl\local\presentation;
use mod_smarturl\local\url\resource_target;
use mod_smarturl\local\url\url_resolver;
use mod_smarturl\output\form_builder_widget;

/**
 * Activity settings form for mod_smarturl with conditional fields and Didactika row builders.
 *
 * Another plugin may freeze elements of this form through the core callback `coursemodule_standard_elements`, or
 * prohibit the capabilities of the plugin on the module. The parameter builder shows read-only when `externalurl` is
 * frozen or `mod/smarturl:editurl` is missing, and the metadata builder when `mod/smarturl:editmetadata` is missing.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class mod_smarturl_mod_form extends moodleform_mod {
    /** @var \HTML_QuickForm_html|null The element that holds the parameter builder. */
    private ?\HTML_QuickForm_html $paramsholder = null;

    /** @var \HTML_QuickForm_html|null The element that holds the metadata builder. */
    private ?\HTML_QuickForm_html $metaholder = null;

    /** @var array The parameter builder, before it knows whether it is read-only. */
    private array $paramsbuilder = [];

    /** @var array The metadata builder, before it knows whether it is read-only. */
    private array $metabuilder = [];

    /**
     * Defines all standard and Smart URL fields.
     */
    public function definition(): void {
        global $PAGE;

        $output = $PAGE->get_renderer('mod_smarturl');

        $mform = $this->_form;

        // General.
        $mform->addElement('header', 'general', get_string('general', 'form'));
        $mform->addElement('text', 'name', get_string('smarturlname', 'smarturl'), ['size' => '64']);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required', null, 'client');
        $mform->addRule('name', get_string('maximumchars', '', 255), 'maxlength', 255, 'client');

        $mform->addElement('text', 'externalurl', get_string('externalurl', 'smarturl'), ['size' => '80']);
        $mform->setType('externalurl', PARAM_RAW_TRIMMED);
        $mform->addHelpButton('externalurl', 'externalurl', 'smarturl');
        $mform->addRule('externalurl', null, 'required', null, 'client');

        if (presentation::for_instance((object)$this->current)['gateway']) {
            $mform->addElement('html', html_writer::div(get_string('deliveryretired_edit', 'smarturl'), 'alert alert-info'));
            $mform->addElement('hidden', 'smu_deferred');
            $mform->setType('smu_deferred', PARAM_BOOL);
            $mform->setConstant('smu_deferred', 1);
        }
        $this->standard_intro_elements();
        $mform->addElement('html', $output->select_menus());

        // Presentation controls use the Moodle form contract on both maintenance lines.
        $mform->addElement('header', 'appearancehdr', get_string('appearance', 'smarturl'));
        $preview = new \mod_smarturl\output\preview_widget((int)$this->get_course()->id, (int)($this->_cm->id ?? 0));
        $mform->addElement('html', html_writer::div($output->render($preview), 'mod-smarturl mb-3'));
        $defaults = presentation::for_instance((object)$this->current);
        if (empty($this->current->id)) {
            $defaults = presentation::legacy('AUTO');
            $defaults['course'] = get_config('mod_smarturl', 'defaultcoursestyle') ?: $defaults['course'];
            foreach (['launch', 'viewer', 'poster'] as $key) {
                $defaults[$key] = get_config('mod_smarturl', 'default' . $key) ?: $defaults[$key];
            }
        }
        $present = static function (string $key) use ($mform, $defaults): void {
            $choices = presentation::OPTIONS[$key];
            $options = [];
            foreach ($choices as $choice) {
                $options[$choice] = get_string($key . '_' . strtolower($choice), 'smarturl');
            }
            $mform->addElement('select', 'smu_' . $key, get_string('presentation_' . $key, 'smarturl'), $options);
            $mform->addHelpButton('smu_' . $key, 'presentation_' . $key, 'smarturl');
            $mform->setDefault('smu_' . $key, $defaults[$key]);
        };
        $mform->addElement('html', html_writer::tag('h3', get_string('courseappearance', 'smarturl'), ['class' => 'h5 mt-3']));
        $present('course');
        $widths = [];
        foreach (presentation::CARD_WIDTHS as $width) {
            $widths[$width] = get_string('percents', 'moodle', $width);
        }
        $mform->addElement('select', 'smu_cardwidth', get_string('presentation_cardwidth', 'smarturl'), $widths);
        $mform->addHelpButton('smu_cardwidth', 'presentation_cardwidth', 'smarturl');
        $mform->setDefault('smu_cardwidth', $defaults['cardwidth']);
        $ratios = [];
        foreach (presentation::COVER_RATIOS as $ratio) {
            $ratios[$ratio] = $ratio === 'ORIGINAL' ? get_string('coverratio_original', 'smarturl') : $ratio;
        }
        $mform->addElement('select', 'smu_coverratio', get_string('presentation_coverratio', 'smarturl'), $ratios);
        $mform->addHelpButton('smu_coverratio', 'presentation_coverratio', 'smarturl');
        $mform->setDefault('smu_coverratio', $defaults['coverratio']);
        foreach (['smu_cardwidth', 'smu_coverratio'] as $size) {
            $mform->hideIf($size, 'smu_course', 'eq', 'LINK');
        }
        $present('launch');
        foreach (['width' => 1200, 'height' => 800] as $dimension => $value) {
            $field = 'popup_' . $dimension;
            $mform->addElement('text', $field, get_string('popup' . $dimension, 'smarturl'), ['size' => 6]);
            $mform->addHelpButton($field, 'windowdimensions', 'smarturl');
            $mform->setType($field, PARAM_INT);
            $mform->setDefault($field, (int)get_config('mod_smarturl', 'defaultpopup' . $dimension) ?: $value);
            $mform->hideIf($field, 'smu_launch', 'in', array_values(array_diff(
                presentation::OPTIONS['launch'],
                ['VIEWERWINDOW', 'EXTERNALWINDOW']
            )));
        }
        foreach (presentation::FLAGS as $key) {
            if (in_array($key, ['protected', 'gateway', 'deferred', 'description'], true)) {
                if ($mform->elementExists('smu_' . $key)) {
                    $mform->setDefault('smu_' . $key, (int)$defaults[$key]);
                }
                continue;
            }
            $mform->addElement('advcheckbox', 'smu_' . $key, get_string('presentation_' . $key, 'smarturl'));
            $mform->addHelpButton('smu_' . $key, 'presentation_' . $key, 'smarturl');
            $mform->setDefault('smu_' . $key, (int)$defaults[$key]);
        }
        foreach (['title', 'icon'] as $key) {
            $mform->hideIf('smu_' . $key, 'smu_course', 'neq', 'CARD');
        }
        $mform->hideIf('smu_play', 'smu_course', 'eq', 'LINK');
        $fields = [];
        foreach (metadata_type_manager::list_all(true) as $definition) {
            $fields[$definition->shortname] = format_string($definition->name, true);
        }
        foreach (['coursefields', 'viewerfields'] as $key) {
            if ($key === 'viewerfields') {
                $mform->addElement('html', html_writer::tag(
                    'h3',
                    get_string('viewerappearance', 'smarturl'),
                    ['class' => 'h5 mt-4'],
                ));
                $present('viewer');
            }
            $selected = $defaults[$key];
            $fieldoptions = $fields + array_combine($selected ?? [], $selected ?? []);
            $mform->addElement('select', 'smu_' . $key . 'mode', get_string($key . 'mode', 'smarturl'), [
                'DEFAULT' => get_string('fieldmode_default', 'smarturl'),
                'NONE' => get_string('fieldmode_none', 'smarturl'),
                'SELECT' => get_string('fieldmode_select', 'smarturl'),
            ]);
            $mform->addHelpButton('smu_' . $key . 'mode', 'fieldsmode', 'smarturl');
            $mform->setDefault('smu_' . $key . 'mode', $selected === null ? 'DEFAULT' : ($selected ? 'SELECT' : 'NONE'));
            $mform->addElement('autocomplete', 'smu_' . $key, get_string('fieldselection', 'smarturl'), $fieldoptions, [
                'multiple' => true,
            ]);
            $mform->setType('smu_' . $key, PARAM_ALPHANUMEXT);
            $mform->setDefault('smu_' . $key, $selected ?? []);
            $mform->hideIf('smu_' . $key, 'smu_' . $key . 'mode', 'neq', 'SELECT');
        }
        $mform->addElement('select', 'aspect_ratio', get_string('aspectratio', 'smarturl'), array_combine(
            ['16:9', '4:3', '1:1', '21:9'],
            ['16:9', '4:3', '1:1', '21:9']
        ));
        $mform->addHelpButton('aspect_ratio', 'aspectratio', 'smarturl');
        $mform->setDefault('aspect_ratio', '16:9');
        $mform->hideIf('aspect_ratio', 'smu_viewer', 'eq', 'LINK');

        $mform->addElement('text', 'duration_seconds', get_string('durationseconds', 'smarturl'), ['size' => 8]);
        $mform->addHelpButton('duration_seconds', 'durationseconds', 'smarturl');
        $mform->setType('duration_seconds', PARAM_INT);
        $mform->hideIf('duration_seconds', 'smu_viewer', 'eq', 'LINK');
        $mform->addElement('html', html_writer::tag('h3', get_string('presentation_poster', 'smarturl'), [
            'class' => 'h5 mt-4', 'data-region' => 'cover-heading',
        ]));
        $present('poster');
        $mform->addElement('text', 'thumbnail_url', get_string('thumbnailurl', 'smarturl'), ['size' => 80]);
        $mform->addHelpButton('thumbnail_url', 'thumbnailurl', 'smarturl');
        $mform->setType('thumbnail_url', PARAM_URL);
        $mform->hideIf('thumbnail_url', 'smu_poster', 'neq', 'URL');
        $mform->addElement('filemanager', 'poster_filemanager', get_string('posterimage', 'smarturl'), null, [
            'subdirs' => 0,
            'maxfiles' => 1,
            'accepted_types' => ['image'],
        ]);
        $mform->hideIf('poster_filemanager', 'smu_poster', 'neq', 'UPLOAD');

        // Dynamic URL Parameters (single-line Didactika builder, starts with 1 row).
        $mform->addElement('header', 'dynamicparamshdr', get_string('dynamicparams', 'smarturl'));
        $mform->addElement('static', 'dynamicparamsinfo', '', get_string('dynamicparams_help', 'smarturl'));

        $paramdefs = array_values(array_map(static fn($d) => [
            'shortname' => (string)$d->shortname,
            'name' => (string)$d->name,
            'source_type' => (string)$d->source_type,
            'default_query_param' => (string)($d->default_query_param ?? ''),
        ], param_def_manager::list_all(true)));

        $existingparams = !empty($this->current->parameters_json)
            ? url_resolver::decode_bindings((string)$this->current->parameters_json)
            : [];

        $mform->addElement('hidden', 'parameters_json', '');
        $mform->setType('parameters_json', PARAM_RAW);

        $ctx = $this->form_context();
        $this->paramsbuilder = [
            'params',
            $existingparams,
            $paramdefs,
            [
                'paramqueryname' => get_string('param_queryname', 'smarturl'),
                'paramchoose' => get_string('param_choose', 'smarturl'),
                'paramstatic' => get_string('param_staticvalue', 'smarturl'),
                'addrow' => get_string('param_addmore', 'smarturl'),
                'removerow' => get_string('param_remove', 'smarturl'),
                'previewlabel' => get_string('param_preview', 'smarturl'),
            ],
        ];
        $this->paramsholder = $mform->addElement('html', '');

        // Structured Metadata (single-line Didactika builder, starts with 1 row).
        $mform->addElement('header', 'metadatahdr', get_string('metadatasection', 'smarturl'));
        $mform->addElement('static', 'metadatainfo', '', get_string('metadatasection_help', 'smarturl'));

        $metatypes = array_values(array_map(static fn($mt) => [
            'shortname' => (string)$mt->shortname,
            'name' => (string)$mt->name,
            'group' => (string)$mt->group_name,
            'datatype' => (string)$mt->datatype,
        ], metadata_type_manager::list_all(true)));

        $existingmeta = !empty($this->current->id) ? metadata_repository::for_instance((int)$this->current->id, true) : [];

        $mform->addElement('hidden', 'metadata_json', '');
        $mform->setType('metadata_json', PARAM_RAW);

        $this->metabuilder = [
            'metadata',
            $existingmeta,
            $metatypes,
            [
                'choose' => get_string('choose', 'moodle'),
                'customkey' => get_string('meta_customkey', 'smarturl'),
                'metavalue' => get_string('meta_value', 'smarturl'),
                'yes' => get_string('yes'),
                'no' => get_string('no'),
                'addrow' => get_string('meta_addmore', 'smarturl'),
                'removerow' => get_string('param_remove', 'smarturl'),
            ],
        ];
        $this->metaholder = $mform->addElement('html', '');

        $mform->addElement('header', 'translationshdr', get_string('translate', 'smarturl'));
        $mform->setExpanded('translationshdr', false);
        $languages = get_string_manager()->get_list_of_translations();
        $mform->addElement(
            'select',
            'smu_language',
            get_string('translationlanguage', 'smarturl'),
            ['' => get_string('choosedots')] + $languages
        );
        $mform->addElement('static', 'translationhint', '', get_string('translationhint', 'smarturl'));
        $translations = activity_content::translations((object)$this->current);
        foreach ($languages as $lang => $label) {
            $title = 'smu_i18n_' . $lang . '_title';
            $description = 'smu_i18n_' . $lang . '_description';
            $mform->addElement('text', $title, get_string('translationtitle', 'smarturl'));
            $mform->setType($title, PARAM_TEXT);
            $mform->setDefault($title, $translations[$lang]['title'] ?? '');
            $mform->hideIf($title, 'smu_language', 'neq', $lang);
            $mform->addElement(
                'editor',
                $description,
                get_string('translationdescription', 'smarturl'),
                null,
                ['subdirs' => true, 'maxfiles' => 8, 'context' => $ctx]
            );
            $mform->setType($description, PARAM_RAW);
            $draft = file_get_submitted_draft_itemid($description);
            $text = file_prepare_draft_area(
                $draft,
                !empty($this->_cm->id) ? $ctx->id : null,
                'mod_smarturl',
                'translation',
                activity_content::file_itemid($lang),
                ['subdirs' => true],
                $translations[$lang]['description'] ?? ''
            );
            $mform->setDefault($description, ['text' => $text, 'itemid' => $draft,
                'format' => $translations[$lang]['format'] ?? FORMAT_HTML]);
            $mform->hideIf($description, 'smu_language', 'neq', $lang);
        }

        $this->standard_coursemodule_elements();
        $this->add_action_buttons();
    }

    /**
     * Adds extensible custom completion rules from subplugins and hooks.
     *
     * @return array Element names added to the completion section.
     */
    public function add_completion_rules(): array {
        $mform = $this->_form;
        $suffix = $this->get_suffix();
        $context = $this->form_context();
        $locked = !field_access::can_edit('completion', $context, $this->userid());

        $elements = [];
        foreach (rule_registry::providers() as $provider) {
            $added = $provider->extend_form($mform, $suffix, $context, $locked);
            $elements = array_merge($elements, $added);
        }
        return $elements;
    }

    /**
     * Checks whether any custom completion rule is enabled in form data.
     *
     * @param array $data Form data.
     * @return bool
     */
    public function completion_rule_enabled($data): bool {
        $suffix = $this->get_suffix();
        $obj = (object)$data;
        foreach (rule_registry::providers() as $provider) {
            if ($provider->extract_config($obj, $suffix) !== null) {
                return true;
            }
        }
        return false;
    }

    /**
     * Preprocesses draft poster area, dynamic parameters JSON and metadata JSON.
     *
     * @param array $defaultvalues Default form values.
     */
    public function data_preprocessing(&$defaultvalues): void {
        parent::data_preprocessing($defaultvalues);

        if (!empty($defaultvalues['parameters_json'])) {
            $defaultvalues['parameters_json'] = (string)$defaultvalues['parameters_json'];
        }

        if (!empty($defaultvalues['id'])) {
            $draftitemid = file_get_submitted_draft_itemid('poster_filemanager');
            file_prepare_draft_area(
                $draftitemid,
                $this->context->id,
                'mod_smarturl',
                'poster',
                0,
                ['subdirs' => 0, 'maxfiles' => 1],
            );
            $defaultvalues['poster_filemanager'] = $draftitemid;

            $entries = metadata_repository::for_instance((int)$defaultvalues['id'], true);
            $defaultvalues['metadata_json'] = json_encode(array_map(static fn($e) => [
                'key' => $e['key'],
                'value' => $e['value'],
            ], $entries), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }
    }

    /**
     * Freezes what the capabilities of the person do not let them change, and draws the builders, read-only when
     * their elements are frozen, whoever froze them.
     */
    public function definition_after_data(): void {
        global $PAGE;

        parent::definition_after_data();

        $mform = $this->_form;
        $ctx = $this->form_context();
        $uid = $this->userid();

        if (!field_access::can_edit('general', $ctx, $uid)) {
            foreach (['name', 'introeditor', 'showdescription', 'thumbnail_url', 'poster_filemanager'] as $el) {
                if ($mform->elementExists($el)) {
                    $mform->hardFreeze($el);
                }
            }
        }

        if (!field_access::can_edit('externalurl', $ctx, $uid)) {
            foreach (['externalurl', 'parameters_json'] as $el) {
                if ($mform->elementExists($el)) {
                    $mform->hardFreeze($el);
                }
            }
        }

        if (!field_access::can_edit('display', $ctx, $uid)) {
            $fields = ['display_mode', 'popup_width', 'popup_height', 'aspect_ratio', 'duration_seconds',
                'smu_coursefields', 'smu_coursefieldsmode', 'smu_viewerfields', 'smu_viewerfieldsmode',
                'smu_cardwidth', 'smu_coverratio'];
            foreach (array_merge(array_keys(presentation::OPTIONS), presentation::FLAGS) as $key) {
                $fields[] = 'smu_' . $key;
            }
            foreach ($fields as $el) {
                if ($mform->elementExists($el)) {
                    $mform->hardFreeze($el);
                }
            }
        }

        if (!field_access::can_edit('metadata', $ctx, $uid)) {
            if ($mform->elementExists('metadata_json')) {
                $mform->hardFreeze('metadata_json');
            }
        }

        if (!field_access::can_edit('completion', $ctx, $uid)) {
            foreach (['completion', 'completionview', 'completionexpected', 'completionusegrade'] as $el) {
                $name = $el . $this->get_suffix();
                if ($mform->elementExists($name)) {
                    $mform->hardFreeze($name);
                } else if ($mform->elementExists($el)) {
                    $mform->hardFreeze($el);
                }
            }
        }

        if (!field_access::can_edit('availability', $ctx, $uid)) {
            if ($mform->elementExists('availabilityconditionsjson')) {
                $mform->hardFreeze('availabilityconditionsjson');
            }
        }

        $output = $PAGE->get_renderer('mod_smarturl');
        $urlfrozen = $mform->elementExists('externalurl') && $mform->isElementFrozen('externalurl');
        $this->draw_builder($output, $this->paramsholder, $this->paramsbuilder, $urlfrozen);
        $this->draw_builder($output, $this->metaholder, $this->metabuilder, !field_access::can_edit('metadata', $ctx, $uid));
    }

    /**
     * Draws a row builder in its place.
     *
     * @param \renderer_base $output The renderer of the plugin.
     * @param \HTML_QuickForm_html|null $holder The element that holds it.
     * @param array $builder Its kind, rows, definitions and strings.
     * @param bool $locked Whether it shows read-only.
     */
    private function draw_builder(\renderer_base $output, ?\HTML_QuickForm_html $holder, array $builder, bool $locked): void {
        if ($holder === null || $builder === []) {
            return;
        }

        [$kind, $rows, $definitions, $strings] = $builder;
        $widget = new form_builder_widget($kind, $rows, $definitions, $locked, $strings);
        $holder->setText(html_writer::div($output->render($widget), 'mod-smarturl my-2'));
    }

    /**
     * Validates URL allowing {{token}} placeholders and standard schemes.
     *
     * @param array $data Submitted data.
     * @param array $files Uploaded files.
     * @return array Validation errors.
     */
    public function validation($data, $files): array {
        $errors = parent::validation($data, $files);
        if (!empty($data['externalurl'])) {
            try {
                resource_target::normalise($data['externalurl'], true);
            } catch (\invalid_parameter_exception) {
                $errors['externalurl'] = get_string('invalidurl', 'smarturl');
            }
        }
        return $errors;
    }

    /**
     * Resolves module context when editing or course context when creating.
     *
     * @return \context
     */
    private function form_context(): \context {
        if (!empty($this->context)) {
            return $this->context;
        }
        if (!empty($this->_cm->id)) {
            return \context_module::instance((int)$this->_cm->id);
        }
        return \context_course::instance((int)($this->current->course ?? $this->_course->id));
    }

    /**
     * Helper returning current actor user ID.
     *
     * @return int
     */
    private function userid(): int {
        global $USER;
        return (int)$USER->id;
    }
}
