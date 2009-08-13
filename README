Tor restrict SquirrelMail plugin
================================

This plugin can restrict access to selected mailboxes to clients
connecting through the Tor network (https://www.torproject.org).

Configuration
-------------

Copy the config.php.sample file to config.php and edit it.

The tor_restrict plugin operation mode will be controlled by the
`$tor_restrict_mode` setting value, in config.php:

- "opt_in" (default): the Tor restriction is disabled by default;
  users can voluntarily choose to enable it for their mailbox.
- "opt_out": the Tor restriction is enabled by default; users
  can voluntarily choose to disable it for their mailbox.
- "force_on": the Tor restriction is enabled for every mailbox; users
  are not given any control over it. Instead of using this mode,
  setting-up a Tor hidden service is probably a better option. See
  https://www.torproject.org/docs/tor-hidden-service.html for more
  details on how to do so.

Contributing
------------

Source is maintained using Git. In order to get a copy of the repository,
please issue:

  $ git clone git://git.immerda.ch/sm_tor_restrict.git

Changes
-------

The version number can be read in the `version` file.

For further details, please have a look at the history in source repository.
Using a web browser, it can be seen by visiting:

  http://git.immerda.ch/?p=sm_tor_restrict.git;a=shortlog

License
-------

This plugin is released under the GNU General Public License (see the
file COPYING for details) v2 or greater.

Copyright © 2009 sm_tor_restrict crew -- Property is theft
