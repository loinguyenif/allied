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
class TableAtelUsers extends JTable
{
	/** @var int Primary key */
	var $id					= null;
	/** @var string */
	var $name		= null;
	/** @var string */
	var $username		= null;
	/** @var string */
	var $email		= null;
	/** @var string */
	var $customer_id		= null;
	/** @var string */
	var $contact_name		= null;
	
	var $created_date 		=	null;
	/**
	 * @param database A database connector object
	 */
	function __construct( &$db ) {
		parent::__construct( '#__users', 'id', $db );
	}

	/**
	 * Get Item Products Function
	 *
	 * @access public
	 * @return boolean
	 * @see JTable::getItems()
	 * @since 1.5
	 */
	function getItemByCustomerId($customer_id = '') {
		
		$db =& $this->getDBO();
		
		$query = 'SELECT * '
				. ' FROM '.$this->_tbl
				.	' WHERE customer_id = '. $db->Quote($customer_id, false);
		
			$db->setQuery( $query );
	    $row = $db->loadObject();

		return $row;
		
	}
	
}
