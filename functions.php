<?php

define(TORDNSEL_BASE, 'ip-port.exitlist.torproject.org');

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
        logout_error(_('Unable to establish server address.'));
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

function tor_restrict_login_before_do() {
    global $login_username;

    sq_change_text_domain('tor_restrict');

    if (!connected_from_tor()) {
        logout_error(_('Use Tor to access this mailbox.'));
        die();
    }

    sq_change_text_domain('squirrelmail');
}

function tor_restrict_optpage_register_block_do() {
    global $optpage_blocks;

    sq_change_text_domain('tor_restrict');

    $optpage_blocks[] = array(
        'name' => _('Tor restriction'),
        'url' => sqm_baseuri() . 'plugins/tor_restrict/options.php',
        'desc' => _('Enforce the use Tor in order to access your mailbox.'),
        'js' => FALSE
    );

    sq_change_text_domain('squirrelmail');
}

?>
