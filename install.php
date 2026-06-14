<?php

if (!function_exists('safe_query')) {
    die('Access denied');
}

global $_database, $plugin;

PluginInstallerHelper::install([

    'modulname'  => 'gallery',
    'name'       => 'Gallery',
    'version'    => (string)($plugin['version'] ?? '0.0.0'),
    'author'     => 'T-Seven',
    'website'    => 'https://www.nexpell.de',
    'path'       => 'includes/plugins/gallery/',

    'admin_file' => 'admin_gallery',
    'index_link' => 'gallery',
    'sidebar'    => 'deactivated',

    'languages' => [
        'plugin_info_gallery' => [
            'de' => 'Mit diesem Plugin könnt ihr eine Gallery auf der Webseite anzeigen lassen.',
            'en' => 'With this plugin you can display a gallery on the website.',
            'it' => 'Con questo plugin puoi visualizzare una galleria sul sito web.'
        ]
    ],

    'permissions' => [
        'gallery'
    ],

    'admin_navigation' => [
        [
            'url'   => 'admincenter.php?site=admin_gallery',
            'catID' => 9,
            'sort'  => 1,
            'labels' => [
                'de' => 'Gallery',
                'en' => 'Gallery',
                'it' => 'Gallery'
            ]
        ]
    ],

    'website_navigation' => [
        [
            'url'        => 'index.php?site=gallery',
            'mnavID'     => 4,
            'sort'       => 1,
            'indropdown' => 1,
            'labels' => [
                'de' => 'Gallery',
                'en' => 'Gallery',
                'it' => 'Gallery'
            ]
        ]
    ]

]);

safe_query("CREATE TABLE IF NOT EXISTS plugins_gallery_categories (
  id int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  name varchar(100) NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

safe_query("CREATE TABLE IF NOT EXISTS plugins_gallery (
  id int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  filename varchar(255) NOT NULL,
  title varchar(255) NOT NULL DEFAULT '',
  caption text NULL,
  alt_text varchar(255) NOT NULL DEFAULT '',
  tags varchar(255) NOT NULL DEFAULT '',
  photographer varchar(255) NOT NULL DEFAULT '',
  width int(10) UNSIGNED NOT NULL DEFAULT 0,
  height int(10) UNSIGNED NOT NULL DEFAULT 0,
  class enum('wide','tall','big','') DEFAULT '',
  upload_date datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  position int(10) UNSIGNED NOT NULL DEFAULT 0,
  category_id int(10) UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  KEY category_id (category_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

safe_query("INSERT IGNORE INTO plugins_gallery
(id, filename, title, caption, alt_text, tags, photographer, class, upload_date, position, category_id)
VALUES
(1,'img_68839134a01b4.jpg','Nebelschleier im Morgenwald','Sanfter Nebel zieht zwischen hohen Tannen durch den erwachenden Wald.','Morgennebel zwischen hohen Tannen im stillen Wald','wald,nebel,morgen,natur','Auren Vale','',NOW(),1,1),
(2,'img_688391421701b.jpg','Lichter der Hafenstadt','Warme Fensterlichter spiegeln sich auf dem Wasser einer ruhigen Hafenpromenade.','Leuchtende Hafenfassaden mit Spiegelung im Abendwasser','hafen,stadt,abend,lichter','Mira Sol','wide',NOW(),2,1),
(3,'img_6883914ca02e4.jpg','Turm über den Wolken','Ein schmaler Steinturm ragt aus einer dramatischen Wolkendecke in den Himmel.','Alter Steinturm ragt aus dichter Wolkendecke empor','turm,wolken,drama,architektur','Cael Thorn','tall',NOW(),3,1),
(4,'img_688391578247d.jpg','Pfad durch das Goldfeld','Ein schmaler Weg führt durch ein weit leuchtendes Feld aus Sommergras.','Schmaler Weg durch goldenes Sommergras unter weitem Himmel','feld,sommer,pfad,landschaft','Elin Hart','wide',NOW(),4,1),
(5,'img_68839167eadb7.jpg','Verlassene Gleise im Regen','Nasse Schienen schneiden durch ein stilles Industrieareal im feinen Regen.','Nasse Bahngleise in stiller Industrieatmosphäre bei Regen','gleise,regen,urban,industrie','Noah Voss','',NOW(),5,1),
(6,'img_688391793db05.jpg','Schatten im roten Canyon','Tiefes Abendlicht legt harte Schatten über die Kanten eines roten Canyons.','Roter Canyon mit langen Schatten im Abendlicht','canyon,abend,felsen,wildnis','Sera Flint','tall',NOW(),6,1),
(7,'img_6883918321c6a.jpg','Brücke aus Stahl und Dunst','Eine industrielle Brücke verschwindet im fernen Dunst über dem Fluss.','Stahlbrücke über Fluss im hellen Morgendunst','brücke,fluss,stahl,dunst','Tarin Cole','',NOW(),7,1),
(8,'img_6883918f85626.jpg','Fenster zum Sternenmeer','Ein großes Panoramafenster öffnet den Blick auf einen sternklaren Nachthimmel.','Panoramafenster mit Blick in sternklare Nacht','nacht,sterne,fenster,atmosphäre','Lyra Quinn','big',NOW(),8,1),
(9,'img_6883919ad6c13.jpg','Steinbogen an der Küste','Brandung rollt gegen einen natürlichen Felsbogen an einer rauen Küste.','Natürlicher Steinbogen an rauer Küste mit Brandung','küste,fels,meer,brandung','Jon Maren','',NOW(),9,1),
(10,'img_688391a5ecfa1.jpg','Laternenweg im Altstadtregen','Ein enger Gassenweg wird von warmen Laternen in nassem Kopfsteinpflaster gespiegelt.','Nasse Altstadtgasse mit warmen Laternen bei Regen','altstadt,regen,laternen,gasse','Isla Verne','',NOW(),10,1),
(11,'img_688391b3c986c.jpg','Schwarzsee im Nordwind','Dunkles Wasser liegt unter schnellen Wolken und kühlem Wind am Ufer.','Dunkler See unter schnellen Wolken und kühlem Wind','see,wolken,wasser,nordwind','Riven Ash','wide',NOW(),11,1),
(12,'img_688391be98734.jpg','Treppenhaus aus Licht','Helles Seitenlicht zeichnet grafische Linien über ein minimalistisches Treppenhaus.','Minimalistisches Treppenhaus mit starkem Seitenlicht','architektur,licht,linien,interior','Nila Crest','',NOW(),12,1)
");
