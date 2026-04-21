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
	jimport( 'joomla.user.helper' );
	
	/**
		* @package		Joomla
		* @subpackage	Search
	*/
	class AtelmanModelAtelEndUser extends JModel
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
		
		function checkEndUserUsername($post) {
			
			$username = $post['username'];
			
			$db =& JFactory::getDBO();
			
			$query = "	SELECT e.*, u.name AS customer_name FROM #__at_endusers AS e " .
							 "	LEFT JOIN #__users AS u ON u.customer_id = e.customer_id WHERE e.username = '$username' LIMIT 1 ";
			$db->setQuery($query);
			$data = $db->loadAssoc();

			if(empty($data)) { return false; } 
			
			$data['customer'] = $data['customer_id'].'|'.$data['customer_name'];
			
			return $data;
		}
		
		
		function matchUserAndPasscode($post) {
			
			$db =& JFactory::getDBO();
			
			$username = $post['username'];
			
			$query = "	SELECT * FROM #__at_endusers AS e " .
									" WHERE e.username = '$username' LIMIT 1 ";
									
				$db->setQuery($query);
				$enduser = $db->loadAssoc();
			
			jimport('joomla.user.helper');
			
			$parts	= explode( ':', $enduser['code'] );
			$crypt	= $parts[0];
			$salt	= @$parts[1];
			
			$testcrypt = JUserHelper::getCryptedPassword($post['code'], $salt);
			
			if ($crypt == $testcrypt) {
				
				return $enduser;
			}
			else
			{
				return false;
			}
		}
		
		
		/*
			function updateParticular
			
			Update End User Detail
			
		*/
		function updateParticular($post) {
			
			$db =& JFactory::getDBO();
			
			$id			=	$post['id'];
			
			$array = array();
			
			$fields = array('ship_name','ship_address1', 'ship_zip','ship_city','ship_country','ship_telephone','ship_fax',
											'contact_name','contact_telephone','contact_mobile','contact_fax');
			
			foreach($fields as $field) {
				$array[] = $field.' = '.$db->Quote($post[$field]);
			}
			
			$query = "	UPDATE #__at_endusers SET " . implode(",", $array) .
									" WHERE id = '$id' LIMIT 1 ";
									
				$db->setQuery($query);
				$enduser = $db->loadObject();
			
		}
		
		
		/*
			function saveEndUserForm($post)
			
			Return RXXXXYYY
			
			Where R, start letter.
			XXXX , last 4 digits from Customer ID and
			YYY , running number.
		*/
		function saveEndUserForm($post)
		{
			$db =& JFactory::getDBO();
			
			$atelenduser =& JTable::getInstance('AtelEndUser','Table');
			
			$customer_id = $post['customer_id'];
			
			$customer_no4 = 'R'.substr($customer_id, -4);
			
			if(empty($post['id'])) {
				/* check counter */
				$query = " SELECT * FROM #__at_endusers_counter WHERE enduser_var = '$customer_no4' LIMIT 1 ";
				$db->setQuery($query);
				$result = $db->loadObject();
			
				if(empty($result)) {
					$query = " INSERT INTO #__at_endusers_counter VALUES('','$customer_no4','1')";
					$db->setQuery($query);
					$db->query();
					
					$result->counter = 1;
					
					} else {
					
					$query = " UPDATE #__at_endusers_counter SET counter = counter + 1 WHERE enduser_var = '$customer_no4' ";
					$db->setQuery($query);
					$db->query();
					
					$result->counter += 1;	
					
				}
			
				$post['customer_id']			=	$customer_id;
				$post['ship_enduser_id'] 	= $customer_no4.sprintf('%03d', $result->counter);

			}
			
			$post['contact_email']		=	$post['ship_email'];
			$post['email']						=	$post['ship_email'];
			
			if(!empty($post['code'])) {
				$salt  = JUserHelper::genRandomPassword(32);
				$crypt = JUserHelper::getCryptedPassword($post['code'], $salt);
				$password = $crypt.':'.$salt;
			
				$post['code'] = $password;
			} else {
				unset($post['code']);
				unset($post['code2']);
			}
			
			if( !$atelenduser->bind( $post ) )
      return false;
			
			$atelenduser->store();
			
			$post['id'] = $atelenduser->id;
			
			return $post;
		}
		
		
		/*********************************************
			*	
			*	Submit RMA 
			*	
		*************************************************/
		
		function submitrmaEndUser()
		{
			$db =& JFactory::getDBO();
			
			$atelrmarequest=& JTable::getInstance('AtelRMARequest','Table');
			$atelrmaitem =& JTable::getInstance('AtelRMAItem','Table');
			$atelwarrantyitem =& JTable::getInstance('AtelWarrantyItem','Table');
			
			/* Get End User Data */
			$session =& JFactory::getSession();
			$enduser_data = $session->get('enduser_data'); 
			
			$contact_email = $enduser_data['email'];
			
			if(empty($enduser_data['customer_id'])) { // Existing End User
				
				$query = " SELECT e.*, u.name AS company_name FROM #__at_endusers AS e " 
								. "	LEFT JOIN #__users AS u ON u.customer_id = e.customer_id "
								. "	WHERE e.contact_email = '$contact_email' LIMIT 1 ";
								
				$db->setQuery( $query );
				$enduser = (array) $db->loadObject();

			} else { // Newly Created
			
				$query = " SELECT name AS company_name FROM #__users " 
								. "	WHERE customer_id = '".$enduser_data['customer_id']."' LIMIT 1 ";
								
				$db->setQuery( $query );
				$enduser = (array) $db->loadObject();
				
			}
			
			$enduser_data = array_merge($enduser_data, $enduser);
			$session->set('enduser_data', $enduser_data);
			
			$tmpdata = array();
			$tmpdata['user_id'] = 0;
			$tmpdata['fullname'] = $enduser_data['company_name']; // company
			$tmpdata['contact_name'] = $enduser_data['contact_name'];
			$tmpdata['address'] = $enduser_data['ship_address1'];
			$tmpdata['city'] = $enduser_data['ship_city'];
			$tmpdata['state'] = '';
			$tmpdata['postal_code'] = $enduser_data['ship_zip'];
			$tmpdata['country'] = $enduser_data['ship_country'];
			$tmpdata['telephone'] = $enduser_data['ship_telephone'];
			$tmpdata['fax'] = $enduser_data['ship_fax'];
			$tmpdata['email'] = $enduser_data['contact_email'];
			
			if( !$atelrmarequest->bind( $tmpdata ) )
			return false;
			
			$tmp 							= 	$atelrmarequest->store();
			$row_id 					= 	$atelrmarequest->id; // new id for rma request id

			$arr_products 			= 	$enduser_data['print']; // all data is in here
			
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
			$atelrmaitem->customer_id				=		$warranty_customer_id;
			$atelrmaitem->requested_sn			=		$serial_no;
			$atelrmaitem->product_id				=		$product_id;
			$atelrmaitem->replacement_pn		=		$product_no;
			// new field
			//$atelrmaitem->ship_to						=		$enduser_data['ship_enduser_id'];
			
			//ifoundries added : 25 May 2017 : check current RMA 
			$prefix = '';
			switch($wstatus) {
				case 'IN':
				case 'DOA':
				$prefix = 'T60';
				break;
				case 'OUT':
				break;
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
				
			}
			else {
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
			
			$query = " UPDATE #__at_endusers SET sbmt_later = '' WHERE contact_email = '$contact_email' ";
				$db->setQuery( $query );
				$db->query();
			
			return $row_id;
		}
		
		function saveAndSubmitLater() {
		
			$db =& JFactory::getDBO();
			
			/* Get End User Data */
			$session =& JFactory::getSession();
			$enduser_data = $session->get('enduser_data'); 
			
			$data = json_encode($enduser_data['print']);

			$query = " UPDATE #__at_endusers SET sbmt_later = '$data' WHERE username = '".$enduser_data['username']."' ";

				$db->setQuery( $query );
				$db->query();

			return true;
		}
		
		
		function getSerialNoEndUser($postdata) {
			
			if(empty($postdata)) return false;

			$db =& JFactory::getDBO();
			$session =& JFactory::getSession();
			
			$enduser_data 		= $session->get('enduser_data');
			$keyword 					= $postdata['keyword'];
			
			// Must based Customer ID from EndUser Detail DB
			$query = " SELECT u.customer_id, u.country_id, u.gid FROM #__at_endusers AS e "
								.	" LEFT JOIN #__users AS u ON u.customer_id = e.customer_id "
								. " WHERE u.customer_id = ". $db->quote($enduser_data['customer_id']). " LIMIT 1 ";
								
			$db->setQuery( $query );
			$tmpobj = $db->loadObject();
			
			$customer_id 		= 	$tmpobj->customer_id;
			$country_id 		= 	$tmpobj->country_id;
			$group_id 			= 	$tmpobj->gid; // 23	= Manager, 24 = Distributor
			
			$where = array();
			
			if($group_id == 23) { // Manager can see Distributor on that country
				
				$query = " SELECT customer_id FROM #__users WHERE country_id = ". $country_id;
				$db->setQuery( $query );
				$arrtmp = $db->loadResultArray();
				
				$where[] = ' w.customer_id IN ('. $db->Quote(implode('\',\'',$arrtmp), false).') ';
				
			} 
			else if($group_id == 24)
			{
				
				$where[] = ' w.customer_id = '. $db->Quote($customer_id,false);
				
			}
			
			$where[] = ' w.customer_id != \'\' ';
			
			$keyword = strtolower($keyword);
			$keywordEscaped = $db->Quote( $db->getEscaped( $keyword, true ), false );
			
			$serial_no_qry = " (CASE "
			.	" WHEN w.serial_no_2 != '' THEN LOWER(w.serial_no_2) "
			.	" WHEN w.serial_no != '' THEN LOWER(w.serial_no) "
			.	" ELSE 0 "
			. " END) ";
			
			$where_case = $serial_no_qry . " LIKE ".$keywordEscaped;
			
			$where[] = $where_case;
			
			// get latest purchase_date
			//$where_case2 = " (CASE "
			//.	" WHEN serial_no_2 != '' THEN LOWER(serial_no_2) "
			//.	" WHEN serial_no != '' THEN LOWER(serial_no) "
			//.	" ELSE 0 "
			//. " END) LIKE ".$keywordEscaped;
			
			//$where[] = " w.purchase_date = ( SELECT MAX(purchase_date) FROM #__at_warranty_items WHERE ".$where_case2." ) ";
			
			$where = ( count( $where ) ? ' WHERE (' . implode( ') AND (', $where ) . ')' : '' );
			
			$query = " SELECT w.* , p.product_no, p.model_no, ( SELECT r2.rmacode FROM #__at_rma_items AS r2 WHERE r2.customer_id = w.customer_id AND r2.invoice_no = w.invoice_no ORDER BY r2.created_date DESC LIMIT 1) AS previous_rma_number "
			.	"	FROM #__at_warranty_items AS w "
			.	" LEFT JOIN #__at_products AS p ON p.id = w.product_id "
			. $where
			. " LIMIT 30 ";
			
			$db->setQuery( $query );
			$rows = $db->loadObjectList();	
			
			return $rows;
		}
		
		function getCompanyList($postdata) {
			
			if(empty($postdata)) return false;

			$db =& JFactory::getDBO();
			$session =& JFactory::getSession();
	
			$keyword 					= strtolower($postdata['keyword']);
			$keywordEscaped = $db->Quote($db->getEscaped( $keyword, true ), false );
			$keywordEscaped2 = $db->Quote($db->getEscaped( $keyword, true ), false );
			
			$select = " SELECT u.customer_id, u.name FROM #__users AS u ";
			switch($postdata['search_by']) {
				case 'company':
					// Must based Customer ID from EndUser Detail DB
					$query = 	$select
									. " WHERE LOWER(u.name) LIKE ".$keywordEscaped." AND u.gid IN(23,24); "; // distributor and manager
				break;
				case 'serial_no':
					// Must based Customer ID from EndUser Detail DB
					$query = $select
						 . " LEFT JOIN #__at_warranty_items AS w ON u.customer_id = w.customer_id "
						 . " WHERE (LOWER(w.serial_no) = ". $keywordEscaped2." OR LOWER(w.serial_no_2) = ". $keywordEscaped2.") AND u.gid IN(23,24) GROUP BY u.customer_id; "; // distributor and manager
						 
				break;
				default:
					return false;
				break;
			}
			
			$db->setQuery( $query );
			$rows = $db->loadObjectList();

			$company_list = array();
			
			if(!empty($rows)) {
				foreach($rows as $r) :
					$company_list[] = '<a href="javascript:void(0)" onclick="javascript:chooseCompany(\''.$r->customer_id.'\',\''.addslashes($r->name).'\')">'.$r->name.' <br />';
				endforeach;
			} else {
				$company_list[] = '<a href="javascript:void(0)">Company Does not Exist</a>';
			}
			
			return implode("",$company_list);
		}
		
		function submitRMAConfirmationMailEndUser($id) {
			
			global $mainframe;
			
			$db 				= 	JFactory::getDBO();	
			$session =& JFactory::getSession();
			$post = $session->get('enduser_data'); 
			
			$customer_id = $post['customer_id'];
			$company_name = $post['company_name'];
			
			$recipients = array($post['contact_email']);
			$bcc_recipients = array();
			
			array_push($bcc_recipients, 'RMA-AsiaPacific@alliedtelesis.com.sg');
			//rray_push($bcc_recipients, 'ajs6683@yahoo.com');
			array_push($bcc_recipients, 'ata-webadmin@alliedtelesis.com.sg');
			
			// helper
			$helper	= new ATelmanHelper();
			
			$image_embed			=	'<img src="cid:logo_id" alt="logo" /><br />';
			$image_not_embed 	=	'<img src="'.JPATH_SITE.DS.'templates'.DS.'rhuk_milkyway'.DS.'images'.DS.'ATelesis_2color_web.png" alt="logo"><br />';
			
			$subject =	$mainframe->getCfg('sitename').' - Your RMA Request has been submitted';
			$body = '<div style="padding:10px 0;">Thank you for your submission. We or our partner/distributor will get back to you as soon as possible.</div>';
			
			$body	.= '<div style="margin-bottom:10px;">Requestor\'s Details:</div>';
			$body	.= '<table cellpadding="1" cellspacing="1" border="1" >';
			$body	.= '<tr><td>Distributor</td><td>'.$company_name.'&nbsp;</td></tr>';
			$body	.= '<tr><td>Company</td><td>'.$post['ship_name'].'&nbsp;</td></tr>';
			$body	.= '<tr><td>Contact</td><td>'.$post['contact_name'].'&nbsp;</td></tr>';
			$body	.= '<tr><td>Address</td><td>'.$post['ship_address1'].'&nbsp;</td></tr>';
			$body	.= '<tr><td>City</td><td>'.$post['ship_city'].'&nbsp;</td></tr>';
			$body	.= '<tr><td>State/Province</td><td>N/A</td></tr>';
			$body	.= '<tr><td>ZIP/Postal Code</td><td>'.$post['ship_zip'].'&nbsp;</td></tr>';
			$body	.= '<tr><td>Country/Region</td><td>'.$post['ship_country'].'&nbsp;</td></tr>';
			$body	.= '<tr><td>Telephone</td><td>'.$post['ship_telephone'].'&nbsp;</td></tr>';
			$body	.= '<tr><td>Fax</td><td>'.$post['ship_fax'].'&nbsp;</td></tr>';
			$body	.= '<tr><td>E-mail</td><td>'.$post['ship_email'].'&nbsp;</td></tr>';
			$body	.= '</table>';
			$body	.= '<div style="padding:10px 0;">Requested Item(s):</div>';
			
			// get status
			$stats = array();
			$query = " SELECT * FROM #__at_rma_status ";
			$db->setQuery( $query );
			$statuses = $db->loadObjectList();
			
			foreach($statuses as $s) :
			$stats[$s->status_code] = $s->status_name;
			endforeach;				
			
			$rma_id = 0;
			
			$query = " SELECT r.*, w.product_id, w.serial_no, w.serial_no_2, w.so_no, w.expired_date, w.expired_date_manual, w.extended_expired_date, w.purchase_date , "
			.	" ( SELECT r2.rmacode FROM #__at_rma_items AS r2 WHERE r2.customer_id = r.customer_id AND r2.so_no = r.so_no AND r2.replacement_sn = r.requested_sn ORDER BY r2.created_date DESC LIMIT 1) AS previous_rma_number "
			.	" FROM #__at_rma_items AS r "
			.	" LEFT JOIN #__at_warranty_items AS w ON w.id = r.warranty_item_id "
			.	" LEFT JOIN #__at_products AS p ON p.id = w.product_id "
			.	" WHERE r.rma_request_id = '$id' "
			. " ORDER BY p.product_no ASC, r.requested_sn ASC ";
			
			$db->setQuery( $query );
			$rows = $db->loadObjectList();
			
			$column	.= '<table cellpadding="1" cellspacing="1" border="1" >';
			$column .= '<tr>';
			$column .= '	<td>RMA Number</td>';
			$column .= '	<td>Status</td>';
			$column .= '	<td>Part Number</td>';
			$column .= '	<td>Model Number</td>';
			$column .= '	<td>Serial Number</td>';
			$column .= '	<td>Fault Description</td>';
			
			$column_1 = '	<td>SO Number</td>';
			$column_1 .= '	<td>Invoice Number</td>';
			$column_1 .= '	<td>Ship Date</td>';
			$column_1 .= '	<td>Expiry Date</td>';
			
			$column_2 .= '	<td>Request Date</td>';
			$column_2 .= '	<td>Warranty</td>';
			$column_2 .= '	<td>Previous RMA Number</td>';
			$column_2 .= '	<td>Remarks</td>';
			$column_2 .= '</tr>';
			
			$body_iw = $body.$column.$column_2; // DOA or IN body
			$body_oow = $body.$column.$column_2; // OUT body
			$body_all = $body.$column.$column_2; // ALL
			$body_iw_admin = $body.$column.$column_1.$column_2;
			$body_oow_admin = $body.$column.$column_1.$column_2;

			$oow_items_exist = 0;
			$iw_items_exist = 0;
			
			foreach($rows as $r) :
			
			$rma_id = $r->id; // RMA ID
			
			// expiry date
			$expiry_date = $r->expired_date;
			if($r->extended_expired_date != '0000-00-00') $expiry_date = $r->extended_expired_date;
			if($r->expired_date_manual != '0000-00-00') $expiry_date = $r->expired_date_manual;
			
			if(!empty($r->replacement_pn)) {
				$model_no = $helper->getProductByPartNumber($r->replacement_pn)->model_no;
				$product_no = $r->replacement_pn;
				} else {
				$model_no = $helper->getItemById('products',$r->product_id)->model_no;
				$product_no = $helper->getItemById('products',$r->product_id)->product_no;
			}
			
			$tmpbody 	= '<tr>';
			$tmpbody 	.= '<td>'.(($r->status != 'open')?$r->rmacode:'TBA').'</td>';
			$tmpbody 	.= '<td>'.$stats[$r->status].'</td>';
			$tmpbody 	.= '<td>'.$product_no.'&nbsp;</td>';
			$tmpbody 	.= '<td>'.$model_no.'&nbsp;</td>';
			$tmpbody 	.= '<td>'.(($r->serial_no_2)?$r->serial_no_2:$r->serial_no).'&nbsp;</td>';
			$tmpbody 	.= '<td>'.$r->description.'&nbsp;</td>';
			
			$tmpbody_1 	= '<td>'.$r->so_no.'&nbsp;</td>';
			$tmpbody_1 .= '<td>'.$r->invoice_no.'&nbsp;</td>';
			$tmpbody_1 	.= '<td>'.date("d M Y",strtotime($r->purchase_date)).'&nbsp;</td>';
			$tmpbody_1 	.= '<td>'.date("d M Y",strtotime($expiry_date)).'&nbsp;</td>';
			
			$tmpbody_2 	= '<td>'.date("d M Y",strtotime($r->created_date)).'&nbsp;</td>';
			$tmpbody_2 	.= '<td>'.$r->warranty_status.'&nbsp;</td>';
			$tmpbody_2 	.= '<td>'.(isset($r->previous_rma_number)?$r->previous_rma_number:'N/A').'&nbsp;</td>';
			$tmpbody_2 	.= '<td>'.$r->remarks.'&nbsp;</td>';
			$tmpbody_2 	.= '</tr>';
			
			if(strtoupper($r->warranty_status) == 'IN' || strtoupper($r->warranty_status) == 'DOA') {
				$body_iw .= $tmpbody.$tmpbody_2;
				$body_iw_admin .= $tmpbody.$tmpbody_1.$tmpbody_2;
				$iw_items_exist = 1;
			}
			
			if(strtoupper($r->warranty_status) == 'OUT' ) {
				$body_oow .= $tmpbody.$tmpbody_2;
				$body_oow_admin .= $tmpbody.$tmpbody_1.$tmpbody_2;
				$oow_items_exist = 1;
			}
			
			$body_all .= $tmpbody.$tmpbody_1.$tmpbody_2;
			endforeach;
			
			$closebody	= '</table>';
			$closebody .= "<div style=\"padding:10px 0;\">Please send back only bare faulty unit to:<br /><br />Allied Telesis Asia Pacific Pte Ltd<br />RMA Store<br />4th floor<br />11 Tai Seng Link<br />Singapore 534182<br /><br />ATTN: AMY TCHIN<br />DEPT:RMA<br /></div>";
			$closebody	.= '<div style="padding:10px 0;">Regards,</div>';
			$closebody	.= '<div style="padding:10px 0;">Allied Telesis Asia Pacific</div>';
			
			$body_iw .= $closebody;
			$body_iw_admin .= $closebody;
			$body_oow .= $closebody;
			$body_oow_admin .= $closebody;
			$body_all .= $closebody;
			
			$timetext = time().$rma_id;
			
			$this->createOriginalPDF($timetext, $image_not_embed.$body_all);
			
			/* Need to send the PDF from RMA Support to RMA Internal Server - START */
			/**/
			/* END */
			
			foreach($rows as $r) :
			$this->insertOriginalRMA($timetext, $r->id);
			endforeach;
			
			$body_iw = $image_embed.$body_iw;
			$body_oow = $image_embed.$body_oow;
			
			if($iw_items_exist) {
				
				$mail 			=&	JFactory::getMailer();
				$mail_a 		=&	JFactory::getMailer();
				
				// IN or DOA body
				$mail->IsHTML(true);
				$mail->setSender( array( 'RMA-AsiaPacific@alliedtelesis.com.sg', 'RMA Admin' ));
				$mail->setSubject($subject);
				$mail->setBody($body_iw);
				$mail->AddEmbeddedImage( JPATH_SITE.DS.'templates'.DS.'rhuk_milkyway'.DS.'images'.DS.'ATelesis_2color_web.png', 'logo_id', 'ATelesis_2color_web.png', 'base64', 'image/png' );
				$mail->addRecipient($recipients);
				$result = $mail->Send();
				
				if(!empty($bcc_recipients)) {
					$mail_a->IsHTML(true);
					$mail_a->setSender( array( 'RMA-AsiaPacific@alliedtelesis.com.sg', 'RMA Admin' ));
					$mail_a->setSubject($subject);
					$mail_a->setBody($body_iw_admin);
					$mail_a->AddEmbeddedImage( JPATH_SITE.DS.'templates'.DS.'rhuk_milkyway'.DS.'images'.DS.'ATelesis_2color_web.png', 'logo_id', 'ATelesis_2color_web.png', 'base64', 'image/png' );
					$mail_a->addRecipient($bcc_recipients);
					$result = $mail_a->Send();
				}
				
			}
			
			
			
			if($oow_items_exist) {
				
				$mail2			=&	JFactory::getMailer();
				$mail2_a			=&	JFactory::getMailer();
				
				// OUT body
				$mail2->IsHTML(true);
				$mail2->setSender( array( 'RMA-AsiaPacific@alliedtelesis.com.sg', 'RMA Admin' ));
				$mail2->setSubject($subject);
				$mail2->setBody($body_oow);
				$mail2->AddEmbeddedImage( JPATH_SITE.DS.'templates'.DS.'rhuk_milkyway'.DS.'images'.DS.'ATelesis_2color_web.png', 'logo_id', 'ATelesis_2color_web.png', 'base64', 'image/png' );
				$mail2->addRecipient($recipients);
				$result = $mail2->Send();
				
				if(!empty($bcc_recipients)) {
					$mail2_a->IsHTML(true);
					$mail2_a->setSender( array( 'RMA-AsiaPacific@alliedtelesis.com.sg', 'RMA Admin' ));
					$mail2_a->setSubject($subject);
					$mail2_a->setBody($body_oow_admin);
					$mail2_a->AddEmbeddedImage( JPATH_SITE.DS.'templates'.DS.'rhuk_milkyway'.DS.'images'.DS.'ATelesis_2color_web.png', 'logo_id', 'ATelesis_2color_web.png', 'base64', 'image/png' );
					$mail2_a->addRecipient($bcc_recipients);
					$result = $mail2_a->Send();
				}
				
			}

			return true;
			
		}
		
		private static function createOriginalPDF($txtstring, $text) {
			
			require_once JPATH_ROOT . '/mpdf60/mpdf.php';
			
			$mpdf=new mPDF('c','A4-L');
			
			$mpdf->WriteHTML($text);
			
			$mpdf->Output(JPATH_ADMINISTRATOR.'/atelesis_docs/RMA-'.$txtstring.'.pdf', 'F');
			
		}
		
		private static function insertOriginalRMA($txtstring, $rma_id) {
			
			$db 				= 	JFactory::getDBO();	
			
			$query = " INSERT INTO #__at_rma_downloads(rma_item_id, `status`, filename, uploaded_by) VALUES(
			'$rma_id','RMAREQUEST','RMA-".$txtstring.".pdf','0')";
			$db->setQuery( $query );
			$db->query();
			
		}
		
		public static function logoutUser() {
			
			$session 		=& JFactory::getSession();
			$post 			= $session->get('enduser_data');
			$db 				= 	JFactory::getDBO();	
			$now				=		date("Y-m-d H:i:s");
			$query 			= 	" UPDATE #__at_endusers SET lastVisit = '$now' WHERE username = '".$post['username']."' ";
				$db->setQuery( $query );
				$db->query();
			
			$session->destroy();
			
			return true;
			
		}
	}
