<?php
require __DIR__ . '/../bootstrap.php';
require __DIR__ . '/../../db/demo/DonneesDemo.php';
$f = sys_get_temp_dir() . '/waylo-apercu.sqlite';
@unlink($f);
$db = TestDb::make('sqlite:' . $f);
DonneesDemo::charger($db, new DateTimeImmutable(getenv('WAYLO_NOW') ?: 'now'));
echo "Base d'aperçu prête : $f\n";
