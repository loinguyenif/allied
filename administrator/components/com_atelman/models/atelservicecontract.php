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
	class AtelmanModelAtelServiceContract extends JModel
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

			return true;
		}
		
		function save($post) 
		{
			
			$atelproduct =& JTable::getInstance('AtelServiceContract','Table');
			
			if( !$atelproduct->bind( $post ) ){
				return false;
			} 
			
			$atelproduct->id = $post['cid']; // if exist, it updates, otherwise, save new input

			return $atelproduct->store();
		}
		
		/*
			*	
			*	Submit Service Contract Creation
			*	
		*/
		function submitcontract($post)
		{
			$db =& JFactory::getDBO();
			
			$atelservicecontract=& JTable::getInstance('AtelServiceContract','Table');
			$atelservicecontractitem=& JTable::getInstance('AtelServiceContractItem','Table');
			
			$post['customer_id'] = $post['fullname_tmp'];
			
			$user = JFactory::getUser();
			
			if(!$user->guest) {
				$post['user_id'] = $user->id;
			}
			
			$post['expiry_date'] = ($post['expiry_date'])?date("Y-m-d", strtotime(str_replace("/","-",$post['expiry_date']))):'0000-00-00';
			
			if( !$atelservicecontract->bind( $post ) )
			return false;
			
			$tmp 							= 	$atelservicecontract->store();
			
			$row_id 					= 	$atelservicecontract->id; // new id for service contract id
			
			$arr_products 			= 	$post['print']; // all data is in here
			
			$total = count($arr_products);
			
			for($i = 1; $i <= $total;$i++) :
			
			$product_id 							= $arr_products[$i]['product_id'];
			$part_no 							=	$arr_products[$i]['product_no'];
			$model_no 							=	$arr_products[$i]['product_model'];
			$serial_no								= $arr_products[$i]['serial_no']; // either serial_no or serial_no_2
			$warranty_id 							=	$arr_products[$i]['warranty_id'];
			//$warranty_customer_id 		=	$arr_products[$i]['warranty_customer_id'];
			
			if(!isset($product_id)) {continue;}
			
			$atelservicecontractitem->id		=		'';
			$atelservicecontractitem->service_contract_id		=		$row_id;
			$atelservicecontractitem->warranty_id		=	$warranty_id;
			$atelservicecontractitem->serial_no						=		$serial_no;
			$atelservicecontractitem->part_no			=		$part_no;
			$atelservicecontractitem->model_no			=		$model_no;
			
			$atelservicecontractitem->store();
			
			endfor;
			
			return $row_id;
		}
		
		/*
			*	
			*	Update Service Contract Item
			*	
		*/
		function updateservicecontract($post)
		{
			$db =& JFactory::getDBO();
			$user = JFactory::getUser();
			
			$atelservicecontract =& JTable::getInstance('AtelServiceContract','Table');
			$atelservicecontractitem =& JTable::getInstance('AtelServiceContractItem','Table');
			
			$data = array();
			
			if($post['expiry_date']) {	
				$data['expiry_date'] 			= ($post['expiry_date'])?date("Y-m-d", strtotime(str_replace("/","-",$post['expiry_date']))):'0000-00-00';
			}
			
			if($post['start_date']) {	
				$data['start_date'] 			= ($post['start_date'])?date("Y-m-d", strtotime(str_replace("/","-",$post['start_date']))):'0000-00-00';
			}
			
			$data['id'] = $post['service_contract_id'];
			if(!empty($post['fullname_tmp'])) {
				$data['customer_id'] = $post['fullname_tmp'];
			}
			$data['service_contract_no'] = $post['service_contract_no'];
			$data['po_no'] = $post['po_no'];
			$data['cover_length'] = $post['cover_length'];
			$data['service_type'] = $post['service_type'];
			$data['client_name'] = $post['client_name'];
			$data['remarks'] = $post['remarks'];
			
			if( !$atelservicecontract->bind( $data ) )
			return false;
			
			$serial_no = $post['serial_no'];
			
			$query = " SELECT p.*, wi.serial_no, wi.id AS warranty_id FROM #__at_products AS p " .
					" LEFT JOIN #__at_warranty_items AS wi ON wi.product_id = p.id   " .
					" WHERE wi.serial_no = '".$serial_no."' LIMIT 1 ";
					
			$db->setQuery($query);
			$tmps = $db->loadObject();
			
			$itemdata = array();
			$itemdata['id']				=	$post['cid'];
			$itemdata['serial_no'] 	= $post['serial_no'];
			$itemdata['part_no'] 	= $post['part_no'];
			$itemdata['model_no'] 	= $post['model_no'];
			
			if($tmps) { // if system has for this serial_no in warranty table, please update to this.
				
				$itemdata = array();
				$itemdata['id']				=	$post['cid'];
				$itemdata['warranty_id'] 	= $tmps->warranty_id;
				$itemdata['serial_no'] 	= $tmps->serial_no;
				$itemdata['part_no'] 	= $tmps->product_no;
				$itemdata['model_no'] 	= $tmps->model_no;
				
			}
			
			if( !$atelservicecontractitem->bind( $itemdata ) )
				return false;
				
			$result = $atelservicecontractitem->store();
				
			if($atelservicecontract->store()) {
				
				JPluginHelper::importPlugin('atelesis','logs');
				$dispatcher =& JDispatcher::getInstance();
				$log->section 				= 'SERVICE_CONTRACT_ITEM';
				$log->action_type 		= 'EDIT_SAVE';
				$log->action_by 			= $user->id;  
				$log->action_remarks 	= 'Saving Service Contract : #'.(($data['service_contract_no'])?$data['service_contract_no']:'');
				$log->id							=	$cid;
				
				$before_update = json_encode($item);
				$after_update = json_encode($post);
				
				// Fire the onAfterStoreUser trigger
				$dispatcher->trigger('onAfterAction',  array($log, $before_update, $after_update) );
				
			}
			
			
			return true;
		}
		
		
		
		
		/*
			*	
			*	Print Service Contract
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
			*	Get Service Contract ID
			*	
		*/
		function getServiceContractData($by, $value)
		{
			$db =& JFactory::getDBO();
			
			$query = " SELECT s.*, u.name, u.email, u.address, u.contact_name, u.zipcode, u.city, u.state, u.telephone, u.fax FROM #__at_service_contract_product_xref AS si "
					.	" LEFT JOIN #__at_service_contract AS s ON s.id = si.service_contract_id "
					.	" LEFT JOIN #__users AS u ON u.customer_id = s.customer_id ";
			
			switch($by) {
				
				case 'service_contract_id':
					$query .= " WHERE s.id = '$value' ";
					break;
					
			}
			
			$db->setQuery($query);
			$result = $db->loadObject();
			
			return $result;
		}
		
		function getDataByServiceContractId($service_contract_id) {
			
			$db =& JFactory::getDBO();
			
			$query = " SELECT *  "
						.	" FROM #__at_service_contract_product_xref AS si "
						.	" WHERE si.service_contract_id = '$service_contract_id' "
						.	" ORDER BY si.serial_no ASC ";
								
			$db->setQuery($query);
			$results = $db->loadObjectList();
			
			return $results;
		}
		
		function getCustomerDataByCustomerID($customer_id) {
			
			$db =& JFactory::getDBO();
			
			$query = " SELECT * "
					.	" FROM #__users AS u "
					.	" WHERE u.customer_id = '$customer_id' ";

			$db->setQuery($query);
			$results = $db->loadObject();
			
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
