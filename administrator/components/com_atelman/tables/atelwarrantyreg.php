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
class TableAtelWarrantyReg extends JTable
{
	/** @var int Primary key */
	var $id					= null;
	/** @var int */
	var $first_name			= null;
	/** @var string */
	var $last_name			= null;
	/** @var string */
	var $address			= null;
	/** @var string */
	var $city				= null;
	/** @var string */
	var $postal_code		= null;
	/** @var string */
	var $country			= null;
	/** @var string */
	var $telephone			= null;
	/** @var string */
	var $fax				= null;
	/** @var string */
	var $email				= null;
	/** @var string */
	var $company_name		= null;
	/** @var string */
	var $job_title			= null;
	/** @var string */
	var $created_date		= null;

	/**
	 * @param database A database connector object
	 */
	function __construct( &$db ) {
		parent::__construct( '#__at_warranty_register', 'id', $db );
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
