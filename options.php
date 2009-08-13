<?php

/**
 * options.php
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

if (file_exists(SM_PATH . 'include/init.php')) {
    require(SM_PATH . 'include/init.php');
} else {
    require_once(SM_PATH . 'include/validate.php');
}
include_once(SM_PATH . 'functions/page_header.php');
include_once(SM_PATH . 'plugins/tor_restrict/functions.php');
if (file_exists(SM_PATH . 'plugins/tor_restrict/config.php')) {
    include_once(SM_PATH . 'plugins/tor_restrict/config.php');
}

global $color;
displayPageHeader($color, 'None');

sq_change_text_domain('tor_restrict', SM_PATH . 'plugins/tor_restrict/locale');

global $plugins;
if (!in_array('tor_restrict', $plugins)) {
    die('<code>tor_restrict</code> is disabled.');
}

global $data_dir, $username, $tor_restrict_mode;

if ($tor_restrict_mode != 'force_on' && isset($_POST) && isset($_POST['tor_restrict_submit'])) {
    if (isset($_POST['tor_restrict_enabled']) && $_POST['tor_restrict_enabled'] == 'true') {
        $tor_restrict_enabled = 1;
    } else {
        $tor_restrict_enabled = 0;
    }
    setPref($data_dir, $username, 'tor_restrict_enabled', $tor_restrict_enabled);
}

$tor_restrict_enabled = is_restriction_enabled($username);

echo html_tag('table', '', 'center', $color[0], 'width="95%" cellpadding="1" cellspacing="0" border="0"') . "\n" .
       html_tag('tr') . "\n" .
         html_tag('td', '', 'center') .
           '<b>' . _("Options") . ' - ' . _("Tor restriction") . "</b><br />\n" .
           html_tag('table', '', '', '', 'width="100%" cellpadding="5" cellspacing="0" border="0"') . "\n" .
             html_tag('tr') . "\n" .
               html_tag('td', '', 'left', $color[4]) . "<br />\n";
echo html_tag('p', connected_from_tor() ?
                     _('You are currently connected through Tor.') :
                     _('You are currently <strong>not</strong> connected through Tor.'),
              'center', $color[9]);
echo '</td></tr>';
echo html_tag('tr') .
       html_tag('td', '', 'center', $color[4]) . "\n" . '<hr style="width: 25%; height: 1px;" />' . "\n";
if ($tor_restrict_mode == 'force_on') {
    echo html_tag('p', _('Using Tor is mandatory to access mailboxes on this server.'));
} else {
  echo '<form method="post" action="' . $PHP_SELF . '">' . "\n";
  echo html_tag('table', '', '', '', 'width="100%" cellpadding="5" cellspacing="0" border="0"') . "\n";
  echo html_tag('tr') .
         html_tag('td',
           html_tag('label', _('Restrict access from Tor only:'), '', '', 'for="tor_restrict_enabled"'),
           'right', '', 'nowrap width="49%"') .
         html_tag('td', '', 'left') .
           '<input type="checkbox" id="tor_restrict_enabled" name="tor_restrict_enabled" value="true"' .
           ($tor_restrict_enabled ? 'checked=checked' : '') . '/>';
  echo '</td></tr>' . "\n";
  echo html_tag('tr') .
         html_tag('td', '&nbsp;') .
         html_tag('td', '<input type="submit" value="' . _("Submit") . '" name="tor_restrict_submit" />',
        'left') . "\n";
  echo '</tr></table></form>' . "\n";
}
?>
</td></tr></table></td></tr></table></body></html>
