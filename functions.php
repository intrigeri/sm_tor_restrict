<?php

define(TORDNSEL_BASE, 'ip-port.exitlist.torproject.org');

function reverse_ip($ip) {
    if (!ereg('([0-9]+)\.([0-9]+)\.([0-9]+)\.([0-9]+)',
              $ip, $regs)) {
        return FALSE;
    }
    return "$regs[4].$regs[3].$regs[2].$regs[1]";
}

function tor_restrict_login_before_do() {
    global $login_username;

    sq_change_text_domain('tor_restrict');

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
        logout_error(_('Use Tor to access this mailbox.'));
        die();
    }

    sq_change_text_domain('squirrelmail');
}

?>
