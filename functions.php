<?php

/**
 * functions.php
 *
 * Tor restrict SquirrelMail plugin
 * Copyright © 2009 sm_tor_restrict coding crew -- Property is theft
 *
 * Licensed under the GNU GPL. For full terms see the file COPYING.
 *
 */

if (!defined('SM_PATH')) {
    define('SM_PATH', '../../');
}
require_once(SM_PATH . 'functions/prefs.php');
if (file_exists(SM_PATH . 'plugins/tor_restrict/config.php')) {
    include_once(SM_PATH . 'plugins/tor_restrict/config.php');
}

define('TORDNSEL_BASE', 'ip-port.exitlist.torproject.org');

function reverse_ip($ip) {
    if (!ereg('([0-9]+)\.([0-9]+)\.([0-9]+)\.([0-9]+)',
              $ip, $regs)) {
        return FALSE;
    }
    return "$regs[4].$regs[3].$regs[2].$regs[1]";
}

function connected_from_tor() {
    if (!sqgetGlobalVar('REMOTE_ADDR', $remote_addr, SQ_SERVER)) {
        logout_error(_('Unable to establish remote connection address.'));
        die();
    }

    if (!sqgetGlobalVar('SERVER_ADDR', $server_addr, SQ_SERVER)) {
        logout_error(_('Unable to establish server address.'));
        die();
    }

    if (!sqgetGlobalVar('SERVER_PORT', $server_port, SQ_SERVER)) {
        logout_error(_('Unable to establish server port.'));
        die();
    }

    if (FALSE === ($server_reversed = reverse_ip($server_addr))) {
        logout_error(_('Unable to parse server address.'));
        die();
    }
    if (FALSE === ($remote_reversed = reverse_ip($remote_addr))) {
        logout_error(_('Unable to parse remote address.'));
        die();
    }

    $dnsbl_query = sprintf('%s.%s.%s.%s',
                          $remote_reversed, $server_port, $server_reversed,
                          TORDNSEL_BASE);
    if ("127.0.0.2" != gethostbyname($dnsbl_query)) {
        return FALSE;
    }
    return TRUE;
}

function is_restriction_enabled($username) {
    global $data_dir, $tor_restrict_mode;

    if ($tor_restrict_mode == 'force_on') {
        return TRUE;
    }
    $tor_restrict_enabled = getPref($data_dir, $username, 'tor_restrict_enabled', 'unset');
    if ($tor_restrict_enabled == 'unset') {
        return $tor_restrict_mode == 'opt_out';
    }
    return $tor_restrict_enabled != '0' ? TRUE : FALSE;
}

function tor_restrict_login_before_do() {
    global $login_username;

    sq_change_text_domain('tor_restrict', SM_PATH . 'plugins/tor_restrict/locale');

    if (is_restriction_enabled($login_username) && !connected_from_tor()) {
        logout_error('<div style="width: 50%; margin: auto; text-align: left;">' .
		     _('You must use Tor to access this mailbox.<br />' .
		       'If you think you already are connected through Tor:' .
		       '<ul>' .
		       '<li>either the detection procedure is inaccurate: switch to a new Tor circuit/identity and try again;</li>' .
		       '<li>or your computer setup is wrong and you really are <strong>not</strong> using Tor; please check your configuration before trying again.</li>' .
		       '</ul>'
		       ) .
		     '</div>'
		     );
        die();
    }

    sq_change_text_domain('squirrelmail');
}

function tor_restrict_optpage_register_block_do() {
    global $optpage_blocks;

    sq_change_text_domain('tor_restrict', SM_PATH . 'plugins/tor_restrict/locale');

    $optpage_blocks[] = array(
        'name' => _('Tor restriction'),
        'url' => sqm_baseuri() . 'plugins/tor_restrict/options.php',
        'desc' => _('Enforce the use of Tor in order to access your mailbox.'),
        'js' => FALSE
    );

    sq_change_text_domain('squirrelmail');
}

?>
