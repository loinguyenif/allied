<?php
// Only Once! 1.3.3 authentication plugin for Joomla! 1.5
// $Id: onlyonce.php 25-09-2014 00:00Z robj $
// (C)2010-2014 INNATO BV - www.innato.nl
// @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
// **************************************************************************
// A plugin that prevents multiple log-ins of the same user
// Released under the GNU/GPL License. See LICENSE.txt
// **************************************************************************


// Check to ensure this file is included in Joomla!
defined('_JEXEC') or die( 'Restricted access' );

jimport( 'joomla.plugin.plugin' );

class plgAuthenticationOnlyOnce extends JPlugin
{
	function plgAuthenticationOnlyOnce(& $subject, $config) {
		parent::__construct($subject, $config);
	}

	function onAuthenticate( $credentials, $options, &$response )
	{
		jimport('joomla.user.helper');


		// Get the right language if it exists. If not, defaults to english.
		$lang =& JFactory::getLanguage();
		$langTag = substr($lang->getTag(),0,2);
		
		// force language - for testing
		// $langTag = 'en';

		if (file_exists(JPATH_SITE.'/plugins/authentication/plg_onlyonce/language/' . $langTag . '.php'))
		{
			include_once(JPATH_SITE.'/plugins/authentication/plg_onlyonce/language/' . $langTag . '.php');

		}
		else
		{
			include_once(JPATH_SITE.'/plugins/authentication/plg_onlyonce/language/en.php');
		}
		// Joomla does not like blank passwords
		if (empty($credentials['password']))
		{
			$response->status = JAUTHENTICATE_STATUS_FAILURE;
			$response->error_message = 'Empty password not allowed';
			return false;
		}

		// Initialize variables
		$conditions = '';

		// Get Plugin info
		$pluginparams = $this->params;
		
		// Get a database object
		$db =& JFactory::getDBO();

		$query = 'SELECT `id`, `password`, `gid`'
			. ' FROM `#__users`'
			. ' WHERE username=' . $db->Quote( $credentials['username'] )
			;
		$db->setQuery( $query );
		$result = $db->loadObject();

		if($result)
		{
			$parts	= explode( ':', $result->password );
			$crypt	= $parts[0];
			$salt	= @$parts[1];
			$testcrypt = JUserHelper::getCryptedPassword($credentials['password'], $salt);

			if ($crypt == $testcrypt) {
				$user = JUser::getInstance($result->id); // Bring this in line with the rest of the system
				$response->email = $user->email;
				$response->fullname = $user->name;
				$response->status = JAUTHENTICATE_STATUS_SUCCESS;
				$response->error_message = '';

				// set default referer if not defined yet - this avoids errors when redirecting
				if ( isset($_SERVER['HTTP_REFERER']) ) {
					$redirect_to_referrer_url = $_SERVER['HTTP_REFERER'];
				}
				else {
					$redirect_to_referrer_url = JURI::root();
				}

				// see whether user has already logged in, maybe from another work station
				$query = "SELECT username, time FROM #__session";
				$query .= " WHERE 1=1";
				$query .= " AND userid=" . $user->id;
				$query .= " ORDER BY time ASC";
				$db->setQuery( $query );
				$session_result = $db->loadObject();
		

				// do login cookie maintenance if no other sessions active
				if ( !$session_result && isset($_COOKIE[JUtility::getHash('PLG_ONLY_ONCE_PLUGIN'.$user->username)]) ) {
					setcookie(JUtility::getHash('PLG_ONLY_ONCE_PLUGIN'.$user->username), 0, 1, $cookie_path, $cookie_domain);
					// to make sure the cookie variable is emptied
					unset($_COOKIE[JUtility::getHash('PLG_ONLY_ONCE_PLUGIN'.$user->username)]);
				}

				// get the configured session lifetime in minutes
				global $mainframe;
				$config =& JFactory::getConfig();
				$session_lifetime = ( $config->getValue('lifetime') );
				$strict_mode = $pluginparams->get( 'strict_mode');
					
				if ($session_result && ($strict_mode || !isset($_COOKIE[JUtility::getHash('PLG_ONLY_ONCE_PLUGIN'.$user->username)]))) {	// user is already logged in, and has not ended previous session by just closing browser, i.e. without logging off. When cookie is set, below code section is skipped. When strict_mode is set, user is not allowed multiple log-in from same work station.
				
					if ($user->gid !== "25") {	// exclude super admin gid 25
						
						// The Joomla! 'remember me' option and some applications store user
						// credentials in a persistent cookie, even if the application parameters
						// have been set not to use 'remember me'.
						// If Only Once! forces a log-out, this cookie leads to browser getting
						// into a loop, trying to re-establish earlier session but not allowed
						// by Only Once! etc etc.
						// So we need to make sure the 'remember me' cookie is deleted.
						// In J1.5.22 the cookie is set in
						//        /libraries/joomla/application/application.php  line 565
						if(isset($_COOKIE[JUtility::getHash('JLOGIN_REMEMBER')])) {
							
							// decided not to save this cookie into a temp cookie before
							// deleting it, because it leads to confusing/unpredictable
							// shopping cart contents when switching betweens work stations.

							// delete the 'remember me' cookie
							setcookie(JUtility::getHash('JLOGIN_REMEMBER'), 0, 1, '/');
						}

						// calculate minutes left for session
						$time_to_auto_logout = $session_lifetime - (int)((time() - $session_result->time)/60);
						
						// zero or negative no of minutes is weird - happens sometimes when cookie
						// appears not deleted yet
						if($time_to_auto_logout <= 0) {
							$time_to_auto_logout = 1;
						}
						
						$warning_msg = OO_CANNOT_LOGIN_1.$time_to_auto_logout;
						if($time_to_auto_logout == 1) {
							$warning_msg = $warning_msg.OO_MINUTE.OO_CANNOT_LOGIN_2;
						}
						else {
							$warning_msg = $warning_msg.OO_MINUTES.OO_CANNOT_LOGIN_2;
						}
						
						// ifoundries
						$warning_msg = 'Simultaneous or multiple logins with the same Username are not allowed.<br /> Kindly Logout from other session, or Login with another Username. <br />For assistance, please email to \'<a href="mailto:RMA@alliedtelesis.com.sg">RMA@alliedtelesis.com.sg</a>\'.';
						
						
						JError::raiseWarning('SOME_ERROR_CODE', JText::_($warning_msg));

						// user is not being logged on. redirect
						$mainframe->redirect($redirect_to_referrer_url);
					}
					else {
						// user is allowed in
						// always set this cookie.
						// if there is no cookie yet, then value this one 1, else 2
						if ( !isset($_COOKIE[JUtility::getHash('PLG_ONLY_ONCE_PLUGIN'.$user->username)]) ) {
							$cookie_value = 1;
						}
						else {
							$cookie_value = 2;
						}
						// ifoundries
						//setcookie(JUtility::getHash('PLG_ONLY_ONCE_PLUGIN'.$user->username), $cookie_value, time()+$session_lifetime*60, '/');
						setcookie(JUtility::getHash('PLG_ONLY_ONCE_PLUGIN'.$user->username), $cookie_value, time()+$session_lifetime*60*10000, '/');
					}
				}
				else {	// user is not already logged in or has ended previous session by just closing browser, i.e. without logging off. Therefore user is allowed to log in.
					// set cookie to log start session for this station
					// this cookie facilitiates detection that user is trying multiple logins from the same station. For example if user ends session by browser closure instead of formally logging out, user should be allowed consequent login from the same station.
					// if there is no cookie yet, then value this one 1, else 2
					if ( !isset($_COOKIE[JUtility::getHash('PLG_ONLY_ONCE_PLUGIN'.$user->username)]) ) {
						$cookie_value = 1;
					}
					else {
						$cookie_value = 2;
					}
					// ifoundries
					//setcookie(JUtility::getHash('PLG_ONLY_ONCE_PLUGIN'.$user->username), $cookie_value, time()+$session_lifetime*60, '/');
					setcookie(JUtility::getHash('PLG_ONLY_ONCE_PLUGIN'.$user->username), $cookie_value, time()+$session_lifetime*60*10000, '/'); // make it longer than before
					
					// if 'remember me' cookie has been set, we would like to reduce its
					// lifetime because J15 default is one year. This is not possible
					// in this authent procedure as the cookie is set later.
				}

			} else {
				$response->status = JAUTHENTICATE_STATUS_FAILURE;
				$response->error_message = 'Invalid password';
			}
		}
		else
		{
			$response->status = JAUTHENTICATE_STATUS_FAILURE;
			$response->error_message = 'User does not exist';
		}
	}
}