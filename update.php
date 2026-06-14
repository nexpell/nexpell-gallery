<?php

if (!function_exists('safe_query')) {
    die('Access denied');
}

global $str, $modulname, $version, $plugin;

$modulname = 'gallery';
$version = isset($plugin['version']) ? (string)$plugin['version'] : ($version ?? '0.0.0');
$str = 'Gallery';

if (!function_exists('gallery_sql')) {
    function gallery_sql($value): string
    {
        return escape((string)$value);
    }
}

$gallerySkipSeedInstall = true;
require __DIR__ . '/install.php';

$galleryTitleColumn = safe_query("SHOW COLUMNS FROM plugins_gallery LIKE 'title'");
if (!$galleryTitleColumn || mysqli_num_rows($galleryTitleColumn) === 0) {
    safe_query("ALTER TABLE plugins_gallery ADD COLUMN title varchar(255) NOT NULL DEFAULT '' AFTER filename");
}

$galleryCaptionColumn = safe_query("SHOW COLUMNS FROM plugins_gallery LIKE 'caption'");
if (!$galleryCaptionColumn || mysqli_num_rows($galleryCaptionColumn) === 0) {
    safe_query("ALTER TABLE plugins_gallery ADD COLUMN caption text NULL AFTER title");
}

$galleryAltTextColumn = safe_query("SHOW COLUMNS FROM plugins_gallery LIKE 'alt_text'");
if (!$galleryAltTextColumn || mysqli_num_rows($galleryAltTextColumn) === 0) {
    safe_query("ALTER TABLE plugins_gallery ADD COLUMN alt_text varchar(255) NOT NULL DEFAULT '' AFTER caption");
}

$galleryTagsColumn = safe_query("SHOW COLUMNS FROM plugins_gallery LIKE 'tags'");
if (!$galleryTagsColumn || mysqli_num_rows($galleryTagsColumn) === 0) {
    safe_query("ALTER TABLE plugins_gallery ADD COLUMN tags varchar(255) NOT NULL DEFAULT '' AFTER alt_text");
}

$galleryPhotographerColumn = safe_query("SHOW COLUMNS FROM plugins_gallery LIKE 'photographer'");
if (!$galleryPhotographerColumn || mysqli_num_rows($galleryPhotographerColumn) === 0) {
    safe_query("ALTER TABLE plugins_gallery ADD COLUMN photographer varchar(255) NOT NULL DEFAULT '' AFTER tags");
}

$galleryWidthColumn = safe_query("SHOW COLUMNS FROM plugins_gallery LIKE 'width'");
if (!$galleryWidthColumn || mysqli_num_rows($galleryWidthColumn) === 0) {
    safe_query("ALTER TABLE plugins_gallery ADD COLUMN width int(10) UNSIGNED NOT NULL DEFAULT 0 AFTER photographer");
}

$galleryHeightColumn = safe_query("SHOW COLUMNS FROM plugins_gallery LIKE 'height'");
if (!$galleryHeightColumn || mysqli_num_rows($galleryHeightColumn) === 0) {
    safe_query("ALTER TABLE plugins_gallery ADD COLUMN height int(10) UNSIGNED NOT NULL DEFAULT 0 AFTER width");
}

$gallerySeedRows = [
    [1, 'img_68839134a01b4.jpg', 'Nebelschleier im Morgenwald', 'Sanfter Nebel zieht zwischen hohen Tannen durch den erwachenden Wald.', 'Morgennebel zwischen hohen Tannen im stillen Wald', 'wald,nebel,morgen,natur', 'Auren Vale', ''],
    [2, 'img_688391421701b.jpg', 'Lichter der Hafenstadt', 'Warme Fensterlichter spiegeln sich auf dem Wasser einer ruhigen Hafenpromenade.', 'Leuchtende Hafenfassaden mit Spiegelung im Abendwasser', 'hafen,stadt,abend,lichter', 'Mira Sol', 'wide'],
    [3, 'img_6883914ca02e4.jpg', 'Turm über den Wolken', 'Ein schmaler Steinturm ragt aus einer dramatischen Wolkendecke in den Himmel.', 'Alter Steinturm ragt aus dichter Wolkendecke empor', 'turm,wolken,drama,architektur', 'Cael Thorn', 'tall'],
    [4, 'img_688391578247d.jpg', 'Pfad durch das Goldfeld', 'Ein schmaler Weg führt durch ein weit leuchtendes Feld aus Sommergras.', 'Schmaler Weg durch goldenes Sommergras unter weitem Himmel', 'feld,sommer,pfad,landschaft', 'Elin Hart', 'wide'],
    [5, 'img_68839167eadb7.jpg', 'Verlassene Gleise im Regen', 'Nasse Schienen schneiden durch ein stilles Industrieareal im feinen Regen.', 'Nasse Bahngleise in stiller Industrieatmosphäre bei Regen', 'gleise,regen,urban,industrie', 'Noah Voss', ''],
    [6, 'img_688391793db05.jpg', 'Schatten im roten Canyon', 'Tiefes Abendlicht legt harte Schatten über die Kanten eines roten Canyons.', 'Roter Canyon mit langen Schatten im Abendlicht', 'canyon,abend,felsen,wildnis', 'Sera Flint', 'tall'],
    [7, 'img_6883918321c6a.jpg', 'Brücke aus Stahl und Dunst', 'Eine industrielle Brücke verschwindet im fernen Dunst über dem Fluss.', 'Stahlbrücke über Fluss im hellen Morgendunst', 'brücke,fluss,stahl,dunst', 'Tarin Cole', ''],
    [8, 'img_6883918f85626.jpg', 'Fenster zum Sternenmeer', 'Ein großes Panoramafenster öffnet den Blick auf einen sternklaren Nachthimmel.', 'Panoramafenster mit Blick in sternklare Nacht', 'nacht,sterne,fenster,atmosphäre', 'Lyra Quinn', 'big'],
    [9, 'img_6883919ad6c13.jpg', 'Steinbogen an der Küste', 'Brandung rollt gegen einen natürlichen Felsbogen an einer rauen Küste.', 'Natürlicher Steinbogen an rauer Küste mit Brandung', 'küste,fels,meer,brandung', 'Jon Maren', ''],
    [10, 'img_688391a5ecfa1.jpg', 'Laternenweg im Altstadtregen', 'Ein enger Gassenweg wird von warmen Laternen in nassem Kopfsteinpflaster gespiegelt.', 'Nasse Altstadtgasse mit warmen Laternen bei Regen', 'altstadt,regen,laternen,gasse', 'Isla Verne', ''],
    [11, 'img_688391b3c986c.jpg', 'Schwarzsee im Nordwind', 'Dunkles Wasser liegt unter schnellen Wolken und kühlem Wind am Ufer.', 'Dunkler See unter schnellen Wolken und kühlem Wind', 'see,wolken,wasser,nordwind', 'Riven Ash', 'wide'],
    [12, 'img_688391be98734.jpg', 'Treppenhaus aus Licht', 'Helles Seitenlicht zeichnet grafische Linien über ein minimalistisches Treppenhaus.', 'Minimalistisches Treppenhaus mit starkem Seitenlicht', 'architektur,licht,linien,interior', 'Nila Crest', ''],
];

foreach ($gallerySeedRows as $row) {
    [$id, $filename, $title, $caption, $altText, $tags, $photographer, $class] = $row;
    if (!is_file(__DIR__ . '/images/upload/' . $filename)) {
        continue;
    }

    safe_query("
        UPDATE plugins_gallery
        SET
            filename = '" . gallery_sql($filename) . "',
            title = CASE WHEN title IS NULL OR title = '' OR title = CONCAT(id, '.jpg') THEN '" . gallery_sql($title) . "' ELSE title END,
            caption = CASE WHEN caption IS NULL OR caption = '' THEN '" . gallery_sql($caption) . "' ELSE caption END,
            alt_text = CASE WHEN alt_text IS NULL OR alt_text = '' OR alt_text = CONCAT(id, '.jpg') THEN '" . gallery_sql($altText) . "' ELSE alt_text END,
            tags = CASE WHEN tags IS NULL OR tags = '' THEN '" . gallery_sql($tags) . "' ELSE tags END,
            photographer = CASE WHEN photographer IS NULL OR photographer = '' THEN '" . gallery_sql($photographer) . "' ELSE photographer END,
            class = '" . gallery_sql($class) . "',
            category_id = CASE WHEN category_id IS NULL OR category_id = 0 THEN 1 ELSE category_id END
        WHERE id = " . (int)$id . "
          AND (filename = '" . gallery_sql($filename) . "' OR filename = CONCAT(" . (int)$id . ", '.jpg') OR filename = '' OR filename IS NULL)
    ");
}

