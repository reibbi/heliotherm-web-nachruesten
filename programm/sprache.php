<?php
/*
    History:
    01012027    claude: Neu, Deutsch oder Englisch und der Stil, beides je Geraet gemerkt (cld0001)

    Im Programm steht ueberall der deutsche Text. Auf Englisch wird er erst beim Ausliefern ersetzt, die Woerter
    dafuer stehen in sprache_en.php. Was dort fehlt, bleibt deutsch.
*/

// START Sprache und Stil //cld0001
// Der erste ist der Standard, $stile bekommt im index.php auch die Kacheln
$sprachen = ['de' => "Deutsch", 'en' => "English"];
$stile = ['blau' => "Blau", 'schwarz' => "Schwarz", 'hell' => "Hell", 'abend' => "Abendrot", 'papier' => "Papier",
    'wald' => "Wald", 'glut' => "Glut", 'rose' => "Rosé", 'minze' => "Minze", 'retro' => "Retro", 'eigen' => "Eigener"];

// Gemerkt wird im Cookie, damit Handy und Wanddisplay verschieden sein koennen. Alles Unbekannte gilt als Standard
function lies_auswahl($name, $erlaubt)
{
    $wert = $_COOKIE[$name] ?? "";
    if(is_string($wert) && isset($erlaubt[$wert]))
    {
        return $wert;
    }
    return array_key_first($erlaubt);
}

function ist_englisch()
{
    global $sprachen;
    return lies_auswahl('sprache', $sprachen) === 'en';
}

function woerterbuch()
{
    static $woerter = null;
    if($woerter === null)
    {
        $woerter = require __DIR__ . "/sprache_en.php";
    }
    return $woerter;
}

// Abstaende am Rand gehoeren oft zum Zusammensetzen und bleiben stehen
function uebersetze_wort($text)
{
    $wort = trim($text);
    $woerter = woerterbuch()['seite'];
    if($wort === "" || !isset($woerter[$wort]))
    {
        return $text;
    }
    if($woerter[$wort] === "")
    {
        return "";
    }
    return str_replace($wort, $woerter[$wort], $text);
}

// Meldungen vom Server, auch mit Zahlen mittendrin
function uebersetze_meldung($text)
{
    if(!ist_englisch())
    {
        return $text;
    }
    return strtr($text, woerterbuch()['meldungen']);
}

function uebersetze_antwort($daten)
{
    if(!ist_englisch())
    {
        return $daten;
    }
    array_walk_recursive($daten, function(&$wert, $name)
    {
        if(is_string($wert) && in_array($name, ['fehler', 'text', 'grund', 'hinweis'], true))
        {
            $wert = uebersetze_meldung($wert);
        }
    });
    return $daten;
}

// Texte zwischen den Tags und in aria-label und placeholder, Kommentare werden uebersprungen
function uebersetze_html($html)
{
    $muster = '/<!--.*?-->|>([^<]+)|\b(?:aria-label|placeholder)="([^"]*)"/s';
    return preg_replace_callback($muster, function($treffer)
    {
        $text = $treffer[2] ?? $treffer[1] ?? "";
        if($text === "")
        {
            return $treffer[0];
        }
        return str_replace($text, uebersetze_wort($text), $treffer[0]);
    }, $html);
}

// Im Skript sind Texte zum Anzeigen in "..." und Namen in '...', deshalb nur die ersten. Kommentare werden uebersprungen
function uebersetze_skript($skript)
{
    $muster = '~//[^\n]*|\'(?:[^\'\\\\\n]|\\\\.)*\'|"((?:[^"\\\\\n]|\\\\.)*)"~';
    return preg_replace_callback($muster, function($treffer)
    {
        if(!isset($treffer[1]))
        {
            return $treffer[0];
        }
        return '"' . uebersetze_wort($treffer[1]) . '"';
    }, $skript);
}

function uebersetze_seite($seite)
{
    $teile = preg_split('~(</?(?:style|script)>)~', $seite, -1, PREG_SPLIT_DELIM_CAPTURE);
    $bereich = "";
    $neu = "";
    foreach($teile as $teil)
    {
        if($teil === '<style>' || $teil === '<script>')
        {
            $bereich = $teil;
        }
        elseif($teil === '</style>' || $teil === '</script>')
        {
            $bereich = "";
        }
        elseif($bereich === '<script>')
        {
            $teil = uebersetze_skript($teil);
        }
        elseif($bereich === "")
        {
            $teil = uebersetze_html($teil);
        }
        $neu .= $teil;
    }
    return $neu;
}
// ENDE Sprache und Stil //cld0001
