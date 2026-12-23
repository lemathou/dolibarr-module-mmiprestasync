<?php
/* Unit test of the mmiprestasync setup page tabs (RM4003). No database needed.
 * Needs mmicommon with tab support (RM4001).
 * php7.4 test/unit/mmi_setup_tabs_test.php
 */

$lib = dirname(__DIR__, 3).'/mmicommon/lib/mmi_parameters.lib.php';
require_once $lib;
if (!function_exists('mmi_parameters_tabs')) {
	echo "KO  mmicommon without setup tabs support (RM4001) in ".$lib."\n";
	exit(1);
}

$fails = 0;
function check($label, $condition)
{
	global $fails;
	echo ($condition ? 'OK  ' : 'KO  ').$label."\n";
	if (!$condition) {
		$fails++;
	}
}

$arrayofparameters = array();
$arrayofparametertabs = array();
require dirname(__DIR__, 2).'/core/parameters.inc.php';

$tabs = mmi_parameters_tabs($arrayofparametertabs, $arrayofparameters);
check('tabs, in order: connection, sync', array_keys($tabs) === array('connection', 'sync'));

// Every enabled parameter is reachable in exactly one tab
$seen = array();
foreach (array_keys($tabs) as $tab) {
	foreach (mmi_parameters_filter_tab($arrayofparameters, $arrayofparametertabs, $tab) as $name => $def) {
		$seen[$name] = isset($seen[$name]) ? $seen[$name] + 1 : 1;
	}
}
$enabled = array_keys(array_filter($arrayofparameters, function ($d) {
	return !empty($d['enabled']);
}));
check('every enabled parameter is shown', array_diff($enabled, array_keys($seen)) === array());
check('no parameter is shown twice', max($seen) === 1);

// Every separator names an existing tab (no silent fallback)
foreach ($arrayofparameters as $name => $def) {
	if (isset($def['type']) && $def['type'] === 'separator') {
		check('separator '.$name.' names a declared tab', isset($def['tab']) && isset($arrayofparametertabs[$def['tab']]));
	}
}

// Placement of representative parameters
$map = mmi_parameters_tab_map($arrayofparameters, $arrayofparametertabs);
$expected = array(
	'MMIPRESTASYNC_PS_URL' => 'connection',
	'MMIPRESTASYNC_WS_SYNC_PASS' => 'connection',
	'MMIPRESTASYNC_SYNC' => 'connection',
	'MMIPRESTASYNC_CUSTOMER_SYNC' => 'sync',
	'MMIPRESTASYNC_ENTREPOT_IDS' => 'sync',
	'MMIPRESTASYNC_COSTPRICE_UPDATE' => 'sync',
	'MMIPRESTASYNC_FIELD_KIT_UNSYNC' => 'sync',
);
foreach ($expected as $name => $tab) {
	check($name.' in tab '.$tab, isset($map[$name]) && $map[$name] === $tab);
}

// Tab labels (and separator titles) translated in fr_FR and en_US
foreach (array('fr_FR', 'en_US') as $lang) {
	$file = file_get_contents(dirname(__DIR__, 2).'/langs/'.$lang.'/mmiprestasync.lang');
	foreach ($arrayofparametertabs as $tab => $def) {
		check($lang.' label for tab '.$tab, (bool) preg_match('/^'.preg_quote($def['label'], '/').'\s*=\s*\S/m', $file));
	}
	foreach (array('MMIPRESTASYNC_SEP_CONNECTION', 'MMIPRESTASYNC_SEP_SYNC', 'MMIPRESTASYNC_SEP_SPEC') as $sep) {
		check($lang.' title for separator '.$sep, (bool) preg_match('/^'.$sep.'\s*=\s*\S/m', $file));
	}
}

// Module activation: separators never become constants ('tab' is ignored by init())
$const = mmi_parameters_to_const($arrayofparameters);
$expectedconst = array_values(array_filter($enabled, function ($n) use ($arrayofparameters) {
	return !isset($arrayofparameters[$n]['type']) || $arrayofparameters[$n]['type'] !== 'separator';
}));
check('activation constants: every non-separator parameter, no separator', array_column($const, 0) === $expectedconst);

// The separators added for the tabs create no constant
$names = array_column($const, 0);
check('no MMIPRESTASYNC_SEP_* constant', count(preg_grep('/^MMIPRESTASYNC_SEP_/', $names)) === 0);
check('the 19 historical parameters are still declared', count($names) === 19);

exit($fails === 0 ? 0 : 1);
