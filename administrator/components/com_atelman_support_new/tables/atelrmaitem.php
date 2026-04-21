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
class TableAtelRMAItem extends JTable
{
	/** @var int Primary key */
	var $id					= null;
	/** @var int */
	var $rma_request_id		= null;
	/** @var string */
	var $rmacode			= null;
	/** @var string */
	var $warranty_item_id	= null;
	/** @var string */
	var $is_import_csv	= null;
	/** @var string */
	var $customer_id	= null;
	/** @var string */
	var $requested_sn	= null;
	/** @var string */
	var $replacement_pn	= null;
	/** @var string */
	var $replacement_sn	= null;
	/** @var string */
	var $product_id	= null;
	/** @var string */
	var $warranty_status	= null;
	/** @var string */
	var $description		= null;
	/** @var string */
	var $status				= 'open';
	/** @var int */
	var $shipping_duration		= null;
	/** @var string */
	var $invoice_no				=	null;
	/** @var string */
	var $remarks				= null;
	/** @var string */
	var $replacement_date				= null;
	/** @var string */
	var $rma_assigned_date				= null;
	/** @var string */
	var $received_date				= null;
	/** @var string */
	var $shipped_date				= null;
	/** @var string */
	var $closed_date				= null;
	/** @var string */
	var $created_date			= null;

	/**
	 * @param database A database connector object
	 */
	function __construct( &$db ) {
		parent::__construct( '#__at_rma_items', 'id', $db );
	}

	/**
	 * Overloaded check function
	 *
	 * @access public
	 * @return boolean
	 * @see JTable::check
	 * @since 1.5
	 */
	/*function check()
	{
		if(empty($this->alias)) {
			$this->alias = $this->name;
		}
		$this->alias = JFilterOutput::stringURLSafe($this->alias);
		if(trim(str_replace('-','',$this->alias)) == '') {
			$datenow =& JFactory::getDate();
			$this->alias = $datenow->toFormat("%Y-%m-%d-%H-%M-%S");
		}

		return true;
	}
	*/
}
