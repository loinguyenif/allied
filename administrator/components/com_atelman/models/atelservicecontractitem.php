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
	class AtelmanModelAtelServiceContractItem extends JModel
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
			
			if(empty($cid)) return false;
			
			$db =& JFactory::getDBO();
			$user = JFactory::getUser();
			
			$service_contract_idsarr = array();
			$rma_serial_no_arr = array();
			
			foreach($cid as $c) :
			
			$query = " SELECT service_contract_id FROM #__at_service_contract_product_xref WHERE id = ". $c;
			$db->setQuery( $query );
			$service_contract_id = $db->loadResult();
			
			if(!in_array($service_contract_id,$service_contract_idsarr))
			array_push($service_contract_idsarr, $service_contract_id);
			
			endforeach;
			
			$query = " SELECT s.*, cp.serial_no FROM #__at_service_contract_product_xref AS cp "
			.	" LEFT JOIN #__at_service_contract AS s ON s.id = cp.service_contract_id "
			.	" WHERE cp.id IN (".implode(',',$cid).") ";
			$db->setQuery( $query );
			$items = $db->loadObjectList();
			
			$db->setQuery( 'DELETE FROM #__at_service_contract_product_xref WHERE id IN ('.implode(',',$cid).')' );
			if(!$db->query()) return false;
			
			foreach($items as $item) :
			JPluginHelper::importPlugin('atelesis','logs');
			$dispatcher 					=& JDispatcher::getInstance();
			$log->section 				= 'SERVICE_CONTRACT_ITEM';
			$log->action_type 		= 'DELETE';
			$log->action_by 			= $user->id;  
			$log->action_remarks 	= 'Delete Service Contract Item ('.($item->service_contract_no?$item->service_contract_no:'N/A').'): #'. $item->serial_no ;  
			$log->id							=	'';
			
			$before_update 				= json_encode($item);
			$after_update 				= json_encode(array());
			
			// Fire the onAfterStoreUser trigger
			$dispatcher->trigger('onAfterAction',  array($log, $before_update, $after_update) );
			endforeach;
			
			
			return true;
		}
		
	}
