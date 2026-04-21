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
class TableAtelProduct extends JTable
{
	/** @var int Primary key */
	var $id					= null;
	/** @var int */
	var $product_no			= null;
	/** @var string */
	var $model_no			= null;
	/** @var string */
	var $product_name		= null;
	/** @var string */
	var $warranty			= 0;
	/** @var string */
	var $is_previous3years	= 0;

	/**
	 * @param database A database connector object
	 */
	function __construct( &$db ) {
		parent::__construct( '#__at_products', 'id', $db );
	}

	/**
	 * Get Item Products Function
	 *
	 * @access public
	 * @return boolean
	 * @see JTable::getItems()
	 * @since 1.5
	 */
	function getItems() {
		
		$db =& $this->getDBO();
		
		$query = 'SELECT * '
				. ' FROM '.$this->_tbl;
		
			$db->setQuery( $query );
	        $rows = $db->loadObjectList();

		return $rows;
		
	}
	/**
	 * Check Product No. function
	 *
	 * @access public
	 * @return boolean
	 * @see JTable::checkProductNo()
	 * @since 1.5
	 */
	function checkRow($product_no, $model_no = '')
	{
		$db =& $this->getDBO();
		
		$addition = '';
		
		if($model_no) {
			$addition .= ' AND model_no = '. $db->Quote($model_no, false);
		}
		
		$query = 'SELECT * '
				. ' FROM '.$this->_tbl
				. ' WHERE product_no = '.$db->Quote($product_no,false)
				. $addition;
		
			$db->setQuery( $query );
	        $row = $db->loadObject();

		return $row;
	}
	
}
