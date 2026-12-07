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
 * Strings for component 'local_eventocoursecreation', language 'en'
 *
 * @package    local_eventocoursecreation
 * @copyright  2018, HTW chur {@link http://www.htwchur.ch}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

$string['autumnendmonth'] = 'End month';
$string['autumnendmonth_help'] = 'Month, to which the course creation will be executed for the autumn term.';
$string['autumnendday'] = 'End day';
$string['autumnendday_help'] = 'Day, to which the course creation will be executed for the autumn term.';
$string['autumnstartday'] = 'Start day';
$string['autumnstartday_help'] = 'Day, from which the course creation will be executed for the autumn term. (only values between 1 to 31 are allowed)';
$string['autumnstartmonth'] = 'Start month';
$string['autumnstartmonth_help'] = 'Month, in which the course creation will be executed for the autumn term. (only values between 1 to 12 are allowed)';
$string['coursetorestorefromdoesnotexist'] = 'The course to restore from does not exist';
$string['dayinvalid'] = 'Day is not a valid day of a month (only values between 1 to 31 are allowed)';
$string['defaultcourssettings'] = 'Default course settings';
$string['defaultcourssettings_help'] = 'Default values for the course setting of new courses';
$string['disabled'] = 'Disabled';
$string['editcreationsettings'] = 'Edit Evento course creation settings ';
$string['enabled'] = 'Enabled';
$string['enablecatcoursecreation'] = 'Enable course creation';
$string['enablecatcoursecreation_help'] = 'Enable course creation for this category';
$string['enablecoursetemplate'] = 'Use course template';
$string['enablecoursetemplate_help'] = 'If enabled, the new courses will be created based on the choosen template course.';
$string['enableplugin'] = 'Enable Plugin';
$string['enableplugin_help'] = 'Enable or disable the plugin';
$string['eventosynccoursecreation'] = 'Evento course creation synchronisation';
$string['execonlyonstarttimeautumnterm'] = 'Execute the course creation only on the start date';
$string['execonlyonstarttimeautumnterm_help'] = 'If set, the course creation will be executed only on the start date. Otherwise, the course creation will be run until shortly after the start of the term, if there are new courses.';
$string['execonlyonstarttimespringterm'] = 'Execute the course creation only on the start date';
$string['execonlyonstarttimespringterm_help'] = 'If set, the course creation will be executed only on the start date. Otherwise, the course creation will be run until shortly after the start of the term, if there are new courses.';
$string['idnumber'] = 'Course of studies (category ID)';
$string['idnumber_help'] = 'Course of studies, which is stored in the cateogry ID. It has to be the prefix of the evento event number such like mod.dbm or mod.bsp or mod.tou, otherwise it will not work. Only courses with this prefix will be taken in account. Options with | and § will still work.';
$string['information'] = 'Information';
$string['longcoursenaming'] = 'Long name for moodle courses';
$string['longcoursenaming_help'] = 'Defines the long name for courses. Available tokens are: (Evento module name: @EVENTONAME@; Evento module abrevation: @EVENTOABK@; Term period: @PERIODE@; Course of studies: @STG@; Implementing number: @NUM@)';
$string['monthinvalid'] = 'Month is invalid (only values between 1 to 12 are allowed)';
$string['no'] = 'No';
$string['numberofsections'] = 'Number of sections';
$string['numberofsections_help'] = 'Number of section in empty new courses';
$string['plugindisabled'] = 'The plugin for Evento Course Creation is disabled!';
$string['pluginname'] = 'Evento Course Creation';
$string['pluginname_desc'] = 'Creates courses based on the evento modules.';
$string['privacy:metadata'] = 'The plugin Evento Course Creation does not store any personal data.';
$string['shortcoursenaming'] = 'Short name for moodle courses';
$string['shortcoursenaming_help'] = 'Defines the short name for courses. Available tokens are: (Evento module name: @EVENTONAME@; Evento module abrevation: @EVENTOABK@; Term period: @PERIODE@; Course of studies: @STG@; Implementing number: @NUM@)';
$string['springendmonth'] = 'End month';
$string['springendmonth_help'] = 'Month, to which the course creation will be executed for the spring term.';
$string['springendday'] = 'End day';
$string['springendday_help'] = 'Day, to which the course creation will be executed for the spring term.';
$string['springstartday'] = 'Start day';
$string['springstartday_help'] = 'Day, from which the course creation will be executed for the spring term. (only values between 1 to 31 are allowed)';
$string['springstartmonth'] = 'Start month';
$string['springstartmonth_help'] = 'Month, in which the course creation will be executed for the spring term. (only values between 1 to 12 are allowed)';
$string['startautumnterm'] = 'Autumn term';
$string['startautumnterm_help'] = 'Default values for the start time of the autumn term';
$string['startspringterm'] = 'Spring term';
$string['startspringterm_help'] = 'Default values for the start time of the spring term';
$string['templatecourse'] = 'Template course';
$string['templatecourse_help'] = 'Template course, for new courses to be created. If no template is selected the new courses are empty.';
$string['yes'] = 'Yes';
$string['january'] = 'January';
$string['february'] = 'February';
$string['march'] = 'March';
$string['april'] = 'April';
$string['may'] = 'May';
$string['june'] = 'June';
$string['july'] = 'July';
$string['august'] = 'August';
$string['september'] = 'September';
$string['october'] = 'October';
$string['november'] = 'November';
$string['december'] = 'December';
$string['customcoursesettings'] = 'Custom course settings';
$string['setcustomcoursestart'] = 'Set a custom course start date.';
$string['setcustomcoursestart_help'] = 'If set, the course will be created with this date as it\'s starting date. Otherwise, the course start date will be identical to the semester start.';
$string['coursestart'] = 'Start time';
$string['coursestart_help'] = 'Start time that will be set at course cration.';
$string['starttimecourseinvalid'] = 'Course start time is not a valid unix time stamp.';

// Module description (Modulbeschreibung).
$string['moduldescriptionsettings'] = 'Module description';
$string['moduldescriptionsettings_help'] = 'Imports the short module description from Evento into the course as a page resource and keeps it up to date.';
$string['enablemoduldescription'] = 'Import module descriptions';
$string['enablemoduldescription_help'] = 'If enabled, the short module description is fetched from Evento and written into the course as a page resource. The page is created after a course template has been restored, so a template does not produce a duplicate.';
$string['moduldescriptionscope'] = 'Courses to synchronise';
$string['moduldescriptionscope_help'] = 'Which courses the synchronisation task takes into account. Courses that have already ended are never touched.';
$string['moduldescriptionscopecurrent'] = 'Running and future courses (end date in the future or not set)';
$string['moduldescriptionscopefuture'] = 'Future courses only (start date in the future)';
$string['moduldescriptionpagename'] = 'Page name';
$string['moduldescriptionpagename_help'] = 'Name of the page resource holding the module description.';
$string['moduldescriptionheading'] = 'Heading above the description';
$string['moduldescriptionheading_help'] = 'Text put in front of the module description as a heading, inside the page. Leave empty for no heading. Changing this rewrites the page of every course on the next run.';
$string['moduldescriptionshowintro'] = 'Show the description line';
$string['moduldescriptionshowintro_help'] = 'If enabled, a line naming the Evento version and the date the description is valid from is shown above the description, for example "Evento-Modulbeschreibung, Version 1.0, gültig ab 14.09.2026". Changing this rewrites the page of every course on the next run, switching it off removes the line from all existing pages.';
$string['moduldescriptionshowects'] = 'Show the credits';
$string['moduldescriptionshowects_help'] = 'If enabled, a sentence naming the credits of the module is written into the module properties of the description. It needs a second webservice call per course, which is only made while this is enabled.';
$string['moduldescriptionectstext'] = 'Credits sentence';
$string['moduldescriptionectstext_help'] = 'Sentence written into the module properties of the description, naming the credits of the module. [ECTS] is replaced by the Evento value anlass_ECTS. Leave empty for no sentence, which also saves the extra webservice call it needs.';
$string['moduldescriptionectstag'] = 'Element of the credits sentence';
$string['moduldescriptionectstag_help'] = 'HTML element the sentence is wrapped in, which decides how large it is shown. Allowed are dt, dd, p, div, h1 to h6, strong, em and span. dt puts it into the list of the module properties, every other element in front of that list.';
$string['moduldescriptionectswrap'] = 'Element around the credits sentence';
$string['moduldescriptionectswrap_help'] = 'HTML element put around the sentence. Allowed are dl, div, ul, ol, p and blockquote. Leave empty for none. Evento writes every module property as a definition list of its own, so the default dl spaces the sentence exactly like one property against the next. A list element such as dt needs a dl around it.';
$string['moduldescriptioncmidnumber'] = 'Page ID number';
$string['moduldescriptioncmidnumber_help'] = 'ID number written to the course module. It marks the page as managed by this plugin and survives a course backup and restore, which is how a page carried over from a course template is recognised. Do not change it once courses have been created.';
$string['moduldescriptionallowedstatus'] = 'Accepted Evento status ids';
$string['moduldescriptionallowedstatus_help'] = 'Comma separated list of Evento status ids (idStatus) a module description must have to be imported. 61003 is "mb.Genehmigt" (approved). Leave empty to accept every status.';
$string['moduldescriptionfuturevalid'] = 'Import descriptions valid in the future';
$string['moduldescriptionfuturevalid_help'] = 'If enabled, a description whose Evento field mbGueltigAb lies in the future is imported as well. That field follows the start of the term, so courses created in advance would otherwise stay without a description.';
$string['moduldescriptiondisplay'] = 'Display';
$string['moduldescriptiondisplay_help'] = 'How the page is shown to the participants.';
$string['moduldescriptiondisplayauto'] = 'Automatic';
$string['moduldescriptiondisplayembed'] = 'Embed';
$string['moduldescriptiondisplayopen'] = 'Open';
$string['moduldescriptionintro'] = 'Evento module description, version {$a->version}, valid from {$a->validfrom}';
$string['moduldescriptionintroversion'] = 'Evento module description, version {$a->version}';
$string['moduldescriptionintrovalidfrom'] = 'Evento module description, valid from {$a->validfrom}';
$string['moduldescriptiondateformat'] = '%d/%m/%Y';
$string['moduldescriptionprintlastmodified'] = 'Display last modified date';
$string['moduldescriptionprintlastmodified_help'] = 'If enabled, the page shows when the module description was last changed.';
$string['moduldescriptionondelete'] = 'Page deleted manually';
$string['moduldescriptionondelete_help'] = 'What the synchronisation does when the page has been deleted from the course.';
$string['moduldescriptionondeleterecreate'] = 'Create the page again';
$string['moduldescriptionondeleteignore'] = 'Do nothing, but keep checking';
$string['moduldescriptionondeletedisable'] = 'Stop synchronising this course';
$string['moduldescriptiononrename'] = 'Page renamed manually';
$string['moduldescriptiononrename_help'] = 'What the synchronisation does when the page has been renamed.';
$string['moduldescriptiononrenamereset'] = 'Restore the configured name';
$string['moduldescriptiononrenamekeep'] = 'Keep the name';
$string['moduldescriptionbatchsize'] = 'Batch size';
$string['moduldescriptionbatchsize_help'] = 'Maximum number of courses processed by one run of the synchronisation task. The courses checked longest ago are processed first, so every course is reached in turn.';
$string['eventmoduldescriptionsynced'] = 'Evento module description synchronised';
$string['eventosyncmoduldescription'] = 'Evento module description synchronisation';
$string['moduldescriptionserviceunavailable'] = 'The evento webservice is unavailable, the module description will be imported later.';
$string['moduldescriptiondisabled'] = 'The import of the evento module descriptions is disabled in the plugin settings.';
$string['moduldescriptionpagedisabled'] = 'The activity module "Page" is disabled site wide, so the module description cannot be created.';
$string['moduldescriptionretryhours'] = 'Retry delay in hours';
$string['moduldescriptionretryhours_help'] = 'How long a course is skipped after a failed synchronisation before it is tried again.';
