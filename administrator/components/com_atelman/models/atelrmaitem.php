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
	class AtelmanModelAtelRMAItem extends JModel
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
			
			$rma_request_idsarr = array();
			$rma_serial_no_arr = array();
			
			foreach($cid as $c) :
			
			$query = " SELECT rma_request_id FROM #__at_rma_items WHERE id = ". $c;
			$db->setQuery( $query );
			$rma_request_id = $db->loadResult();
			
			if(!in_array($rma_request_id,$rma_request_idsarr))
			array_push($rma_request_idsarr, $rma_request_id);
			
			endforeach;
			
			$query = " SELECT wi.*,ri.rmacode FROM #__at_rma_items AS ri "
			.	" LEFT JOIN #__at_warranty_items AS wi ON wi.id = ri.warranty_item_id "
			.	" WHERE ri.id IN (".implode(',',$cid).") ";
			$db->setQuery( $query );
			$items = $db->loadObjectList();
			
			$db->setQuery( 'DELETE FROM #__at_rma_items WHERE id IN ('.implode(',',$cid).')' );
			if(!$db->query()) return false;
			
			foreach($items as $item) :
			JPluginHelper::importPlugin('atelesis','logs');
			$dispatcher 					=& JDispatcher::getInstance();
			$log->section 				= 'RMA_ITEM';
			$log->action_type 		= 'DELETE';
			$log->action_by 			= $user->id;  
			$log->action_remarks 	= 'Delete RMA Item : RMA #'. ($item->rmacode?$item->rmacode:'N/A');  
			$log->id							=	'';
			
			$before_update 				= json_encode($item);
			$after_update 				= json_encode(array());
			
			// Fire the onAfterStoreUser trigger
			$dispatcher->trigger('onAfterAction',  array($log, $before_update, $after_update) );
			endforeach;
			
			// Remove Files (if any) and 
			$query = " SELECT * FROM #__at_rma_downloads WHERE rma_item_id IN (".implode(',',$cid).")";
			$db->setQuery( $query );
			$downloads = $db->loadObjectList();
			
			$db->setQuery( 'DELETE FROM #__at_rma_downloads WHERE rma_item_id IN ('.implode(',',$cid).')' );
			if(!$db->query()) return false;
			
			foreach($downloads as $d) {
				unlink(JPATH_ADMINISTRATOR."/atelesis_docs/" . $d->filename);
			}
			
			return true;
		}
		
		function save($post) 
		{
			$db =& JFactory::getDBO();	
			
			$atelrmaitem =& JTable::getInstance('AtelRMAItem','Table');
			$atelwarrantyitem =& JTable::getInstance('AtelWarrantyItem','Table');
			$atelwarrantyhistory =& JTable::getInstance('AtelWarrantyHistory','Table');
			
			$user = JFactory::getUser();
			
			/* check extensions */
			// got any file
			$file = JRequest::getVar('document_file', array(), 'FILES');
			$rma_order_file = JRequest::getVar('rma_order_file', array(), 'FILES');
			$rma_request_file = JRequest::getVar('rma_request_file', array(), 'FILES');
			
			$rma_item_id 	= $post['cid'];
			$status				=	$post['status'];
			$rma_number 	=	$post['rmacode'];
			
			if($post['rma_request_id']) {
				$atelrmarequest =& JTable::getInstance('AtelRMARequest','Table');
				
				$atelrmarequest->id = $post['rma_request_id'];
				$atelrmarequest->fullname = $post['fullname'];
				$atelrmarequest->contact_name = $post['contact_name'];
				$atelrmarequest->address = $post['address'];
				$atelrmarequest->city = $post['city'];
				$atelrmarequest->state = $post['state'];
				$atelrmarequest->postal_code = $post['postal_code'];
				$atelrmarequest->country = $post['country'];
				$atelrmarequest->telephone = $post['telephone'];
				$atelrmarequest->fax = $post['fax'];
				$atelrmarequest->email = $post['email'];
				
				$atelrmarequest->store();
			}
			
			
			
			if(!empty($file)) {
				
				$flname = array();
				
				/**
					* 25 = Super Administrator
					* 32 = Logistics
					* 31 = Store
					* 34 = Supervisor
				**/
				
				// This checks only happens for "Store" and "Logistics" Group
				// "Supervisor" and "Super Admin" no need to check the total uploads
				if($user->gid != 25 && $user->gid != 34) {
					
					
					// check how many files for "Receive" or "Ship" status
					if($status == 'receive' || $status == 'ship') {
						
						$db_checked = false;
						
						// check DB if they have already uploaded at least 2
						$query = " SELECT COUNT(id) FROM #__at_rma_downloads WHERE `status` = '$status' AND rma_item_id = '$rma_item_id' ";
						$db->setQuery( $query );
						$total_files = $db->loadResult();
						
						// check current upload file and make sure total is 2
						if($total_files < 2) {
							
							for($i = 0;$i < 5;$i++) {					
								if($file['size'][$i] > 0) {
									$total_files++;
								}
							}
							
							if($total_files < 2) {
								$this->setError(JText::_('RMA cannot be updated. You have not uploaded / total upload at least 2 documents'));
								return false;
							}
						} 
						
					}
					
					// check how many files for "RMA Receipt Closed" or "RMA Shipment Closed" status
					if($status == 'receive_close' || $status == 'ship_close') {
						
						$tmp = explode('_', $status);
						$status = $tmp[0];
						
						$db_checked = false;
						
						// check DB if they have already uploaded at least 3
						$query = " SELECT COUNT(id) FROM #__at_rma_downloads WHERE `status` = '$status' AND rma_item_id = '$rma_item_id' ";
						$db->setQuery( $query );
						$total_files = $db->loadResult();
						
						// check current upload file and make sure total is 3
						if($total_files < 3) {
							
							for($i = 0;$i < 5;$i++) {					
								if($file['size'][$i] > 0) {
									$total_files++;
								}
							}
							
							if($total_files < 3) {
								$this->setError(JText::_('RMA cannot be closed. You have not uploaded / total upload at least 3 documents'));
								return false;
							}
						} 
						
					}
				}
				
				// Upload the Files
				for($i = 0;$i < 5;$i++) {
					
					$is_airway_bill = 0;
					
					if($file['size'][$i] > 0) {
						
						$newfilename	=	time().'-'.preg_replace("/\s+/","-",$file["name"][$i]);
						
						$allowedExts 	= array("pdf","jpg", "jpeg", "gif","png");
						$temp = explode(".", $file["name"][$i]);
						$extension = end($temp);
						
						if(in_array($extension, $allowedExts)) {
							
							if ($file["error"][$i] == 0) {
								
								$userId =	 	$user->id;
								
								$is_airway_bill = 0;
								
								if(isset($post['is_airway_bill'][$i])) { $is_airway_bill = 1;}
								
								$query = " INSERT INTO #__at_rma_downloads(rma_item_id, `status`,filename, uploaded_by, is_airway_bill) "
								.	" VALUES('$rma_item_id','$status','$newfilename','$userId','$is_airway_bill')";
								$db->setQuery( $query );
								$db->query();
								
								move_uploaded_file($file["tmp_name"][$i],JPATH_ADMINISTRATOR."/atelesis_docs/" . $newfilename);
								
								array_push($flname, $newfilename);
								
							}
							
						} 
						else 
						{
							$this->setError(JText::_('RMA is not saved. File Upload is invalid for '. $file['name'][$i].'. Please check your file type'));
							return false;
						}
					}
				}
				
				if(!empty($flname)) {
					JPluginHelper::importPlugin('atelesis','logs');
					$log = new StdClass;
					$dispatcher 					=& JDispatcher::getInstance();
					$log->section 				= 'RMA_ITEM';
					$log->action_type 		= 'UPLOAD';  
					$log->action_by 			= $user->id;
					$log->action_remarks 	= "Upload ".implode(", ", $flname)." file on RMA Item : RMA #".(($post['rmacode'])?$post['rmacode']:'N/A'); 
					$log->id							=	$post['cid'];
					
					// Fire the onAfterStoreUser trigger
					$dispatcher->trigger('onAfterAction',  array($log));
				}
				
			}	
			
			
			// RMA Order File
			if($rma_order_file['size'] > 0) {
				
				$flname = array();
				
				$newfilename	=	time().'-'.preg_replace("/\s+/","-",$rma_order_file["name"]);
				
				$allowedExts 	= array("pdf","jpg", "jpeg", "gif","png");
				$temp = explode(".", $rma_order_file["name"]);
				$extension = end($temp);
				
				if(in_array($extension, $allowedExts)) {
					
					if ($rma_order_file["error"] == 0) {
						
						$userId =	 	$user->id;
						
						$query = " INSERT INTO #__at_rma_downloads(rma_item_id, `status`,filename, uploaded_by, is_airway_bill) "
						.	" VALUES('$rma_item_id','RMAORDER','$newfilename','$userId',0)";
						$db->setQuery( $query );
						$db->query();
						
						move_uploaded_file($rma_order_file["tmp_name"],JPATH_ADMINISTRATOR."/atelesis_docs/" . $newfilename);
						
						array_push($flname, $newfilename);
						
						JPluginHelper::importPlugin('atelesis','logs');
						$dispatcher 					=& JDispatcher::getInstance();
						$log->section 				= 'RMA_ITEM';
						$log->action_type 		= 'UPLOAD';  
						$log->action_by 			= $user->id;
						$log->action_remarks 	= "Upload RMA Order ".implode(", ", $flname)." file on RMA Item : RMA #".(($post['rmacode'])?$post['rmacode']:'N/A'); 
						$log->id							=	$post['cid'];
						
						// Fire the onAfterStoreUser trigger
						$dispatcher->trigger('onAfterAction',  array($log));
						
					}
					
				} 
				else 
				{
					$this->setError(JText::_('RMA is not saved. File Upload is invalid for '. $rma_order_file['name'].'. Please check your file type'));
					return false;
				}
				
			}
			
			
			// RMA Request File
			if($rma_request_file['size'] > 0) {
				
				$flname = array();
				
				$newfilename	=	time().'-'.preg_replace("/\s+/","-",$rma_request_file["name"]);
				
				$allowedExts 	= array("pdf","jpg", "jpeg", "gif","png");
				$temp = explode(".", $rma_request_file["name"]);
				$extension = end($temp);
				
				if(in_array($extension, $allowedExts)) {
					
					if ($rma_request_file["error"] == 0) {
						
						$userId =	 	$user->id;
						
						$query = " INSERT INTO #__at_rma_downloads(rma_item_id, `status`,filename, uploaded_by, is_airway_bill) "
						.	" VALUES('$rma_item_id','RMAREQUEST','$newfilename','$userId',0)";
						$db->setQuery( $query );
						$db->query();
						
						move_uploaded_file($rma_request_file["tmp_name"],JPATH_ADMINISTRATOR."/atelesis_docs/" . $newfilename);
						
						array_push($flname, $newfilename);
						
						JPluginHelper::importPlugin('atelesis','logs');
						$dispatcher 					=& JDispatcher::getInstance();
						$log->section 				= 'RMA_ITEM';
						$log->action_type 		= 'UPLOAD';  
						$log->action_by 			= $user->id;
						$log->action_remarks 	= "Upload RMA Request ".implode(", ", $flname)." file on RMA Item : RMA #".(($post['rmacode'])?$post['rmacode']:'N/A'); 
						$log->id							=	$post['cid'];
						
						// Fire the onAfterStoreUser trigger
						$dispatcher->trigger('onAfterAction',  array($log));
						
					}
					
				} 
				else 
				{
					$this->setError(JText::_('RMA is not saved. File Upload is invalid for '. $rma_request_file['name'].'. Please check your file type'));
					return false;
				}
				
			}
			
			
			
			
			
			if($post['replacement_date'])  {
				$post['replacement_date'] = date("Y-m-d", strtotime(str_replace("/","-",$post['replacement_date'])));
			} 
			else 
			{
				
				$post['replacement_date'] = '0000-00-00';
				
				if($post['status'] == 'receive') {
					
					if($post['warranty_status'] == 'IN' || $post['warranty_status'] == 'DOA') {
						$post['shipping_duration'] = 14;
						$post['replacement_date'] = date("Y-m-d", (time() + 14*86400));
						} else if($post['warranty_status'] == 'OUT') {
						$post['shipping_duration'] = 30;
						$post['replacement_date'] = date("Y-m-d", (time() + 30*86400));
					}
					
				}
			}

			
			$query = " SELECT * FROM #__at_rma_items WHERE id = '$rma_item_id' ";
				$db->setQuery($query);
				$tmprma = $db->loadObject();
				
			if(!empty($post['rmacode']) && $rma_item_id) {
				// implement this with 'open' status for Assigned RMA Date before
				if($tmprma->rma_assigned_date == '0000-00-00' ) {
					$post['rma_assigned_date'] = date("Y-m-d", time());	
				}
			}		
			
			if($post['received_date'])  {
				$post['received_date'] = date("Y-m-d", strtotime(str_replace("/","-",$post['received_date'])));
				} else {
				$post['received_date'] = '0000-00-00';
				
				if($post['status'] == 'receive') {
					$post['received_date'] = date("Y-m-d", time());
				}
			}
			
			if($post['shipped_date']) {
				$post['shipped_date'] = date("Y-m-d", strtotime(str_replace("/","-",$post['shipped_date'])));
				} else {
				$post['shipped_date'] = '0000-00-00';
				
				if($post['status'] == 'ship') {
					$post['shipped_date'] = date("Y-m-d", time());
				}
			}
			
			if($post['closed_date']) {
				$post['closed_date'] = date("Y-m-d", strtotime(str_replace("/","-",$post['closed_date'])));
				} else {
				$post['closed_date'] = '0000-00-00';
				
				if($post['status'] == 'close') {
					$post['closed_date'] = date("Y-m-d", time());
				}
				
			}
			
			if($post['replacement_pn']) {
				$query = " SELECT id FROM #__at_products WHERE product_no = ". $db->Quote($post['replacement_pn'],false);
				$db->setQuery( $query );
				
				if(!$db->loadResult()) {
					$post['replacement_pn'] = '';
				}
			}
			
			if(empty($post['status']))	{
				$post['status'] = $tmprma->status;
			}
			
			/* Update Original S/N - coz it is wronged. */
			if(!empty($post['update_sn'])){
				$query = " SELECT id FROM #__at_warranty_items WHERE serial_no = ". $db->Quote($post['update_sn'], false);
					$db->setQuery($query);
					$warranty_item_id = $db->loadResult();
				
				if(	$warranty_item_id ) {
					$post['warranty_item_id'] = $warranty_item_id;
				} else {
					$this->setError(JText::_('RMA is not saved. Warranty Registration is not exist in system : '. $db->Quote($post['update_sn'])));
					return false;
				}
			}
			
			if( !$atelrmaitem->bind( $post ) ){
				return false;
			} 
			
			
			
			$atelrmaitem->id = $post['cid']; // if exist, it updates, otherwise, save new input
			
			$item = array();
			
			if($post['cid']) {
				$query = " SELECT * FROM #__at_rma_items WHERE id = ". $db->Quote($post['cid'], false);
				$db->setQuery ( $query );
				$item = $db->loadObject();
			}
			
			$result = $atelrmaitem->store();
			
			$atelwarrantyitem->id = $post['warranty_item_id'];
			$atelwarrantyitem->serial_no_2 = $post['replacement_sn'];
			$atelwarrantyitem->replacement_pn = $post['replacement_pn'];
			
			$result = $atelwarrantyitem->store();
			
			if($post['replacement_sn'] != '') {
				
				$atelwarrantyhistory->id = '';
				$atelwarrantyhistory->warranty_id = $post['warranty_item_id'];
				$atelwarrantyhistory->serial_no_2 = $post['replacement_sn'];
				$atelwarrantyhistory->replacement_pn = $post['replacement_pn'];
				$result = $atelwarrantyhistory->store();
			}
			
			JPluginHelper::importPlugin('atelesis','logs');
			$dispatcher =& JDispatcher::getInstance();
			$log->section = 'RMA_ITEM';
			if($post['cid']) {
				$log->action_type = 'EDIT_SAVE';
				} else {
				$log->action_type = 'NEW_SAVE';
			}
			$log->action_by 			= $user->id;  
			$log->action_remarks 	= 'Saving RMA Item : RMA #'.(($post['rmacode'])?$post['rmacode']:'N/A');  
			$log->id							=	$item->id;
			
			$before_update = json_encode($item);
			$after_update = json_encode($post);
			
			// Fire the onAfterStoreUser trigger
			$dispatcher->trigger('onAfterAction',  array($log, $before_update, $after_update) );
			
			return $result;
		}
	}
