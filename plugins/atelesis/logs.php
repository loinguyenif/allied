<?php
/**
* @version		$Id: sef.php 14401 2010-01-26 14:10:00Z louis $
* @package		Joomla
* @copyright	Copyright (C) 2005 - 2010 Open Source Matters. All rights reserved.
* @license		GNU/GPL, see LICENSE.php
* Joomla! is free software. This version may have been modified pursuant
* to the GNU General Public License, and as distributed it includes or
* is derivative of works licensed under the GNU General Public License or
* other free or open source software licenses.
* See COPYRIGHT.php for copyright notices and details.
*/

// no direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

jimport( 'joomla.plugin.plugin');

/**
* Joomla! SEF Plugin
*
* @package 		Joomla
* @subpackage	System
*/
class plgAtelesisLogs extends JPlugin
{
	/**
	 * Constructor
	 *
	 * For php4 compatability we must not use the __constructor as a constructor for plugins
	 * because func_get_args ( void ) returns a copy of all passed arguments NOT references.
	 * This causes problems with cross-referencing necessary for the observer design pattern.
	 *
	 * @param	object		$subject The object to observe
	  * @param 	array  		$config  An array that holds the plugin configuration
	 * @since	1.0
	 */
	function plgAtelesisLogs(&$subject, $config)  {
		parent::__construct($subject, $config);
	}

	/**
     * Params for Every Action inside Atelesis Administrator
     */
	function onAfterAction($dataObj, $old_data = '', $new_data = '' )
	{
		$app =& JFactory::getApplication();
		$db		=	JFactory::getDBO();
		
		$section 				= $db->Quote($dataObj->section,false);
		$action_type 		= $db->Quote($dataObj->action_type, false);
		$action_by 			= $db->Quote($dataObj->action_by,false);
		$action_remarks = $db->Quote($dataObj->action_remarks,false);
		$which_id				=	$db->Quote($dataObj->id, false);
		
		$before_update	=	$db->Quote($old_data, false);
		$after_update		=	$db->Quote($new_data, false);
		
		$query = " INSERT INTO #__at_logs(section, action_type, action_by, which_id, remarks, before_update, after_update) VALUES (".$section.",".$action_type.",".$action_by.",".$which_id.",".$action_remarks.", ".$before_update.",".$after_update.");";

			$db->setQuery($query);
			$db->query();
			
		return true;
	}
}
