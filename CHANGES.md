# Changes for local_eventocoursecreation

## Version 2.3.2 (2026122200)
*   Ein "Parallelanlass", dessen Hauptanlass in einer anderen Modulgruppe liegt, wird
    wieder seinem Hauptkurs zugeordnet. Die Abfrage des Hauptanlasses schickte keinen
    Limitationsfilter, Evento antwortete darauf mit einem Server-Fault ("filter2 is null").
*   Server- und HTTP-Faults stoppen die Synchronisation wieder. Evento sendet den
    Faultcode als "SOAP-ENV:Server", verglichen wurde aber nur mit "soapenv:Server" und
    "Server". Jetzt zählt nur der Code ohne Präfix, Gross- und Kleinschreibung egal.

## Version 2.3.1 (2026121600)
*   Evento meldet ein Modul ohne Beschreibung neu mit einem Platzhalter statt mit einem
    Fault. Eine Antwort ohne Status, Version und Gültigkeitsdatum gilt jetzt als fehlende
    Beschreibung. Bisher wurde sie als "skipstatus" mit leerem Status übersprungen.
*   Die Sprunglinks einer Modulgruppe (Inhaltsverzeichnis zu den Kursen) funktionieren.
    Die Ziele behalten ihre ID mit der Vorsilbe `eventomb-`, alle anderen IDs werden
    weiterhin entfernt.
*   Der Credits-Satz entfällt, wenn Evento die ECTS selbst in der Beschreibung zeigt.
*   Preview: Die Prüfung "definition list survived" heisst jetzt "evento structure
    survived" und akzeptiert auch eine Tabelle. Neue Prüfung, dass jeder interne Link
    sein Ziel findet. Ein Platzhalter wird als solcher gemeldet.
*   Seiten im neuen Format werden beim nächsten Lauf einmal neu geschrieben, Seiten im
    alten Format bleiben unverändert.

## Version 2.3.0 (2026120700)
*   Neue Einstellung "Beschreibungszeile anzeigen": Die Zeile mit Evento-Version und
    Gültigkeitsdatum über der Modulbeschreibung wird nur noch angezeigt, wenn die
    Einstellung aktiv ist. Standardmässig ist sie aus. Eine Änderung schreibt beim nächsten
    Lauf jede Seite einmal neu, die Zeile wird dabei entfernt oder hinzugefügt.
*   Moodle 5.2 ist als Mindestversion eingetragen, die einzige Version, auf der das Plugin
    entwickelt und betrieben wird.

## Version 2.2.1 (2026112500)
*   `cli/preview_moduldescription.php`: Neue Option `--soap` zeigt die unveränderten
    SOAP-Antworten von Evento, auch mit Feldern, welche die lokale WSDL nicht kennt. Die
    Personendaten der Anlassleitung werden weggelassen.
*   Die Prüfung "the hash is stable" der Preview schlug seit Titel und Credits immer fehl.
    Import und Preview bauen den Seiteninhalt jetzt über dieselbe Methode auf.

## Version 2.2.0 (2026091400)
*   Import der Evento-Modulbeschreibung als Textseite oben im allgemeinen Abschnitt,
    geschützt vor Bearbeitung durch Lehrpersonen und bei jeder Änderung in Evento
    aktualisiert.
*   Auslösung bei Kurserstellung und Wiederherstellung sowie über einen nächtlichen Task.
*   Zeile mit Evento-Version und Gültigkeitsdatum über der Beschreibung.
*   Einstellbarer Titel über der Beschreibung.
*   Satz mit den Credits des Moduls, mit Checkbox abschaltbar.
*   Weitere Evento-Präfixe `modk`, `mods`, `modh` und `modg` werden erkannt.
*   Eine fehlende Beschreibung in Evento gilt nicht mehr als Ausfall des Webservice.
*   CLI-Werkzeuge `sync_moduldescriptions.php`, `preview_moduldescription.php` und
    `diagnose_moduldescription.php`.
*   Benötigt `local_evento` ab Version 2026091400.

## Version 2.1.3 (2023121800)
*   Doppelte Evento-Einschreibemethoden in Kursen verhindert.
*   Doppelte Einschreibungen bei gegenseitig verknüpften Parallelanlässen verhindert.
*   Veraltetes `cache/lib.php` nicht mehr eingebunden.

## Version 2.1.2 (2023121800)
*   Parallelanlässe werden unterstützt, mit Prüfung auf bereits bestehende Einschreibungen.
*   Optionales eigenes Startdatum für neue Kurse.
*   Der Menüeintrag in den Kursbereichseinstellungen wird bei Kursbereichen ohne idnumber
    oder mit Semesterkennung (`.FS`, `.HS`) ausgeblendet.
*   Präfix für EMBA-Kurse, Punkt aus der Modul-ID entfernt.
*   Ersatz des veralteten `coursecatlib`.
*   Diverse Fehlerkorrekturen.

## Version 2.1 (2018220522)
*   Evento-Anlässe werden in fester Reihenfolge abgerufen (#23).

## Version 2.0 (2018220500)
*   Einstellungsseite pro Kursbereich
*   Zeitpunkt oder Zeitfenster für die Kurserstellung kann für Herbst- und Frühlingssemester
    gesetzt werden
*   Neue Namensgebung von Kursen nach dem Entwurf der Namenskonvention
*   Neue Einstellung für die Kurssichtbarkeit von neuen Kursen
*   Neue Einstellung für die Anzahl von Abschnitten in neuen Kursen
*   Neue Einstellung für die Anzahl von Ankündigungen
*   Neue Einstellung um die Kurserstellung für eine Kategorie zu deaktivieren
*   Neue Einstellung um eine Kursvorlage zu definieren für neue Kurse
