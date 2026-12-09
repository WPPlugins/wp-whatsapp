<?php
namespace NTA_WhatsApp;

defined( 'ABSPATH' ) || exit;
class Plugin {
	protected static $instance = null;

	public static function getInstance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	private function __construct() {
	}

	public static function activate() {
		$currentVersion = get_option( 'njt_wa_version' );
		if ( version_compare( NTA_WHATSAPP_VERSION, $currentVersion, '>' ) ) {
			update_option( 'njt_wa_version', NTA_WHATSAPP_VERSION );
		}

		// Add capability for administrator
		$role = get_role( 'administrator' );
		if ( $role ) {
			$role->add_cap( 'nta_wa_manage' );
		}
	}

	public static function deactivate() {
	}
}
