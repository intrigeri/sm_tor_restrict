<?php

if (!defined('SM_PATH')) {
    define('SM_PATH', '../../');
}

if (file_exists('../../include/init.php')) {
    require('../../include/init.php');
} else {
    require_once(SM_PATH . 'include/validate.php');
}
include_once(SM_PATH . 'plugins/tor_restrict/functions.php');
if (file_exists(SM_PATH . 'plugins/tor_restrict/config.php')) {
    include_once(SM_PATH . 'plugins/tor_restrict/config.php');
}

global $color;
displayPageHeader($color, 'None');

sq_change_text_domain('tor_restrict');

global $plugins;
if (!in_array('tor_restrict', $plugins)) {
    die('<code>tor_restrict</code> is disabled.');
}

global $data_dir, $username, $tor_restrict_mode;

if ($tor_restrict_mode != 'force_on' && isset($_POST) && isset($_POST['submit'])) {
    if (isset($_POST['tor_restrict_enabled']) && $_POST['tor_restrict_enabled'] == 'true') {
        $tor_restrict_enabled = true;
    } else {
        $tor_restrict_enabled = false;
    }
    setPref($data_dir, $username, 'tor_restrict_enabled', $tor_restrict_enabled);
}

$tor_restrict_enabled = is_restriction_enabled($username);

?>
<div style="margin: auto; width: 50%; background: white; border: black solid 1px; text-align: center;">
  <?php if (connected_from_tor()): ?>
    <span color="green"><?php echo _('You are currently connected through Tor.'); ?></span>
  <?php else: ?>
    <span color="red"><?php echo _('You are currently <strong>not</strong> connected through Tor.'); ?></span>
  <?php endif; ?>
</div>
<?php if ($tor_restrict_mode == 'force_on'): ?>
  <div>
    <?php echo _('Using Tor is mandatory to access mailboxes on this server.'); ?>
  </div>
<?php else: ?>
  <form method="post" action="<?php echo $PHP_SELF; ?>">
    <div>
      <input type="checkbox" id="tor_restrict_enabled" name="tor_restrict_enabled" value="true"
             <?php echo ($tor_restrict_enabled) ? 'checked=checked' : '' ?> />
      <label for="tor_restrict_enabled"><?php echo _('Restrict access from Tor only'); ?></label>
    </div>
    <div>
      <input type="submit" name="submit" value="<?php echo _('Save'); ?>" />
    </div>
  </form>
<?php endif; ?>
