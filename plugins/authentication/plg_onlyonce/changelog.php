<?php

// Only Once! authentication plugin for Joomla 1.5
// (C)2010-2014 INNATO BV - www.innato.nl
// @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
// **************************************************************************
// A plugin that prevents multiple log-ins by registered users
// Released under the GNU/GPLv3 License. See LICENSE.txt
// **************************************************************************

// no direct access
defined( '_JEXEC' ) or die( 'Restricted access' );
?>

Copyright and disclaimer
------------------------
This application is open source software released under the GPL. It is provided 'as-is' without warranty and without support. All liabilities related to the use of this product are denied.

Change log
----------
This is a non-exhaustive changelog for Only Once! plugin for Joomla! 1.5.

-------------------- v1.4.2 [25-Sep-2014] ------------------
*	Improved cookie management

-------------------- v1.4.1.0 [28-Dec-2013] ------------------
*	User plug-in: bugfix.

-------------------- v1.4.0.0 [12-Nov-2013] ------------------
*	User plug-in: bugfix strict mode option with standard Joomla! 'remember me' function.

-------------------- v1.3.3.1 [18-Oct-2013] ------------------
*	Corrected wrongly placed folder in ZIP after documentation reformat in Jul-2013 (issued under v1.3.3)

-------------------- v1.3.3 [24-May-2011] ------------------
*	Protected against specific low probability multiple log-in attempt

-------------------- v1.3.2 [07-Feb-2011] ------------------
*	Changed cookie handling to avoid interference by some other apps.

-------------------- v1.3.1 [05-Feb-2011] ------------------
*	Added 'strict mode' parameter to authentication plug-in.

-------------------- v1.3.0 [30-Jan-2011] ------------------
*	Bugfix. Browser could get into infinite loop when 'remember me' log-in option was used.

-------------------- v1.2.1 [07-Jan-2011] ------------------
*	Redirect bugfix

-------------------- v1.2.0 [05-Dec-2010] ------------------
*	Options (parameters) to allow multiple log-ins for groups and users moved to premium version.

-------------------- v1.1.1 [30-Oct-2010] non-essential update ------------------
*	Added german translation by PartMaster GmbH - www.partmaster.de

-------------------- v1.1.0 [14-may-2010] ------------------
*	Added separate user logout plugin, as part of installation, to properly end sessions for users that had multiple sessions at the same work station, i.e. those users that have closed the browser window without logging off, but finally logout at the frontend.
*	Message for blocked second login now showing correct countdown waiting time, i.e. relative to most recent active session.

-------------------- v1.0.2 [11-mar-2010] ------------------
*	When registered users end their session by not signing off properly but by simply closing the browser, they would not be allowed to log in again from the same station before the earlier session had expired. Now they are allowed to log in again from the same station. Cookies must be enabled.
*	Minor change in Dutch language file.

-------------------- v1.0.1 [23-Feb-2010] ------------------
*	First release.
