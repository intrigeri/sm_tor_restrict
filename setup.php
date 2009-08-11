<?php

function squirrelmail_plugin_init_tor_restrict() {
    global $squirrelmail_plugin_hooks;
    
    $squirrelmail_plugin_hooks['login_before']['tor_restrict'] = 'tor_restrict_login_before';
}

function tor_restrict_login_before() {
    if (defined('SM_PATH')) {
        include_once(SM_PATH . 'plugins/tor_restrict/functions.php');
    } else {
        include_once('../plugins/tor_restrict/functions.php');
    }
    tor_restrict_login_before_do();
}

?>
