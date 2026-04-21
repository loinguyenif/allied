<?php
/**
 * @version		$Id: search.php 19343 2010-11-03 18:12:02Z ian $
 * @package		Joomla
 * @subpackage	Search
 * @copyright	Copyright (C) 2005 - 2010 Open Source Matters. All rights reserved.
 * @license		GNU/GPL, see LICENSE.php
 * Joomla! is free software. This version may have been modified pursuant to the
 * GNU General Public License, and as distributed it includes or is derivative
 * of works licensed under the GNU General Public License or other free or open
 * source software licenses. See COPYRIGHT.php for copyright notices and
 * details.
 */

// Check to ensure this file is included in Joomla!
defined('_JEXEC') or die( 'Restricted access' );

jimport( 'joomla.application.component.model' );

/**
 * @package		Joomla
 * @subpackage	Search
 */
class AtelmanModelAtelCountry extends JModel
{

	var $lists = '';

	/**
	 * Overridden constructor
	 * @access	protected
	 */
	function __construct()
	{
		parent::__construct();
	}

	function remove($cid = array())
	{
		if(empty($cid))
			return false;
		
		$db =& JFactory::getDBO();
		$db->setQuery( 'DELETE FROM #__at_countries WHERE id IN ('.implode(',',$cid).')' );
		
		return $db->query();
	}
	
	function save($post) 
	{
			
		$atelproduct =& JTable::getInstance('AtelCountry','Table');
		
		if( !$atelproduct->bind( $post ) ){
        	return false;
    	} 
		
		$atelproduct->id = $post['cid']; // if exist, it updates, otherwise, save new input
		
		return $atelproduct->store();
	}
}
