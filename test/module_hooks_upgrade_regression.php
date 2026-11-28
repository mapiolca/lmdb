<?php
/* Copyright (C) 2026 Pierre Ardoin <developpeur@lesmetiersdubatiment.fr>
 * SPDX-License-Identifier: GPL-3.0-or-later
 */
// Native module-parts registration and constant deletion, isolated SQLite storage.
$core = $argv[1] ?? '';
if (!is_file($core.'/core/modules/DolibarrModules.class.php')) {
	fwrite(STDERR, "Usage: php test/module_hooks_upgrade_regression.php /path/to/htdocs\n");
	exit(2);
}
define('DOL_DOCUMENT_ROOT', $core);
define('DOL_VERSION', $argv[2] ?? '24.0.4');
define('MAIN_DB_PREFIX', 'fixture_');
function img_picto(...$args) { return ''; }
function dol_syslog(...$args) {}
function dol_print_error(...$args) {}
function isModEnabled($name) { return false; }
function getDolGlobalInt($name, $default = 0) { return $default; }
function getDolGlobalString($name, $default = '') { return $default; }
function dol_buildpath($path, $mode = 0) { return dirname(__DIR__).substr($path, strlen('/lmdb')); }
class HookUpgradeDb {
	public $pdo;
	public $failure = '';
	public $error = '';
	public function __construct() {
		$this->pdo = new PDO('sqlite::memory:');
		$this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		$this->pdo->exec('CREATE TABLE fixture_const (rowid INTEGER PRIMARY KEY, name TEXT, type TEXT, value TEXT, note TEXT, visible INTEGER, entity INTEGER, UNIQUE(name,entity))');
	}
	public function query($sql, ...$args) {
		if ($this->failure !== '' && strpos($sql, $this->failure) !== false) { $this->error = 'Injected failure'; return false; }
		try { return $this->pdo->query($sql); } catch (PDOException $e) { $this->error = $e->getMessage(); return false; }
	}
	public function encrypt($value, $mode = 0) { return $this->pdo->quote($value); }
	public function decrypt($value) { return $value; }
	public function escape($value) { return str_replace("'", "''", $value); }
	public function lasterrno() { return strpos($this->error, 'UNIQUE') !== false ? 'DB_ERROR_RECORD_ALREADY_EXISTS' : 'DB_ERROR'; }
	public function lasterror() { return $this->error; }
}
function assertUpgrade($condition, $message) { if (!$condition) { throw new RuntimeException($message); } }
function effectiveHooks($db, $entity) {
	$rows = $db->pdo->query("SELECT value FROM fixture_const WHERE name='MAIN_MODULE_LMDB_HOOKS' AND entity IN (0,".(int) $entity.") ORDER BY entity")->fetchAll(PDO::FETCH_COLUMN);
	return json_decode(end($rows), true);
}
$conf = (object) array('entity' => 29, 'global' => new stdClass());
$user = new stdClass();
$hookmanager = new class { public function executeHooks(...$args) { return 0; } };
require_once $core.'/core/lib/admin.lib.php';
require_once dirname(__DIR__).'/core/modules/modLmdb.class.php';
$db = new HookUpgradeDb();
$module = new modLmdb($db);
$expected = $module->module_parts['hooks']['data'];
$db->pdo->exec("INSERT INTO fixture_const (name,value,entity) VALUES ('MAIN_MODULE_LMDB_HOOKS','[\"mailingcard\",\"pdfgeneration\"]',29),('MAIN_MODULE_LMDB_HOOKS','[\"mailingcard\"]',30),('LMDB_SCHEDULED_MAILING_MAX_PER_RUN','0',29),('FACTURE_ADDON_PDF','custom',29)");
assertUpgrade(!in_array('mailinglist', effectiveHooks($db,29), true), 'Reproduced legacy entity override');
assertUpgrade($module->insert_module_parts() === 0, 'Native registration succeeds');
assertUpgrade(effectiveHooks($db,29) === $expected, 'Current entity resolves all descriptor hooks');
assertUpgrade(effectiveHooks($db,30) === array('mailingcard'), 'Other entity is untouched');
assertUpgrade($module->insert_module_parts() === 0 && effectiveHooks($db,29) === $expected, 'Reactivation is idempotent');
assertUpgrade($db->pdo->query("SELECT value FROM fixture_const WHERE name='LMDB_SCHEDULED_MAILING_MAX_PER_RUN' AND entity=29")->fetchColumn() === '0', 'Zero business setting preserved');
assertUpgrade($db->pdo->query("SELECT value FROM fixture_const WHERE name='FACTURE_ADDON_PDF' AND entity=29")->fetchColumn() === 'custom', 'Document preference preserved');
$conf->entity = 30;
assertUpgrade($module->insert_module_parts() === 0 && effectiveHooks($db,30) === $expected, 'Second entity migrates independently');
$conf->entity = 0;
assertUpgrade($module->insert_module_parts() === 0 && effectiveHooks($db,29) === $expected, 'Global declaration is never deleted');
$conf->entity = 29;
$db->failure = 'DELETE FROM';
assertUpgrade($module->insert_module_parts() > 0 && $module->error === 'Injected failure', 'Cleanup failure is reported');
$db->failure = '';
$conf->entity = 31;
$db->pdo->exec("INSERT INTO fixture_const (name,value,entity) VALUES ('MAIN_MODULE_LMDB_HOOKS','[\"mailingcard\"]',31)");
$db->failure = 'INSERT INTO';
assertUpgrade($module->insert_module_parts() > 0, 'Registration failure is reported');
assertUpgrade(effectiveHooks($db,31) === array('mailingcard'), 'Failed registration preserves the legacy declaration');
echo "OK: native registration, legacy override migration, two entities, idempotence, preserved settings and failures\n";
