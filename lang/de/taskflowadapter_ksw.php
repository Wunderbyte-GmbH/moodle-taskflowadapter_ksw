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
 * This file contains language strings for the taskflow adapter.
 *
 * @package     taskflowadapter_ksw
 * @copyright   2025 Wunderbyte GmbH
 * @author      David Ala
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['apisettings'] = "KSW API Einstellungen";
$string['assignmentsavailablemy'] = '<a href="{$a}">Es gibt offene Standardschulungen zu absolvieren.</a>';
$string['assignmentsavailablesupervisor'] = '<a href="{$a}">Es gibt offene Klärungsfälle in den Standardschulungen zu bearbeiten.</a>';
$string['bookingoptiondescription'] = "Beschreibung der Buchungsoption";
$string['column:expired'] = 'Abgelaufenes Zertifikat';
$string['column:orgunit'] = '{$a}';
$string['column:required'] = 'BLS-pflichtig';
$string['column:valid'] = 'Gültiges Zertifikat';
$string['column:validshare'] = 'Gültiges Zertifikat (Quote)';
$string['content:contenttype'] = 'Inhaltstyp';
$string['content:contextid'] = 'Kontext-ID';
$string['content:id'] = 'ID';
$string['content:name'] = 'Name';
$string['content:timecreated'] = 'Erstellungsdatum';
$string['content:timemodified'] = 'Zuletzt bearbeitet am';
$string['content:visibility'] = 'Sichtbarkeit';
$string['datasource:blsstatus'] = 'BLS-Zertifikate pro Organisationseinheit (KSW)';
$string['datasource:contentbank'] = 'Inhaltsspeicher (KSW)';
$string['entity:blsstatus'] = 'BLS-Zertifikatsstatus';
$string['entity:content'] = 'Inhaltsspeicher-Inhalt';
$string['entity:creator'] = 'Ersteller_in';
$string['entity:orgunit'] = 'Organisationseinheit';
$string['filter:rulename'] = 'Zuweisung';
$string['filter:status'] = 'Zustand';
$string['heading:expired'] = 'Abgelaufene Zertifikate';
$string['heading:organisation'] = 'Organisation';
$string['heading:required'] = 'BLS pflichtige MA gesamt';
$string['heading:valid'] = 'Gültige Zertifikate';
$string['heading:validshare'] = 'Quote gültiger Zertifikate';
$string['hvpresultfailed'] = 'Bestehensgrenze <strong>nicht</strong> erreicht';
$string['hvpresultmodal'] = 'Ergebnis nach H5P-Abgabe anzeigen';
$string['hvpresultmodal_desc'] = 'Nach der Abgabe einer H5P-Aktivität (mod_hvp) mit Bestehensgrenze zeigt ein Dialog an, ob die Bestehensgrenze erreicht wurde.';
$string['hvpresultpassed'] = 'Bestehensgrenze erreicht';
$string['hvpresulttitle'] = 'Ergebnis';
$string['keepchangesonimport'] = 'Manuelle Änderungen bei automatischen Aktualisierungen beibehalten';
$string['ksw'] = "KSW API";
$string['lessfunctions'] = '<div class="alert alert-danger" role="alert">Not all functions were selected during the last save. This may lead to errors.</div>';
$string['manyfunctions'] = '<div class="alert alert-danger" role="alert">Functions were selected multiple times during the last save. This may lead to errors.</div>';
$string['orgunit:none'] = 'Ausgeschieden';
$string['pluginname'] = "KSW";
$string['protectedcohorts'] = 'Geschützte Kohorten';
$string['protectedcohorts_desc'] = 'Mitglieder dieser Kohorten werden bei einer Aktualisierung des Nutzers nie durch die KSW-Synchronisation entfernt. Verwenden Sie dies für Kohorten (Einheiten), die manuell befüllt werden. Es werden Kohorten aus allen Kontexten aufgelistet.';
$string['quickaccess'] = 'Quickaccess';
$string['supervisor'] = 'Vorgesetzte_r Überblick';
