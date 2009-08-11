<?php

if (!defined(SM_PATH)) {
    define('SM_PATH', '../../');
}
include_once(SM_PATH . 'include/validate.php');

global $color;
displayPageHeader($color, 'None');

global $plugins;
if (!in_array('tor_restrict', $plugins)) {
    die('<code>tor_restrict</code> is disabled.');
}

global $data_dir, $username;

if (isset($_POST) && isset($_POST['submit'])) {
    if (isset($_POST['tor_restrict_enabled']) && $_POST['tor_restrict_enabled'] == 'true') {
        $tor_restrict_enabled = true;
    } else {
        $tor_restrict_enabled = false;
    }
    setPref($data_dir, $username, 'tor_restrict_enabled', $tor_restrict_enabled);
}

$tor_restrict_enabled = getPref($data_dir, $username, 'tor_restrict_enabled');

?>
<form method="post" action="<?php echo $PHP_SELF ?>">
  <div>
    <input type="checkbox" id="tor_restrict_enabled" name="tor_restrict_enabled" value="true"
           <?php echo ($tor_restrict_enabled) ? 'checked=checked' : '' ?> />
    <label for="tor_restrict_enabled"><?php echo _('Restrict access from Tor only') ?></label>
  </div>
  <div>
    <input type="submit" name="submit" value="<?php echo _('Save') ?>" />
  </div>
</form>
<?php
?>
