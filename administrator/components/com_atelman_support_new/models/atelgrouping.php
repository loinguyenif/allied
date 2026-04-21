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
class AtelmanModelAtelGrouping extends JModel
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
		
		$db->setQuery( 'DELETE FROM #__at_group_access WHERE group_id IN ('.implode(',',$cid).')' );
		$db->query();
		
		$db->setQuery( 'DELETE FROM #__at_group_xref WHERE group_id IN ('.implode(',',$cid).')' );
		$db->query(); 
		
		$db->setQuery( 'DELETE FROM #__at_group_country_xref WHERE group_id IN ('.implode(',',$cid).')' );
		$db->query(); 
		
		$db->setQuery( 'DELETE FROM #__at_group_distributor_xref WHERE group_id IN ('.implode(',',$cid).')' );
		$db->query();
		
		$db->setQuery( 'DELETE FROM #__at_groups WHERE id IN ('.implode(',',$cid).')' );
		return $db->query();
	}
	
	function save($post) 
	{
		
		$db =& JFactory::getDBO();
		
		$atelgrouping =& JTable::getInstance('AtelGrouping','Table');

		if( !$atelgrouping->bind( $post ) ){
        	return false;
    	} 
		
		if(empty($post['country_id']) || empty($post['distributor_id']) || empty($post['name'])) 
			return false;
		
		$atelgrouping->id = $post['cid']; // if exist, it updates, otherwise, save new input
		$grouping_id = $atelgrouping->store();
		
		// country
		$db->setQuery( 'DELETE FROM #__at_group_country_xref WHERE group_id = '.$atelgrouping->id );
		$db->query();
		
		if(!empty($post['country_id'])) :
			foreach($post['country_id'] as $countryid) :
				$query = " INSERT INTO #__at_group_country_xref(group_id, country_id)" 
					.	" VALUES ('".$atelgrouping->id."','$countryid')";
					
				$db->setQuery( $query );
				$db->query();
			endforeach;
		endif;
		
		// distributor
		$db->setQuery( 'DELETE FROM #__at_group_distributor_xref WHERE group_id = '.$atelgrouping->id );
		$db->query();
		
		if(!empty($post['distributor_id'])) :
			foreach($post['distributor_id'] as $distributorid) :
				$query = " INSERT INTO #__at_group_distributor_xref " 
					.	" VALUES ('".$atelgrouping->id."','$distributorid')";
					
				$db->setQuery( $query );
				$db->query();
			endforeach;
		endif;
		
		// group access
		$db->setQuery( 'DELETE FROM #__at_group_access WHERE group_id = '.$atelgrouping->id );
		$db->query();
		
		if(!empty($post['accesslvl'])) :
			$query = " INSERT INTO #__at_group_access(group_id, `access`)" 
					.	" VALUES('".$atelgrouping->id."','".$post['accesslvl']."')";
					
			$db->setQuery( $query );
			$db->query();
		endif;
		
		// group user_id
		$db->setQuery( 'DELETE FROM #__at_group_xref WHERE group_id = '.$atelgrouping->id );
		$db->query();
		
		if(!empty($post['usersmanager'])) :
			foreach($post['usersmanager'] as $userid) :
				$query = " INSERT INTO #__at_group_xref(group_id, user_id)" 
					.	" VALUES ('".$atelgrouping->id."','$userid')";
					
				$db->setQuery( $query );
				$db->query();
			endforeach;
		endif;
		
		return $grouping_id;
	}
}
