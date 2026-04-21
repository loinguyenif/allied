<?php
/**
* @version		$Id: newsfeed.php 14401 2010-01-26 14:10:00Z louis $
* @package		Joomla
* @subpackage	Newsfeeds
* @copyright	Copyright (C) 2005 - 2010 Open Source Matters. All rights reserved.
* @license		GNU/GPL, see LICENSE.php
* Joomla! is free software. This version may have been modified pursuant
* to the GNU General Public License, and as distributed it includes or
* is derivative of works licensed under the GNU General Public License or
* other free or open source software licenses.
* See COPYRIGHT.php for copyright notices and details.
*/

// Check to ensure this file is included in Joomla!
defined('_JEXEC') or die( 'Restricted access' );

/**
* @package		Joomla
* @subpackage	Newsfeeds
*/
class TableAtelEndUser extends JTable
{
	/** @var int Primary key */
	var $id								= null;
	/** @var varchar */
	var $customer_id 			= null;
	/** @var varchar */
	var $username 				= null;
	/** @var varchar */
	var $code 						= null;
	/** @var varchar */
	var $ship_enduser_id 	= null;
	/** @var varchar */
	var $ship_name 				= null;
	/** @var varchar */
	var $ship_address1 		= null;
	/** @var varchar */
	var $ship_address2 		= null;
	/** @var varchar */
	var $ship_address3 		= null;
	/** @var varchar */
	var $ship_zip 				= null;
	/** @var varchar */
	var $ship_city 				= null;
	/** @var varchar */
	var $ship_country 		= null;
	/** @var varchar */
	var $ship_telephone 	= null;
	/** @var varchar */
	var $ship_fax 				= null;
	/** @var varchar */
	var $ship_email 			= null;
	/** @var varchar */
	var $contact_name 		= null;
	/** @var varchar */
	var $contact_telephone 		= null;
	/** @var varchar */
	var $contact_mobile 		= null;
	/** @var varchar */
	var $contact_fax 		= null;
	/** @var varchar */
	var $contact_email 		= null;

	/**
	 * @param database A database connector object
	 */
	function __construct( &$db ) {
		parent::__construct( '#__at_endusers', 'id', $db );
	}

	/**
	 * Get Item Products Function
	 *
	 * @access public
	 * @return boolean
	 * @see JTable::getItems()
	 * @since 1.5
	 */
	/*function getItems($order = '') {
		
		$db =& $this->getDBO();
		
		$query = 'SELECT * '
				. ' FROM '.$this->_tbl
				. ' ORDER BY '.(($order)?$order: ' country ASC ');
		
			$db->setQuery( $query );
	        $rows = $db->loadObjectList();

		return $rows;
		
	}*/
	
	/**
	 * Check Row function
	 *
	 * @access public
	 * @return boolean
	 * @see JTable::checkRow()
	 * @since 1.5
	 */
	function checkRow($country_name)
	{
		$db =& $this->getDBO();
		
		$query = 'SELECT * '
				. ' FROM '.$this->_tbl
				. ' WHERE LOWER(country) = '.$db->Quote(strtolower($country_name),false)
				. $addition;
		
			$db->setQuery( $query );
	        $row = $db->loadObject();

		return $row;
	}
}
