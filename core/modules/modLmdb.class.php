<?php
/* Copyright (C) 2026 Pierre Ardoin <developpeur@lesmetiersdubatiment.fr>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

/**
 * \file       htdocs/custom/lmdb/core/modules/modLmdb.class.php
 * \ingroup    lmdb
 * \brief      Descriptor for LMDB module.
 */

include_once DOL_DOCUMENT_ROOT.'/core/modules/DolibarrModules.class.php';
require_once __DIR__.'/../../class/lmdbcompatibility.class.php';

/**
 * Module descriptor.
 */
class modLmdb extends DolibarrModules
{
	/** @var string Module licensing metadata. */
	public $license;
	/**
	 * Constructor.
	 *
	 * @param DoliDB $db Database handler
	 */
	public function __construct($db)
	{
		global $conf, $user;

		$this->db = $db;
		$this->numero = 450050;
		$this->rights_class = 'lmdb';
		$this->family = 'Les Métiers du Bâtiment';
		$this->module_position = '90';
		$this->name = preg_replace('/^mod/i', '', get_class($this));
		$this->description = 'LmdbModuleDescription';
		$this->descriptionlong = 'LmdbModuleDescriptionLong';
		$this->editor_name = 'Les Métiers du Bâtiment';
		$this->editor_url = 'https://lesmetiersdubatiment.fr';
		$this->version = '2.1.0';
		$this->license = 'GPL-3.0-or-later';
		$this->const_name = 'MAIN_MODULE_'.strtoupper($this->name);
		$this->picto = 'lmdb@lmdb';

		$this->module_parts = array(
			'triggers' => 1,
			'login' => 0,
			'substitutions' => 1,
			'menus' => 0,
			'tpl' => 0,
			'barcode' => 0,
			'models' => 1,
			'printing' => 0,
			'theme' => 0,
			'css' => array(),
			'js' => array(),
			'hooks' => array('data' => array('lmdbattestationcard', 'mailingcard', 'mailinglist', 'projectmailing', 'pdfgeneration', 'notification', 'emailtemplates', 'main', 'fileupload', 'fileslib', 'elementproperties', 'multicompanyexternalmodulesharing', 'multicompanyexternalmodules', 'multicompanysharingoptions'), 'entity' => '0'),
			'moduleforexternal' => 0,
			'websitetemplates' => 0,
			'captcha' => 0,
		);

		$this->dirs = array('/lmdb/temp', '/lmdb/lmdbattestation', '/lmdb/attestation_settings');
		$this->config_page_url = array('setup.php@lmdb');

		$this->hidden = 0;
		$this->depends = array('modFacture', 'modSociete');
		$this->requiredby = array();
		$this->conflictwith = array();
		$this->langfiles = array('lmdb@lmdb');

		$this->phpmin = array(8, 0);
		$this->need_dolibarr_version = array(20, 0, 0);
		$this->need_javascript_ajax = 0;

		$this->const = array();
		$this->tabs = array();
		$this->dictionaries = array();
		$this->boxes = array();
		$this->cronjobs = array(
			0 => array(
				'label' => 'LmdbAutoInvoiceSendCronLabel:lmdb@lmdb',
				'jobtype' => 'method',
				'class' => '/lmdb/class/lmdbinvoiceautosend.class.php',
				'objectname' => 'LmdbInvoiceAutoSend',
				'method' => 'run',
				'parameters' => '',
				'comment' => 'LmdbAutoInvoiceSendCronComment',
				'frequency' => 1,
				'unitfrequency' => 86400,
				'status' => 1,
				'test' => 'isModEnabled("lmdb") && isModEnabled("invoice")',
				'priority' => 60,
			),
			1 => array(
				'label' => 'LmdbScheduledMailingCronLabel:lmdb@lmdb',
				'jobtype' => 'method',
				'class' => '/lmdb/class/lmdbmailingautosend.class.php',
				'objectname' => 'LmdbMailingAutoSend',
				'method' => 'run',
				'parameters' => '',
				'comment' => 'LmdbScheduledMailingCronComment',
				'frequency' => 5,
				'unitfrequency' => 60,
				'status' => 1,
				'test' => 'isModEnabled("lmdb") && isModEnabled("mailing") && isModEnabled("cron")',
				'priority' => 50,
			),
		);
		$this->rights = array();
		if (!LmdbCompatibility::isRecurringInvoiceAutoSendSupported()) {
			unset($this->cronjobs[0]);
		}
		$this->menu = array();

		$r = 0;
		$r++;
		$this->rights[$r][0] = $this->numero * 100 + $r;
		$this->rights[$r][1] = 'LmdbPermissionConfigure';
		$this->rights[$r][4] = 'setup';
		$this->rights[$r][5] = 'configure';


		foreach (array('read','write','validate','cancel','generate','send','delete','export','api') as $right) {
			$r++;
			$this->rights[$r][0] = $this->numero * 100 + $r;
			$this->rights[$r][1] = 'LmdbAttestationPermission_'.$right;
			$this->rights[$r][4] = 'lmdbattestation';
			$this->rights[$r][5] = $right;
		}
		$menus = array(
			array('LmdbAttestationMenu', '/lmdb/attestation_list.php', 'read', ''),
			array('LmdbNewAttestation', '/lmdb/attestation_card.php?action=create', 'write', ',fk_leftmenu=lmdbattestation'),
			array('LmdbAttestationList', '/lmdb/attestation_list.php', 'read', ',fk_leftmenu=lmdbattestation'),
		);
		foreach ($menus as $index=>$menu) {
			$this->menu[] = array('fk_menu'=>'fk_mainmenu=tools'.$menu[3], 'type'=>'left', 'titre'=>$menu[0], 'mainmenu'=>'tools', 'leftmenu'=>$index === 0 ? 'lmdbattestation' : 'lmdbattestation'.$index, 'url'=>$menu[1], 'langs'=>'lmdb@lmdb', 'position'=>450050+$index, 'prefix'=>$index === 0 ? img_picto('', 'fa-certificate_fa_blue', 'class="pictofixedwidth valignmiddle paddingright"') : '', 'enabled'=>'isModEnabled("lmdb") && isModEnabled("societe")', 'perms'=>'$user->hasRight("lmdb", "lmdbattestation", "read")'.($menu[2] === 'write' ? ' && $user->hasRight("lmdb", "lmdbattestation", "write")' : ''), 'target'=>'', 'user'=>0);
		}
		$this->export_code[1] = 'lmdbattestation';
		$this->export_label[1] = 'LmdbAttestationList';
		$this->export_permission[1] = array(array('lmdbattestation', 'export'));
		$this->export_TypeFields_array[1] = array('t.ref'=>'Ref','t.date_attestation'=>'Date','s.nom'=>'Text','t.status'=>'Numeric','t.date_creation'=>'Date','t.license_number'=>'Text');
		$this->export_fields_array[1] = array('t.ref'=>'Ref','s.nom'=>'ThirdParty','t.date_attestation'=>'LmdbAttestationDate','t.status'=>'Status','t.date_creation'=>'DateCreation','t.license_number'=>'LmdbLicenseNumber');
		$this->export_sql_start[1] = 'SELECT DISTINCT ';
		$this->export_sql_end[1] = ' FROM '.MAIN_DB_PREFIX.'lmdb_attestation t INNER JOIN '.MAIN_DB_PREFIX.'societe s ON s.rowid=t.fk_soc WHERE 1=0';
		if (isModEnabled('lmdb') && isset($user) && $user instanceof User && $user->hasRight('lmdb', 'lmdbattestation', 'read') && $user->hasRight('lmdb', 'lmdbattestation', 'export')) {
			require_once __DIR__.'/../../class/lmdbattestation.class.php';
			$this->export_sql_end[1] = ' FROM '.MAIN_DB_PREFIX.'lmdb_attestation t INNER JOIN '.MAIN_DB_PREFIX.'societe s ON s.rowid=t.fk_soc WHERE '.LmdbAttestation::scopeSql($this->db, $user);
		}


		if (!isModEnabled('lmdb')) {
			$conf->lmdb = new stdClass();
			$conf->lmdb->enabled = 0;
		}
	}

	/**
	 * Function called when module is enabled.
	 *
	 * @param string $options Options when enabling module
	 * @return int 1 if OK, 0 if KO
	 */
	public function init($options = '')
	{
		global $conf;

		$result = $this->_load_tables('/lmdb/sql/');
		if ($result <= 0) {
			$this->error = 'Failed to install LMDB database tables';
			return 0;
		}

		if ($this->installInvoiceAutoSendExtraFields() <= 0) {
			return 0;
		}

		if ($this->installRecurringInvoiceCustomerRefExtraField() <= 0) {
			return 0;
		}

		if (LmdbCompatibility::isRecurringInvoiceAutoSendSupported() && $this->initializeInvoiceAutoSendConstants((int) $conf->entity) <= 0) {
			return 0;
		}
		if ($this->initializeScheduledMailingConstants((int) $conf->entity) <= 0) {
			return 0;
		}

		if ($this->initializeRecurringInvoiceCustomerRefConstant((int) $conf->entity) <= 0) {
			return 0;
		}

		require_once dol_buildpath('/lmdb/class/lmdbinvoiceautosend.class.php', 0);
		if (LmdbInvoiceAutoSend::normalizeCronTranslationKeys($this->db, (int) $conf->entity) <= 0) {
			$this->error = $this->db->lasterror();
			return 0;
		}
		require_once dol_buildpath('/lmdb/class/lmdbmailingautosend.class.php', 0);
		if (LmdbMailingAutoSend::normalizeCronTranslationKeys($this->db, (int) $conf->entity) <= 0) {
			$this->error = $this->db->lasterror();
			return 0;
		}

		$model = 'lmdbsponge';
		$sql = array(
			"INSERT INTO ".MAIN_DB_PREFIX."document_model (nom, type, libelle, entity)"
				." SELECT '".$this->db->escape($model)."', 'invoice', '".$this->db->escape('LMDB Sponge')."', ".((int) $conf->entity)
				." WHERE NOT EXISTS (SELECT rowid FROM ".MAIN_DB_PREFIX."document_model"
				." WHERE nom = '".$this->db->escape($model)."' AND type = 'invoice' AND entity = ".((int) $conf->entity).")",
		);

		$result = $this->_init($sql, $options);
		if ($result <= 0) {
			return $result;
		}

		if ($this->migrateLegacyPermission((int) $conf->entity) <= 0) { return 0; }
		require_once __DIR__.'/../../class/lmdbattestationinstaller.class.php';
		if (LmdbAttestationInstaller::install($this->db, (int) $conf->entity) < 0) { $this->error = $this->db->lasterror(); return 0; }
		return 1;
	}

	/**
	 * Function called when module is disabled.
	 *
	 * User preferences such as FACTURE_ADDON_PDF are intentionally kept.
	 *
	 * @param string $options Options when disabling module
	 * @return int 1 if OK, 0 if KO
	 */
	public function remove($options = '')
	{
		$cronjobs = $this->cronjobs;
		$this->cronjobs = array();
		$result = $this->_remove(array(), $options);
		$this->cronjobs = $cronjobs;

		return $result;
	}

	/**
	 * Register current parts before removing the former entity-local hook override.
	 * The global hook declaration is otherwise shadowed by older installations.
	 * @return int Error count (0 if OK)
	 */
	public function insert_module_parts()
	{
		global $conf;

		$error = parent::insert_module_parts();
		if ($error !== 0) {
			return $error;
		}
		require_once DOL_DOCUMENT_ROOT.'/core/lib/admin.lib.php';
		if ((int) $conf->entity > 0
			&& dolibarr_del_const($this->db, $this->const_name.'_HOOKS', (int) $conf->entity) < 0) {
			$this->error = $this->db->lasterror();
			return 1;
		}

		return 0;
	}

	/**
	 * Add or take ownership of Delegation invoice auto-send extrafields.
	 *
	 * Existing columns and values are preserved.
	 *
	 * @return int 1 if OK, 0 if KO
	 */
	private function installInvoiceAutoSendExtraFields()
	{
		global $conf;

		require_once DOL_DOCUMENT_ROOT.'/core/class/extrafields.class.php';

		$templateParameters = array(
			'options' => array(
				'c_email_templates:label:rowid::((type_template:=:\'facture_send\') AND (entity:=:$ENTITY$))' => null,
			),
		);
		$entity = (string) ((int) $conf->entity);
		$autoSendSupported = LmdbCompatibility::isRecurringInvoiceAutoSendSupported();
		// Only core-approved expressions are stored for dol_eval(). Re-evaluated on activation.
		$enabled = 'isModEnabled("lmdb") && '.($autoSendSupported ? '1' : '0');
		/** @var array<int,array{0:string,1:string,2:string,3:int,4:string,5:string,6:int,7:array<string,mixed>|string,8:int,9:string,10:string}> $definitions */
		$definitions = array(
			array('lmdb_envoi_auto', 'LmdbAutoInvoiceSend', 'boolean', 3, '', 'facture', 0, '', 0, 'LmdbAutoInvoiceSendHelp', '0'),
			array('lmdb_template', 'LmdbAutoInvoiceEmailTemplate', 'sellist', 4, '', 'facture', 0, $templateParameters, 0, 'LmdbAutoInvoiceEmailTemplateHelp', ''),
			array('lmdb_envoi_auto', 'LmdbAutoInvoiceSend', 'boolean', 3, '', 'facture_rec', 1, '', 3, 'LmdbAutoInvoiceSendHelp', '0'),
			array('lmdb_template', 'LmdbAutoInvoiceEmailTemplate', 'sellist', 4, '', 'facture_rec', 1, $templateParameters, 3, 'LmdbAutoInvoiceEmailTemplateHelp', ''),
		);

		foreach ($definitions as $definition) {
			$extrafields = new ExtraFields($this->db);
			$existing = $extrafields->fetch_name_optionals_label($definition[5], true, $definition[0]);
			if (!$autoSendSupported && !isset($existing[$definition[0]])) {
				continue;
			}
			if (isset($existing[$definition[0]])) {
				$result = $extrafields->updateExtraField(
					$definition[0],
					$definition[1],
					$definition[2],
					$definition[3],
					$definition[4],
					$definition[5],
					0,
					0,
					$definition[10],
					$definition[7],
					$definition[6],
					'',
					(string) $definition[8],
					$definition[9],
					'',
					$entity,
					'lmdb@lmdb',
					$enabled,
					0,
					0,
					array()
				);
			} else {
				$result = $extrafields->addExtraField(
					$definition[0],
					$definition[1],
					$definition[2],
					$definition[3],
					$definition[4],
					$definition[5],
					0,
					0,
					$definition[10],
					$definition[7],
					$definition[6],
					'',
					(string) $definition[8],
					$definition[9],
					'',
					$entity,
					'lmdb@lmdb',
					$enabled,
					0,
					0,
					array()
				);
			}
			if ($result <= 0) {
				$this->error = $extrafields->error;
				return 0;
			}
		}

		return 1;
	}

	/**
	 * Add or take ownership of the historical recurring invoice customer reference.
	 *
	 * The original code is preserved so values created by CapInvoiceRefFromRec are
	 * immediately reused without data migration.
	 *
	 * @return int 1 if OK, 0 if KO
	 */
	private function installRecurringInvoiceCustomerRefExtraField()
	{
		global $conf;

		require_once DOL_DOCUMENT_ROOT.'/core/class/extrafields.class.php';
		require_once dol_buildpath('/lmdb/class/lmdbinvoicecustomerref.class.php', 0);

		$extrafields = new ExtraFields($this->db);
		$existing = $extrafields->fetch_name_optionals_label('facture_rec', true, LmdbInvoiceCustomerRef::EXTRAFIELD_CODE);
		if (isset($existing[LmdbInvoiceCustomerRef::EXTRAFIELD_CODE])) {
			$result = $extrafields->updateExtraField(
				LmdbInvoiceCustomerRef::EXTRAFIELD_CODE, 'LmdbRecurringInvoiceCustomerRef', 'varchar', 5, '255', 'facture_rec',
				0, 0, '', '', 1, '', '1', 'LmdbRecurringInvoiceCustomerRefHelp', '', (string) ((int) $conf->entity),
				'lmdb@lmdb', 'isModEnabled("lmdb")', 0, 0, array()
			);
		} else {
			$result = $extrafields->addExtraField(
				LmdbInvoiceCustomerRef::EXTRAFIELD_CODE, 'LmdbRecurringInvoiceCustomerRef', 'varchar', 5, '255', 'facture_rec',
				0, 0, '', '', 1, '', '1', 'LmdbRecurringInvoiceCustomerRefHelp', '', (string) ((int) $conf->entity),
				'lmdb@lmdb', 'isModEnabled("lmdb")', 0, 0, array()
			);
		}

		if ($result <= 0) {
			$this->error = $extrafields->error;
			return 0;
		}

		return 1;
	}

	/**
	 * Create conservative defaults only when they do not already exist.
	 *
	 * @param int $entity Entity id
	 * @return int 1 if OK, 0 if KO
	 */
	private function initializeInvoiceAutoSendConstants($entity)
	{
		require_once DOL_DOCUMENT_ROOT.'/core/lib/admin.lib.php';

		if (getDolGlobalInt('LMDB_AUTO_INVOICE_SEND_MAX_PER_RUN') <= 0) {
			$result = dolibarr_set_const($this->db, 'LMDB_AUTO_INVOICE_SEND_MAX_PER_RUN', '100', 'chaine', 0, '', (int) $entity);
			if ($result <= 0) {
				$this->error = $this->db->lasterror();
				return 0;
			}
		}

		if (getDolGlobalInt('LMDB_AUTO_INVOICE_SEND_MIN_ID') <= 0) {
			$sql = "SELECT MAX(rowid) AS maxid FROM ".MAIN_DB_PREFIX."facture WHERE entity = ".((int) $entity);
			$resql = $this->db->query($sql);
			if (!$resql || !is_object($obj = $this->db->fetch_object($resql))) {
				$this->error = $this->db->lasterror();
				return 0;
			}
			$minimumInvoiceId = (int) $obj->maxid + 1;
			$result = dolibarr_set_const($this->db, 'LMDB_AUTO_INVOICE_SEND_MIN_ID', (string) $minimumInvoiceId, 'chaine', 0, '', (int) $entity);
			if ($result <= 0) {
				$this->error = $this->db->lasterror();
				return 0;
			}
		}

		return 1;
	}

	/**
	 * Create the scheduled mailing processing limit only when absent.
	 *
	 * @param int $entity Entity id
	 * @return int 1 if OK, 0 if KO
	 */
	private function initializeScheduledMailingConstants($entity)
	{
		require_once DOL_DOCUMENT_ROOT.'/core/lib/admin.lib.php';

		if (getDolGlobalString('LMDB_SCHEDULED_MAILING_MAX_PER_RUN') === '') {
			$result = dolibarr_set_const($this->db, 'LMDB_SCHEDULED_MAILING_MAX_PER_RUN', '10', 'chaine', 0, '', (int) $entity);
			if ($result <= 0) {
				$this->error = $this->db->lasterror();
				return 0;
			}
		}

		return 1;
	}

	/**
	 * Initialize the customer reference feature without overwriting existing setup.
	 *
	 * When the LMDB constant does not exist yet, the former module setting is
	 * reused if available. Otherwise the feature is enabled by default, matching
	 * CapInvoiceRefFromRec 1.0.3 behavior.
	 *
	 * @param int $entity Entity id
	 * @return int 1 if OK, 0 if KO
	 */
	private function initializeRecurringInvoiceCustomerRefConstant($entity)
	{
		require_once DOL_DOCUMENT_ROOT.'/core/lib/admin.lib.php';

		$sql = "SELECT value FROM ".MAIN_DB_PREFIX."const";
		$sql .= " WHERE name = 'LMDB_RECURRING_INVOICE_CUSTOMER_REF' AND entity = ".((int) $entity);
		$resql = $this->db->query($sql);
		if (!$resql) {
			$this->error = $this->db->lasterror();
			return 0;
		}
		if ($this->db->num_rows($resql) > 0) {
			return 1;
		}

		$defaultValue = 1;
		$sql = "SELECT value FROM ".MAIN_DB_PREFIX."const";
		$sql .= " WHERE name = 'CAPINVOICEREFFROMREC_ACTIVE' AND entity = ".((int) $entity);
		$resql = $this->db->query($sql);
		if (!$resql) {
			$this->error = $this->db->lasterror();
			return 0;
		}
		$legacySetting = $this->db->fetch_object($resql);
		if (is_object($legacySetting)) {
			$defaultValue = !empty($legacySetting->value) ? 1 : 0;
		}

		$result = dolibarr_set_const(
			$this->db,
			'LMDB_RECURRING_INVOICE_CUSTOMER_REF',
			(string) $defaultValue,
			'chaine',
			0,
			'',
			(int) $entity
		);
		if ($result <= 0) {
			$this->error = $this->db->lasterror();
			return 0;
		}

		return 1;
	}

	/**
	 * Migrate the former permission id while preserving user and group assignments.
	 * The old definition may already have been removed by a normal module
	 * deactivation, while its user and group assignments are still present.
	 *
	 * @param int $entity Entity id
	 * @return int 1 if OK, 0 if KO
	 */
	private function migrateLegacyPermission($entity)
	{
		$oldPermissionId = 450051;
		$newPermissionId = $this->numero * 100 + 1;

		$sql = "SELECT module FROM ".MAIN_DB_PREFIX."rights_def";
		$sql .= " WHERE entity = ".((int) $entity)." AND id = ".((int) $oldPermissionId);
		$resql = $this->db->query($sql);
		if (!$resql) {
			$this->error = $this->db->lasterror();
			return 0;
		}
		$oldDefinition = $this->db->fetch_object($resql);
		if (is_object($oldDefinition) && (string) $oldDefinition->module !== 'lmdb') {
			return 1;
		}

		$this->db->begin();

		$sqlQueries = array(
			"INSERT IGNORE INTO ".MAIN_DB_PREFIX."user_rights (entity, fk_user, fk_id)"
				." SELECT entity, fk_user, ".((int) $newPermissionId)." FROM ".MAIN_DB_PREFIX."user_rights"
				." WHERE entity = ".((int) $entity)." AND fk_id = ".((int) $oldPermissionId),
			"INSERT IGNORE INTO ".MAIN_DB_PREFIX."usergroup_rights (entity, fk_usergroup, fk_id)"
				." SELECT entity, fk_usergroup, ".((int) $newPermissionId)." FROM ".MAIN_DB_PREFIX."usergroup_rights"
				." WHERE entity = ".((int) $entity)." AND fk_id = ".((int) $oldPermissionId),
			"DELETE FROM ".MAIN_DB_PREFIX."user_rights WHERE entity = ".((int) $entity)." AND fk_id = ".((int) $oldPermissionId),
			"DELETE FROM ".MAIN_DB_PREFIX."usergroup_rights WHERE entity = ".((int) $entity)." AND fk_id = ".((int) $oldPermissionId),
			"DELETE FROM ".MAIN_DB_PREFIX."rights_def WHERE entity = ".((int) $entity)." AND id = ".((int) $oldPermissionId)." AND module = 'lmdb'",
		);

		foreach ($sqlQueries as $sql) {
			if (!$this->db->query($sql)) {
				$this->error = $this->db->lasterror();
				$this->db->rollback();
				return 0;
			}
		}

		$this->db->commit();
		return 1;
	}
}
