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
 * Evento course creation plugin
 *
 * @package    local_eventocoursecreation
 * @copyright  2026 FH Graubuenden
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_eventocoursecreation;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/local/eventocoursecreation/locallib.php');

/**
 * Tests for the evento calls and the fault handling of the course synchronisation.
 *
 * @package    local_eventocoursecreation
 * @copyright  2026 FH Graubuenden
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_eventocoursecreation_course_creation
 */
final class course_creation_test extends \advanced_testcase {

    /**
     * Builds a soap client double which records every request and answers with one event.
     *
     * @param array $requests receives the requests, keyed by the name of the operation
     * @return object the double
     */
    private function make_recording_client(array &$requests) {
        return new class($requests) {
            /** @var array the recorded requests */
            private $requests;

            /**
             * Keeps a reference to the array that receives the requests.
             *
             * @param array $requests the array
             */
            public function __construct(array &$requests) {
                $this->requests = &$requests;
            }

            /**
             * Records the request and answers like listEventoAnlass with a single event.
             *
             * @param string $operation the name of the operation
             * @param array $arguments the arguments, the request first
             * @return \stdClass the response
             */
            public function __call($operation, $arguments) {
                $this->requests[$operation] = $arguments[0];
                $event = (object)array('idAnlass' => 4711, 'anlassNummer' => 'mod.oe-MATHE2.FS27_BS', 'anlass_Zusatz15' => 4711);

                return (object)array('return' => $event);
            }
        };
    }

    /**
     * Calls the protected main event lookup of the synchronisation.
     *
     * @param \local_eventocoursecreation_course_creation $creation the synchronisation
     * @param int $idanlass the id of the main event
     * @return mixed the result of the lookup
     */
    private function get_main_event(\local_eventocoursecreation_course_creation $creation, $idanlass) {
        $method = new \ReflectionMethod($creation, 'get_main_event');

        return $method->invoke($creation, $idanlass);
    }

    /**
     * The main event lookup sends a limitation filter, evento rejects a request without one.
     *
     * Evento answered the request without the filter with "Cannot invoke
     * EventoLimitationFilter2.getTheFromKey() because filter2 is null".
     */
    public function test_main_event_lookup_sends_a_limitation_filter(): void {
        $this->resetAfterTest();

        $requests = array();
        $service = new \local_evento_evento_service($this->make_recording_client($requests));
        $creation = new \local_eventocoursecreation_course_creation($service);

        $mainevent = $this->get_main_event($creation, 4711);

        $this->assertArrayHasKey('listEventoAnlass', $requests);
        $request = $requests['listEventoAnlass'];
        $this->assertArrayHasKey('theLimitationFilter2', $request);
        $this->assertSame(1, $request['theLimitationFilter2']['theMaxResultsValue']);
        $this->assertSame(4711, $request['theEventoAnlassFilter']['idAnlass']);
        $this->assertSame(4711, $mainevent->idAnlass);
    }

    /**
     * Provides the faultcodes and whether they stop the synchronisation.
     *
     * @return array the cases
     */
    public static function soapfault_provider(): array {
        return array(
            'evento server fault' => array('SOAP-ENV:Server', true),
            'other namespace prefix' => array('soapenv:Server', true),
            'no namespace prefix' => array('Server', true),
            'lower case' => array('soap-env:server', true),
            'http error' => array('HTTP', true),
            'client fault' => array('SOAP-ENV:Client', false),
            'unknown fault' => array('Sender', false),
        );
    }

    /**
     * Server and HTTP faults stop the synchronisation whatever the namespace prefix and case.
     *
     * @dataProvider soapfault_provider
     * @param string $faultcode the faultcode of the fault
     * @param bool $expected whether the synchronisation has to stop
     */
    public function test_is_stop_soapfault(string $faultcode, bool $expected): void {
        $this->resetAfterTest();

        $requests = array();
        $service = new \local_evento_evento_service($this->make_recording_client($requests));
        $creation = new \local_eventocoursecreation_course_creation($service);

        $this->assertSame($expected, $creation->is_stop_soapfault(new \SoapFault($faultcode, 'test fault')));
    }
}
