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
class AtelmanModelAtelWarrantyItem extends JModel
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
	
	function save($post) {
	
		$db = JFactory::getDBO();
		$atelwarrantyitem 	=& JTable::getInstance('AtelWarrantyItem','Table');
		$atelproduct		=& JTable::getInstance('AtelProduct','Table');
		$atelwarrantyhistory =& JTable::getInstance('AtelWarrantyHistory','Table');
		
		$row = new StdClass;
		
		if($post['product_no']) {
			if($row = $atelproduct->checkRow($post['product_no'])) 
			
				$atelwarrantyitem->product_id = $row->id;
				
			else {
			
				return false;
				
			}
		} else {return false;}
		
		
		if($post['replacement_pn']) {
			$query = " SELECT id FROM #__at_products WHERE product_no = ". $db->Quote($post['replacement_pn'],false);
			$db->setQuery( $query );
				
			if(!$db->loadResult()) {
				$post['replacement_pn'] = '';
			}
		}
		
		
		if( !$atelwarrantyitem->bind( $post ) ){
        	return false;
    	} 
		
		$atelwarrantyitem->id = $post['cid']; // if exist, it updates, otherwise, save new input
		
		$user = JFactory::getUser();
		
		$query = " SELECT is_internal FROM #__users WHERE customer_id = '".$post['customer_id']."' ";
			$db->setQuery( $query );
			$is_internal = $db->loadResult();
		
		// How many months I get based on Is_Internal Customer, and July 1st 2010
		$product_month = 0;
		
		$post['purchase_date'] = str_replace("/","-",$post['purchase_date']);
		$post['expired_date'] = str_replace("/","-",$post['expired_date']);
		$post['expired_date_manual'] = str_replace("/","-",$post['expired_date_manual']);
		
		if($is_internal == 1) {
		
			$product_month = 12;
			
		} else {
		
			// Time for July 1st,2010.
			$timeon_1stjuly2010 = mktime(0, 0, 0, 7, 1, 2010);
			$timeon_purchasedate = strtotime($post['purchase_date']);
			
			$product_month = $row->warranty;
			
			//	if purchase_date before 1st july 2010, not including 1st july 2010, just based on products warranty
			if($timeon_purchasedate < $timeon_1stjuly2010) {
			
				if($row->is_previous3years) {
					$product_month = 36;
				} else {
					$product_month = $row->warranty;
				}
				
			} else {
			
				if(intval($row->warranty) == 36)
					$product_month = 60;
					
			}
			
		}
		
		// set Expiry Date based on Product Warranty, and New Warranty Registration
		if(!$post['cid']) {
			
			$tmp 	= 	split('-',date("Y-m-d",strtotime($post['purchase_date'])));
			$year 	= 	(int) $tmp[0];
			$month 	= 	(int) $tmp[1];
			$day	=	(int) $tmp[2]-1;
			
			$atelwarrantyitem->purchase_date = date("Y-m-d",strtotime($post['purchase_date']));
			
			$atelwarrantyitem->expired_date_manual = ($post['expired_date_manual'])?date("Y-m-d",strtotime($post['expired_date_manual'])):'0000-00-00';
			
			$atelwarrantyitem->expired_date = date("Y-m-d",mktime(0, 0, 0, $month+$product_month, $day, $year));
			
			$atelwarrantyitem->extended_expired_date = date("Y-m-d",mktime(0, 0, 0, ($month+$product_month+ (int) $post['extended_warranty']), $day, $year));
			
		} else { // EDIT , UPDATING
		
			$atelwarrantyitem->purchase_date = date("Y-m-d",strtotime($post['purchase_date']));
			
			$atelwarrantyitem->expired_date = date("Y-m-d",strtotime($post['expired_date']));
			
			$atelwarrantyitem->expired_date_manual = ($post['expired_date_manual'])?date("Y-m-d",strtotime($post['expired_date_manual'])):'0000-00-00';
		
			$year = 0;
			$month = 0;
			$day = 0;

			$tmp 	= 	split('-',date("Y-m-d",strtotime($post['expired_date'])));
			$year 	= 	(int) $tmp[0];
			$month 	= 	(int) $tmp[1];
			$day	=	(int) $tmp[2];

			if($post['extended_warranty'])
				$atelwarrantyitem->extended_expired_date = date("Y-m-d",mktime(0, 0, 0, $month+$atelwarrantyitem->extended_warranty, $day, $year));
			else
				$atelwarrantyitem->extended_expired_date = '0000-00-00';
		}
		
		$item = array();
		
		if($post['cid']) {
			$query = " SELECT * FROM #__at_warranty_items WHERE id = ". $db->Quote($post['cid'], false);
			$db->setQuery( $query );
			$item = $db->loadObject();
		}
		
		if($atelwarrantyitem->store()) {
			
			if($post['replacement_pn'] != '' || $post['serial_no_2'] != '') {
				$atelwarrantyhistory->id = '';
				$atelwarrantyhistory->warranty_id = $post['cid'];
				$atelwarrantyhistory->serial_no_2 = $post['serial_no_2'];
				$atelwarrantyhistory->replacement_pn = $post['replacement_pn'];
				
				$result = $atelwarrantyhistory->store();
			}
			
			JPluginHelper::importPlugin('atelesis','logs');
			$dispatcher =& JDispatcher::getInstance();
			$log->section = 'WARRANTY_REG_ITEM';
			if($post['cid']) {
				$log->action_type = 'EDIT_SAVE';  
			} else {
				$log->action_type = 'NEW_SAVE';  
			}
			$log->action_by = $user->id;  
			$log->action_remarks = 'Saving Warranty Registration Item on Serial No. : '.(($post['serial_no'])?$post['serial_no']:'N/A');  
			$log->id = (($item->id)?$item->id:$atelwarrantyitem->id);
			
			$before_update = json_encode($item);
			$after_update = json_encode($post);
			
			// Fire the onAfterStoreUser trigger
			$dispatcher->trigger('onAfterAction',  array($log, $before_update, $after_update));
		
			return $atelwarrantyitem;
		}
		
		return false;
	}
	
	function check_acl($cid) {
		
		$user 	=& JFactory::getUser();
		$db		=& JFactory::getDBO();
		
		// check user_id acl
		$query = " SELECT gcox.company_id, GROUP_CONCAT(CAST(gcx.country_id AS CHAR)) as country_ids FROM #__at_group_xref AS gx "
					.	" LEFT JOIN #__at_group_company_xref AS gcox ON gcox.group_id = gx.group_id "
					.	" LEFT JOIN #__at_group_country_xref AS gcx ON gcx.group_id = gx.group_id "
					.	" WHERE gx.user_id = ".$user->id
					.	" GROUP BY gx.user_id ";
					
			$db->setQuery( $query );
			$user_acl = $db->loadObject();
		
		$query = " SELECT * FROM #__at_warranty_items AS wi "
				.	" WHERE wi.id = ".$cid;
				
			$db->setQuery($query);
			$witems = $db->loadObject();
		
		$country_arr = explode(",",$user_acl->country_ids);
		
		// check company and country , check user_id
		if($user_acl->company_id == $witems->purchase_from && in_array($witems->purchase_country, $country_arr))
			return true;
		
		return false;
	}
}
