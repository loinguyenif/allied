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
	
	require_once(JPATH_COMPONENT_ADMINISTRATOR.DS.'lib'.DS.'fpdf'.DS.'fpdf.php');
	require_once(JPATH_COMPONENT_ADMINISTRATOR.DS.'lib'.DS.'fpdf'.DS.'fpdi.php');
	
	/**
		* @package		Joomla
		* @subpackage	Search
	*/
	class AtelmanModelAtelRMARequest extends JModel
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

			return true;
		}
		
		function save($post) 
		{
			
			$atelproduct =& JTable::getInstance('AtelRMARequest','Table');
			
			if( !$atelproduct->bind( $post ) ){
				return false;
			} 
			
			$atelproduct->id = $post['cid']; // if exist, it updates, otherwise, save new input

			return $atelproduct->store();
		}
		
		/*
			*	
			*	Submit RMA 
			*	
		*/
		function submitrma($post)
		{
			$db =& JFactory::getDBO();
			
			$atelrmarequest=& JTable::getInstance('AtelRMARequest','Table');
			$atelrmaitem =& JTable::getInstance('AtelRMAItem','Table');
			$atelwarrantyitem =& JTable::getInstance('AtelWarrantyItem','Table');
			
			$user = JFactory::getUser();
			
			if(!$user->guest) {
				$post['user_id'] = $user->id;
			}
			
			$query = " SELECT customer_id FROM #__users WHERE country_id = 13 ";
				$db->setQuery( $query );
				$india_customers_array = $db->loadResultArray();
			
			if( !$atelrmarequest->bind( $post ) )
			return false;
			
			$tmp 							= 	$atelrmarequest->store();
			
			$row_id 					= 	$atelrmarequest->id; // new id for rma request id
			
			$arr_products 			= 	$post['print']; // all data is in here
			
			$total = count($arr_products);
			
			//$addition_remarks = "Please send back only bare faulty unit to:\n\nAllied Telesis Asia Pacific Pte Ltd\nRMA Store\n4th floor\n11 Tai Seng Link\nSingapore 534182\n\nATTN: AMY TCHIN\nDEPT:RMA\n";
			
			$in_warranty = false;
			
			for($i = 1; $i <= $total;$i++) :
			
			$product_id 							= $arr_products[$i]['product_id'];
			$product_no 							=	$arr_products[$i]['product_no'];
			$serial_no								= $arr_products[$i]['serial_no']; // either serial_no or serial_no_2
			$wstatus 									= $arr_products[$i]['warranty_status'];
			$fdescription 						= $arr_products[$i]['description'];
			$remarks 									= ((!empty($arr_products[$i]['remarks']))?$arr_products[$i]['remarks']:'');
			$so_no 										= $arr_products[$i]['so_no'];
			$invoice_no 							= $arr_products[$i]['invoice_no'];
			$warranty_id 							=	$arr_products[$i]['warranty_id'];
			$warranty_customer_id 		=	$arr_products[$i]['warranty_customer_id'];
			
			if(!isset($product_id)) {continue;}
			
			$atelrmaitem->id								=		'';
			$atelrmaitem->rma_request_id 		= 	$row_id;
			$atelrmaitem->warranty_item_id	= 	$warranty_id;
			$atelrmaitem->warranty_status		=		$wstatus;
			$atelrmaitem->description				=		$fdescription;
			$atelrmaitem->remarks						=		$remarks;
			$atelrmaitem->so_no							=		$so_no;
			$atelrmaitem->invoice_no				=		$invoice_no;
			$atelrmaitem->customer_id				=		(in_array($warranty_customer_id,$india_customers_array)?'80001363':$warranty_customer_id);
			$atelrmaitem->requested_sn			=		$serial_no;
			$atelrmaitem->product_id				=		$product_id;
			$atelrmaitem->replacement_pn		=		$product_no;
			$atelrmaitem->rmacode 					= 	'';
			
			//ifoundries added : 25 May 2017 : check current RMA 
			$prefix = '';
			switch($wstatus) {
				case 'IN':
				case 'DOA':
					$prefix = 'T60';
				break;
				//case 'OUT':
					//$prefix = 'T68';
				//break;
			}
			
			if($prefix) {
				$query = " SELECT position_no FROM #__at_posno WHERE section = 'RMA' AND prefix = '$prefix' ";
					$db->setQuery( $query );
					$position_no = $db->loadResult();
				
				$rmacode = $prefix.sprintf('%05d', $position_no);
				
				$atelrmaitem->status						=		'await';
				$atelrmaitem->rmacode 					= 	$rmacode;
				$atelrmaitem->rma_assigned_date = 	date("Y-m-d", time());
				
				$in_warranty = true;
				
			} else {
				$atelrmaitem->status						=		'open';
			}
			// END
			
			
			
			if($wstatus == 'IN' || $wstatus == 'DOA') {
				$atelrmaitem->shipping_duration = 14;
				//$atelrmaitem->replacement_date = date("Y-m-d", (time() + 14*86400));
				} else if($wstatus == 'OUT') {
				$atelrmaitem->shipping_duration = 30;
				//$atelrmaitem->replacement_date = date("Y-m-d", (time() + 30*86400));
			}
			
			$atelrmaitem->store();
			
			$atelwarrantyitem->id = $warranty_id;
			$atelwarrantyitem->replacement_pn = $product_no;
			$atelwarrantyitem->store();
			
			endfor;
			
			if($in_warranty) {
				$query = " UPDATE #__at_posno SET position_no = position_no + 1 WHERE section = 'RMA' AND prefix = 'T60' ";
				$db->setQuery( $query );
				$db->query();
			}
			
			return $row_id;
		}
		
		/*
			*	
			*	Update RMA
			*	
		*/
		function updaterma($post)
		{
			$db =& JFactory::getDBO();
			$user = JFactory::getUser();
			
			$atelrmaitem =& JTable::getInstance('AtelRMAItem','Table');
			
			$file 						= JRequest::getVar('document_file',array(),'FILES');
			$rma_order_file 	= JRequest::getVar('rma_order_file',array(),'FILES');
			$rma_request_file = JRequest::getVar('rma_request_file',array(),'FILES');
			
			$data = array();
			$cids 											= explode(",",$post['cid']); // 100,101,...etc
			
			if(trim($post['rmacode'])) {
				$data['rmacode'] 						= $post['rmacode'];
			}
			
			if(!empty($post['status']))	{
				$data['status'] 						= $post['status'];
			} 
			
			if($post['shipping_duration']) {
				$data['shipping_duration'] 	= (int) $post['shipping_duration'];
				$data['replacement_date'] = date("Y-m-d", (time() + $data['shipping_duration']*86400));
			}
			else 
			{
				unset($data['shipping_duration']);
			}
			
			switch($data['status']) {
				case 'receive': $data['received_date'] = date("Y-m-d", time()); break;
				case 'ship': $data['shipped_date'] = date("Y-m-d", time()); break;
				case 'close': $data['closed_date'] = date("Y-m-d", time()); break;
			}
			
			if($post['received_date']) {	
				$data['received_date'] 			= ($post['received_date'])?date("Y-m-d", strtotime(str_replace("/","-",$post['received_date']))):'0000-00-00';
			}
			
			if($post['shipped_date']) {
				$data['shipped_date'] 			= ($post['shipped_date'])?date("Y-m-d", strtotime(str_replace("/","-",$post['shipped_date']))):'0000-00-00';
			}
			
			if($post['closed_date']) {
				$data['closed_date'] 				= ($post['closed_date'])?date("Y-m-d", strtotime(str_replace("/","-",$post['closed_date']))):'0000-00-00';
			}
			
			$status 			= $data['status'];
			$rma_number		=	$data['rmacode'];
			
			// upload file
			if($file['size'] > 0) {
				
				$is_airway_bill = $post['is_airway_bill'];
				
				$allowedExts 	= array("pdf","jpg", "jpeg", "gif","png");
				$temp = explode(".", $file["name"]);
				$extension = end($temp);
				
				if(in_array($extension, $allowedExts)) {
					
					$uploaded_by 	= $user->id;
					
					$rma_array 	= array();
					$filepath 	=	'';
					
					$newfilename	=	time().'-'.preg_replace("/\s+/","-",$file["name"]);
					
					if(move_uploaded_file($file["tmp_name"],JPATH_ADMINISTRATOR."/atelesis_docs/" . $newfilename)) {
						$filepath = JPATH_ADMINISTRATOR."/atelesis_docs/" . $newfilename;
					}
					
					foreach($cids as $cid) {
						
						$query = " INSERT INTO #__at_rma_downloads(rma_item_id,`status`, filename, is_airway_bill, uploaded_by) "
						.	" VALUES ('$cid','$status','$newfilename','$is_airway_bill','$uploaded_by'); ";
						$db->setQuery( $query );
						$db->query();
						
						JPluginHelper::importPlugin('atelesis','logs');
						$dispatcher 					=& JDispatcher::getInstance();
						$log->section 				= 'RMA_ITEM';
						$log->action_type 		= 'UPLOAD';  
						$log->action_by 			= $user->id;
						$log->action_remarks 	= "Upload $newfilename file on RMA Item using RMA Batch Update.";  
						$log->id							=	$cid;
						
						// Fire the onAfterStoreUser trigger
						$dispatcher->trigger('onAfterAction',  array($log));	
						
					}
					
				}
				else 
				{
					//$this->setError(JText::_('RMAs are not saved. File Upload is invalid for '. $file['name'].'. Please check your file type'));
					return false;
				}
				
			}
			
			// RMA Order
			if($rma_order_file['size'] > 0) {

				$allowedExts 	= array("pdf","jpg", "jpeg", "gif","png");
				$temp = explode(".", $rma_order_file["name"]);
				$extension = end($temp);
				
				if(in_array($extension, $allowedExts)) {
					
					$uploaded_by 	= $user->id;
					
					$rma_array 	= array();
					$filepath 	=	'';
					
					$newfilename	=	time().'-'.preg_replace("/\s+/","-",$rma_order_file["name"]);
					
					if(move_uploaded_file($rma_order_file["tmp_name"],JPATH_ADMINISTRATOR."/atelesis_docs/" . $newfilename)) {
						$filepath = JPATH_ADMINISTRATOR."/atelesis_docs/" . $newfilename;
					}
					
					foreach($cids as $cid) {
						
						$query = " INSERT INTO #__at_rma_downloads(rma_item_id,`status`, filename, is_airway_bill, uploaded_by) "
						.	" VALUES ('$cid','RMAORDER','$newfilename','$is_airway_bill','$uploaded_by'); ";
						$db->setQuery( $query );
						$db->query();
						
						JPluginHelper::importPlugin('atelesis','logs');
						$dispatcher 					=& JDispatcher::getInstance();
						$log->section 				= 'RMA_ITEM';
						$log->action_type 		= 'UPLOAD';  
						$log->action_by 			= $user->id;
						$log->action_remarks 	= "Upload $newfilename file on RMA Item using RMA Batch Update.";  
						$log->id							=	$cid;
						
						// Fire the onAfterStoreUser trigger
						$dispatcher->trigger('onAfterAction',  array($log));	
						
					}
					
				}
				else 
				{
					//$this->setError(JText::_('RMAs are not saved. File Upload is invalid for '. $file['name'].'. Please check your file type'));
					return false;
				}
				
			}
			
			
			
			// RMA Request
			if($rma_request_file['size'] > 0) {
				
				$allowedExts 	= array("pdf","jpg", "jpeg", "gif","png");
				$temp = explode(".", $rma_request_file["name"]);
				$extension = end($temp);
				
				if(in_array($extension, $allowedExts)) {
					
					$uploaded_by 	= $user->id;
					
					$rma_array 	= array();
					$filepath 	=	'';
					
					$newfilename	=	time().'-'.preg_replace("/\s+/","-",$rma_request_file["name"]);
					
					if(move_uploaded_file($rma_request_file["tmp_name"],JPATH_ADMINISTRATOR."/atelesis_docs/" . $newfilename)) {
						$filepath = JPATH_ADMINISTRATOR."/atelesis_docs/" . $newfilename;
					}
					
					foreach($cids as $cid) {
						
						$query = " INSERT INTO #__at_rma_downloads(rma_item_id,`status`, filename, is_airway_bill, uploaded_by) "
						.	" VALUES ('$cid','RMAREQUEST','$newfilename','$is_airway_bill','$uploaded_by'); ";
						$db->setQuery( $query );
						$db->query();
						
						JPluginHelper::importPlugin('atelesis','logs');
						$dispatcher 					=& JDispatcher::getInstance();
						$log->section 				= 'RMA_ITEM';
						$log->action_type 		= 'UPLOAD';  
						$log->action_by 			= $user->id;
						$log->action_remarks 	= "Upload $newfilename file on RMA Item using RMA Batch Update.";  
						$log->id							=	$cid;
						
						// Fire the onAfterStoreUser trigger
						$dispatcher->trigger('onAfterAction',  array($log));	
						
					}
					
				}
				else 
				{
					//$this->setError(JText::_('RMAs are not saved. File Upload is invalid for '. $file['name'].'. Please check your file type'));
					return false;
				}
				
			}
			
			
			// if ticked, remove the files, 
			$download	=& JModel::getInstance( 'AtelDownload','AtelmanModel');
			
			foreach($post['files_rma_item_id'] as $rma_item_id) :
			$tmp = $download->delete($rma_item_id);
			endforeach;
			
			
			foreach($cids as $cid) :
			
			$data['id'] = $cid;
			
			$qry = " SELECT * FROM #__at_rma_items WHERE id = '$cid' ";
				$db->setQuery( $qry );
				$rma = $db->loadObject();
			
			$rmacode = '';
			
			if(empty($post['status']))	{
				$data['status'] = $rma->status;
			}
			
			if(!$rma->rmacode) {
				$rmacode = 'N/A';

				if($rma->rma_assigned_date == '0000-00-00' ) {
					$data['rma_assigned_date'] = date("Y-m-d", time());
				}
			}
			
			if($data['status'] == 'receive') {
				
				$shipping_dur = 0;
				
				if($data['shipping_duration'])
				{
					$shipping_dur = (int) $data['shipping_duration'];
					$data['replacement_date'] = date("Y-m-d", (time() + $shipping_dur*86400));
				}
				else 
				{
					$shipping_dur = (int) $rma->shipping_duration;
					if($rma->replacement_date == '0000-00-00') {
						$data['replacement_date'] = date("Y-m-d", (time() + $shipping_dur*86400));
					} else {
						$data['replacement_date'] = $rma->replacement_date;
					}
				}
				
			}
			
			if( !$atelrmaitem->bind( $data ) )
			return false;
			
			
			
			if($atelrmaitem->store()) {
				
				JPluginHelper::importPlugin('atelesis','logs');
				$dispatcher =& JDispatcher::getInstance();
				$log->section 				= 'RMA_ITEM';
				$log->action_type 		= 'EDIT_SAVE';
				$log->action_by 			= $user->id;  
				$log->action_remarks 	= 'Saving Mass RMA Item(s) : RMA #'.(($data['rmacode'])?$data['rmacode']:$rmacode);
				$log->id							=	$cid;
				
				$before_update = json_encode($item);
				$after_update = json_encode($post);
				
				// Fire the onAfterStoreUser trigger
				$dispatcher->trigger('onAfterAction',  array($log, $before_update, $after_update) );
				
			}
			
			endforeach;
			
			return true;
		}
		
		
		
		
		/*
			*	
			*	Print RMA Download
			*	
		*/
		function prints($post)
		{
			$db =& JFactory::getDBO();
			
			if(empty($post['file_id'])) return false;
			
			$query = " SELECT filename FROM #__at_rma_downloads WHERE id IN (".implode(',', $post['file_id']).") ";
			$db->setQuery($query);
			$tmps = $db->loadResultArray();
			
			$pdf = new FPDI();
			
			foreach($tmps as $t) {
				$path = JPATH_ADMINISTRATOR.'/atelesis_docs/'.$t;
				
				/* Check Extensions */
				$info = pathinfo($path);
				
				switch($info["extension"]) {
					case 'pdf':
						
						$pageCount = $pdf->setSourceFile($path);
						for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
							$tplIdx = $pdf->ImportPage($pageNo,'/TrimBox');
							$s = $pdf->getTemplatesize($tplIdx);
							$pdf->AddPage($s['w'] > $s['h'] ? 'L' : 'P', array($s['w'], $s['h']));
							$pdf->useTemplate($tplIdx);
						}
						
					break;	
					case 'tiff':
					case 'jpg':
					case 'gif':
					case 'png':
						// add a page
						$pdf->AddPage();
						$pdf->Image($path, 0, 0, 0,0);
					break;
				}
				
			}
			
			$pdf->IncludeJS("print('false');");
			return $pdf->Output('allied_telesis.pdf','I');
		}
		
		
		/*
			*	
			*	Get RMA Request ID by RMA ID
			*	
		*/
		function getRMARequestData($by, $value)
		{
			$db =& JFactory::getDBO();
			
			$query = " SELECT rr.* FROM #__at_rma_items AS r "
								.	" LEFT JOIN #__at_rma_request AS rr ON rr.id = r.rma_request_id ";
			
			switch($by) {
				
				case 'rma_id':
					$query .= " WHERE r.id = '$value' ";
					break;
					
				case 'rma_number':
					$query .= " WHERE r.rmacode = '$value' ";
					$query .= " ORDER BY rr.created_date DESC ";
					break;
					
			}
			
			$db->setQuery($query);
			$result = $db->loadObject();
			
			return $result;
		}
		
		function getDataByRMARequestId($rma_request_id) {
			
			$db =& JFactory::getDBO();
			
			$query = " SELECT * , r.created_date as rma_created_date, ( SELECT r2.rmacode FROM #__at_rma_items AS r2 WHERE r2.customer_id = r.customer_id AND r2.invoice_no = r.invoice_no AND r2.replacement_sn = r.requested_sn ORDER BY r2.created_date DESC LIMIT 1) AS previous_rma_number "
								.	" FROM #__at_rma_items AS r "
								.	" LEFT JOIN #__at_products AS p ON p.id = r.product_id "
								.	" LEFT JOIN #__at_warranty_items AS w ON w.id = r.warranty_item_id "
								.	" WHERE r.rma_request_id = '$rma_request_id' "
								.	" ORDER BY p.product_no ASC, r.requested_sn ASC ";
								
			$db->setQuery($query);
			$results = $db->loadObjectList();
			
			return $results;
		}
		
		function getDataByRMANumber($rma_number) {
			
			$db =& JFactory::getDBO();
			
			$query = " SELECT * , r.created_date as rma_created_date, ( SELECT r2.rmacode FROM #__at_rma_items AS r2 WHERE r2.customer_id = r.customer_id AND r2.invoice_no = r.invoice_no AND r2.replacement_sn = r.requested_sn ORDER BY r2.created_date DESC LIMIT 1) AS previous_rma_number "
								.	" FROM #__at_rma_items AS r "
								.	" LEFT JOIN #__at_products AS p ON p.id = r.product_id "
								.	" LEFT JOIN #__at_warranty_items AS w ON w.id = r.warranty_item_id "
								.	" WHERE r.rmacode = '$rma_number' "
								.	" ORDER BY p.product_no ASC, r.requested_sn ASC ";

			$db->setQuery($query);
			$results = $db->loadObjectList();
			
			return $results;
		}
		
		/*
			*	
			*	DELETE DOWNLOAD ID
			*	
		*/
		
		function delete_files($post)
		{
			$db =& JFactory::getDBO();
			
			if(empty($post['file_id'])) return false;
			
			$query = " SELECT id, filename FROM #__at_rma_downloads WHERE id IN (".implode(',', $post['file_id']).") ";
			$db->setQuery($query);
			$tmps = $db->loadObjectList();
			
			foreach($tmps as $t) {
			
				$filename = $t->filename;
			
				$path = JPATH_ADMINISTRATOR.'/atelesis_docs/'.$filename;
				
				$query = " SELECT COUNT(id) FROM #__at_rma_downloads WHERE filename = '$filename' ";
					$db->setQuery( $query );
					$result = $db->loadResult();
				
				$query = "DELETE FROM #__at_rma_downloads WHERE id = '".$t->id."' ";
					$db->setQuery( $query );
					$db->query();
				
				// If this file is really only 1 in DB, remove it!
				if($result == 1) {
					
					if(file_exists($path)) { unlink($path);}
				
				}
				
			}
			
			return true;
		}
		
		/*
			*	
			*	EMAIL
			*	
		*/
		function emails($post)
		{
			$db =& JFactory::getDBO();
			
			if(empty($post['file_id'])) return false;
			if(empty($post['recipients'])) return false;
			
			$recipients = array();
			$rectmps = explode(';', $post['recipients']);
			$regex = '/^[a-zA-Z0-9_.+-]+@[a-zA-Z0-9-]+\.[a-zA-Z0-9-.]+$/i';
			
			foreach($rectmps as $email) {
				if ( preg_match( $regex, $email ) ) { 
					array_push($recipients,$email);
				}	
			}

			if(empty($recipients)) return false;
			
			$query = " SELECT filename FROM #__at_rma_downloads WHERE id IN (".implode(',', $post['file_id']).") ";
			$db->setQuery($query);
			$attachments = $db->loadResultArray();
			
			$subject = 'RMA Attachment';
			
			$body			=	'<img src="cid:logo_id" alt="logo" /><br />';
			
			$mail =&	JFactory::getMailer();
			
			/* Email */
			if(!empty($attachments)) {
				foreach($attachments as $a) {
					$mail->addAttachment(JPATH_ADMINISTRATOR.'/atelesis_docs/'.$a);
				}
			}
			
			$body .= 'Attachment as attached';
			
			$mail->IsHTML(true);
			$mail->setSender( array( 'RMA-AsiaPacific@alliedtelesis.com.sg', 'RMA Admin') );
			$mail->setSubject($subject);
			$mail->setBody($body);
			$mail->AddEmbeddedImage( JPATH_SITE.DS.'templates'.DS.'rhuk_milkyway'.DS.'images'.DS.'ATelesis_2color_web.png', 'logo_id', 'ATelesis_2color_web.png', 'base64', 'image/png' );
		
			$mail->addRecipient($recipients);
		
			return $mail->Send();
			
		}
	}
