<?php

/**
 * setup.php
 *
 * Tor restrict SquirrelMail plugin
 * Copyright © 2009 sm_tor_restrict coding crew -- Property is theft
 *
 * Licensed under the GNU GPL. For full terms see the file COPYING.
 *
 */

function squirrelmail_plugin_init_tor_restrict() {
    global $squirrelmail_plugin_hooks;

    $squirrelmail_plugin_hooks['login_before']['tor_restrict'] = 'tor_restrict_login_before';
    $squirrelmail_plugin_hooks['optpage_register_block']['tor_restrict'] = 'tor_restrict_optpage_register_block';
}

function tor_restrict_login_before() {
    if (defined('SM_PATH')) {
        include_once(SM_PATH . 'plugins/tor_restrict/functions.php');
    } else {
        include_once('../plugins/tor_restrict/functions.php');
    }
    tor_restrict_login_before_do();
}

function tor_restrict_optpage_register_block() {
    if (defined('SM_PATH')) {
        include_once(SM_PATH . 'plugins/tor_restrict/functions.php');
    } else {
        include_once('../plugins/tor_restrict/functions.php');
    }
    tor_restrict_optpage_register_block_do();
}

function tor_restrict_info() {
    return array(
                  'english_name' => 'Tor restrict',
                  'version' => '0.9.1',
                  'requires_configuration' => 0,
                  'summary' => 'Restrict access to selected mailboxes to clients connecting through the Tor network'
	        );
}

?>
