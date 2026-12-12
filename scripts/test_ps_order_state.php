<?php
/**
 * RM4094 — la table des statuts PrestaShop existe dès que le module est actif, et la requête de l'extrafield de
 * commande `p_state` passe. Lecture seule. Rejouable par TestKit (workflow ModuleScripts) :
 *   - { path: scripts/test_ps_order_state.php, expect: "OK — ps_order_state" }
 * Sortie : « OK — ps_order_state » et code 0, sinon les contrôles en échec et code 1.
 */
if (php_sapi_name() !== 'cli') {
	exit(1);
}
foreach (array('NOREQUIREUSER', 'NOREQUIRETRAN', 'NOREQUIREMENU', 'NOREQUIREHTML', 'NOREQUIREAJAX', 'NOLOGIN') as $c) {
	define($c, 1);
}
$root = isset($argv[1]) ? rtrim($argv[1], '/') : dirname(__DIR__, 3);
require $root.'/master.inc.php';

$fails = 0;
$check = function ($label, $ok) use (&$fails) {
	echo ($ok ? '  ✓ ' : '  ✗ ').$label."\n";
	$fails += $ok ? 0 : 1;
};

$enabled = isModEnabled('mmiprestasync');
$check('module mmiprestasync actif', $enabled);
if ($enabled) {
	$res = $db->query('SELECT id_order_state AS rowid, name FROM '.MAIN_DB_PREFIX.'ps_order_state LIMIT 1');
	$check('table '.MAIN_DB_PREFIX.'ps_order_state présente et lisible (requête de l\'extrafield p_state)', (bool) $res);
	$cols = array();
	$res = $db->query('SHOW COLUMNS FROM '.MAIN_DB_PREFIX.'ps_order_state');
	while ($res && ($o = $db->fetch_object($res))) {
		$cols[] = $o->Field;
	}
	$check('colonnes id_order_state, name, statut', !array_diff(array('id_order_state', 'name', 'statut'), $cols));
}
if ($fails) {
	echo $fails." échec(s)\n";
	exit(1);
}
echo "OK — ps_order_state\n";
exit(0);
