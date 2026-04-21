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
class TableAtelServiceContract extends JTable
{
	/** @var int Primary key */
	var $id				= null;
	/** @var string */
	var $user_id			= null;
	/** @var string */
	var $service_type			= null;
	/** @var string */
	var $start_date				= null;
	/** @var string */
	var $expiry_date			= null;
	/** @var string */
	var $service_contract_no		= null;
	/** @var string */
	var $cover_length		= null;
	/** @var string */
	var $po_no		= null;
	/** @var string */
	var $client_name		= null;
	/** @var string */
	var $customer_id		= null;
	/** @var string */
	var $remarks		= null;
	/** @var string */
	var $created_date	= null;
	
	/**
	 * @param database A database connector object
	 */
	function __construct( &$db ) {
		parent::__construct( '#__at_service_contract', 'id', $db );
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
