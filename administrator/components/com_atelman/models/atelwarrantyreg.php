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
class AtelmanModelAtelWarrantyReg extends JModel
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
		$user = JFactory::getUser();
		
		$warranty_idsarr = array();
		$warranty_items_arr = array();
		
		foreach($cid as $c) :
			$query = " SELECT * FROM #__at_warranty_items WHERE id = ". $c;
				$db->setQuery( $query );
				$mps = $db->loadObject();
				
				$warranty_id = $mps->warranty_id;
				$warranty_items_arr[] = $mps;
			
			if(!in_array($warranty_id,$warranty_idsarr))
				array_push($warranty_idsarr, $warranty_id);
			
		endforeach;
		
		$query = " SELECT * FROM #__at_warranty_items WHERE id IN (".implode(',',$cid).") " ;
			$db->setQuery( $query );
			$items = $db->loadObjectList();
			
		$db->setQuery( 'DELETE FROM #__at_warranty_items WHERE id IN ('.implode(',',$cid).')' );
		if(!$db->query()) return false;
		
		foreach($items as $item) :
			JPluginHelper::importPlugin('atelesis','logs');
			$dispatcher 					=& JDispatcher::getInstance();
			$log->section 				= 'WARRANTY_REG_ITEM';
			$log->action_type 		= 'DELETE';  
			$log->action_by 			= $user->id;  
			$log->action_remarks 	= 'Delete Warranty Registration Item : '.$item->serial_no;  // must have serial number
			$log->id							= '';
		
			$before_update	 			= json_encode($item);
			$after_update 				= json_encode(array());
		
			// Fire the onAfterStoreUser trigger
			$dispatcher->trigger('onAfterAction',  array($log, $before_update, $after_update) );
			
		endforeach;
		// if warranty items still exist on warranty_reg, for housekeeping
		foreach($warranty_idsarr as $wid) :
		
			$query = " SELECT * FROM #__at_warranty_items WHERE warranty_id = ". $wid;
				$db->setQuery( $query );
				$exist = $db->loadObjectList();
			
			if(!$exist) {
				$db->setQuery( 'DELETE FROM #__at_warranty_register WHERE id = ' . $wid );
				$db->query();
			}
			
		endforeach;

		//$db->setQuery( 'DELETE FROM #__at_rma_items WHERE warranty_item_id IN ('.implode(',',$cid).')' );
		//return $db->query();
		return true;
	}
	
	/*
	*
	* Check Warranty Status on Admin 
	*
	*/
	
	function checkWarranty() {
		
		// helper
		$helper					= 	new ATelmanHelper();
		$user 					= 	JFactory::getUser();
		$db 						= 	JFactory::getDBO();
		$group_id 			= 	$user->gid; // 23	= Manager, 24 = Distributor
			
		$po_no = JRequest::getVar('po_no');
		$so_no = JRequest::getVar('so_no');
		$invoice_no = JRequest::getVar('invoice_no');
		$serial_no = JRequest::getVar('serial_no');
			
		$html = '';
			
		if($po_no || $so_no || $invoice_no || $serial_no) {
				
			$where = array();
				
			if($po_no) {$where[] = ' w.po_no = '. $db->Quote($po_no); }
			if($so_no) {$where[] = ' w.so_no = '. $db->Quote($so_no); }
			if($invoice_no) {$where[] = ' w.invoice_no = '. $db->Quote($invoice_no); }
			if($serial_no) {
				$where[] = " (CASE "
						.	" WHEN w.serial_no_2 != '' THEN LOWER(serial_no_2) LIKE ".$db->Quote($serial_no, false)." "
						.	" WHEN w.serial_no != '' THEN LOWER(serial_no) LIKE ".$db->Quote($serial_no, false)
						.	" ELSE 0 "
						." END) "; 
			}
				
			/**/
			$query = " SELECT customer_id, country_id FROM #__users WHERE id = ". $user->id;
				$db->setQuery( $query );
				$tmpobj = $db->loadObject();
			 
			$customer_id 		= 	$tmpobj->customer_id;
			$country_id 		= 	$tmpobj->country_id;
				
			if($group_id == 23) { // Manager can see Distributor on that country
		
				$query = " SELECT customer_id FROM #__users WHERE country_id = ". $country_id;
					$db->setQuery( $query );
					$arrtmp = $db->loadResultArray();
				
				$where[] = ' w.customer_id IN ('. $db->Quote(implode('\',\'',$arrtmp), false).') ';
			
			} else if($group_id == 24) {
		
				$where[] = ' w.customer_id = '. $db->Quote($customer_id,false);
			
			}
				
			$where = ( count( $where ) ? ' WHERE ' . implode( ' AND ', $where ) . '' : '' );
				
			$query = " SELECT w.*, u.name FROM #__at_warranty_items AS w "
								.	" LEFT JOIN #__users AS u ON u.customer_id = w.customer_id "
								.	$where ;
						
				$db->setQuery( $query );
				$items = $db->loadObjectList();
					
			if($items)	 {
				
				$html .= '<table border="1" style="border-collapse:collapse;">';
				$html .= '<tr style="font-weight:bold;">';
				$html .= '<td width="180px" align="left">Distributor</td>';
				$html .= '<td width="150px" align="left">PO Number</td>';
				$html .= '<td width="70px" align="left">SO Number</td>';
				$html .= '<td width="70px" align="left">Invoice Number</td>';
				$html .= '<td width="130px" align="left">Part Number</td>';
				$html .= '<td width="170px" align="left">Model Number</td>';
				$html .= '<td width="130px" align="left">Serial Number</td>';
				$html .= '<td width="90px" align="left">Ship Date</td>';
				$html .= '<td width="90px" align="left">Expiry Date</td>';
				$html .= '</tr>';
					
				foreach($items as $i):
					
					$expiry_date = $i->expired_date;
					if($i->extended_expired_date != '0000-00-00') $expiry_date = $i->extended_expired_date;
					if($i->expired_date_manual != '0000-00-00') $expiry_date = $i->expired_date_manual;
					
					
					$html .= '<tr>';
					$html .= '<td>'.$i->name.'</td>';
					$html .= '<td>'.$i->po_no.'</td>';
					$html .= '<td>'.$i->so_no.'</td>';
					$html .= '<td>'.$i->invoice_no.'</td>';
					$html .= '<td>'.((!empty($i->replacement_pn))?$i->replacement_pn:$helper->getItemById('products',$i->product_id)->product_no).'</td>';
					$html .= '<td>'.((!empty($i->replacement_pn))?$helper->getProductByPartNumber($i->replacement_pn)->model_no:$helper->getItemById('products',$i->product_id)->model_no).'</td>';
					$html .= '<td>'.(($i->serial_no_2)?$i->serial_no_2:$i->serial_no).'</td>';
					$html .= '<td>'.date("d M Y",strtotime($i->purchase_date)).'</td>';
					$html .= '<td>'.date("d M Y",strtotime($expiry_date)).'</td>';
					$html .= '</tr>';
				endforeach;
					
				$html .= '</table>';
			}
		}
		
		$obj 						=		new StdClass; 
		$obj->html 			=		$html;
		$obj->status		=		((!empty($items))?1:0);
		
		return $obj;
	}
}
