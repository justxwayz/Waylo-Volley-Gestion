<?php
// Régénère db/02-seed.sql à partir de db/demo/DonneesDemo.php :   php db/demo/generer-seed.php
require __DIR__ . '/DonneesDemo.php';
file_put_contents(dirname(__DIR__) . '/02-seed.sql', DonneesDemo::sql());
echo "db/02-seed.sql régénéré (" . strlen(DonneesDemo::sql()) . " octets)\n";
