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
class TableAtelWarrantyItem extends JTable
{
	/** @var int Primary key */
	var $id						= null;
	/** @var int */
	var $warranty_id			= null;
	/** @var string */
	var $customer_id			= null;
	/** @var string */
	var $product_id				= null;
	/** @var int */
	var $serial_no				= null;
	/** @var int */
	var $serial_no_2			= null;
	/** @var int */
	var $replacement_pn		= null;
	/** @var string */
	var $po_no					= null;
	/** @var string */
	var $so_no					= null;
	/** @var string */
	var $invoice_no				= null;
	/** @var string */
	var $purchase_date			= null;
	/** @var int */
	var $comments				= null;
	/** @var string */
	var $expired_date			= null;
	/** @var string */
	var $expired_date_manual			= null;
	/** @var int */
	var $extended_warranty		= null;
	/** @var string */
	var $extended_expired_date	= null;
 	
	/**
	 * @param database A database connector object
	 */
	function __construct( &$db ) {
		parent::__construct( '#__at_warranty_items', 'id', $db );
	}
	
	/**
	 * Check Row function
	 *
	 * @access public
	 * @return boolean
	 * @see JTable::checkRow()
	 * @since 1.5
	 */
	function getIdFromRMAImportCSV($customer_id, $product_id)
	{
		$db =& $this->getDBO();
		
		$query = 'SELECT id '
				. ' FROM '.$this->_tbl
				. ' WHERE customer_id = '.$db->Quote($customer_id,false)
				. ' AND product_id = '.$db->Quote($product_id,false);
		
			$db->setQuery( $query );
	    $row = $db->loadObject(); // get first item

		return $row;
	}
}
