<?php

/**
 * @version		$Id: controller.php 14401 2010-01-26 14:10:00Z louis $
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
defined('_JEXEC') or die('Restricted access');

jimport('joomla.application.component.controller');

/**
 * @package		Joomla
 * @subpackage	Atelman
 */

class ATelmanController extends JController
{
	function display()
	{
		$view   = &$this->getView('WarrantyReg');
		//$view->setModel( $model, true );
		$view->setLayout($layout);
		$view->display();
	}
	function warrantyreg()
	{
		$layout = JRequest::getVar('layout', 'default');

		$view   = &$this->getView('WarrantyReg');
		//$view->setModel( $model, true );
		$view->setLayout($layout);
		$view->display();
	}

	function rmarequest()
	{

		$layout = JRequest::getVar('layout', 'default');

		$view   = &$this->getView('RMARequest');
		$model	= &$this->getModel('AtelRMARequest');

		$view->setLayout($layout);
		$view->setModel($model, true);
		$view->display();
	}

	function checkrequestpage()
	{
		$layout = JRequest::getVar('layout', 'default');

		$view   = &$this->getView('CheckStatus');
		$model	= &$this->getModel('AtelCheckRequest');

		$view->setLayout($layout);
		$view->setModel($model, true);
		$view->display();
	}

	/*
		*
		*	---------------------------- Phase 3 STARTS HERE -----------------------
		*
		*/
	function enduserrmarequest()
	{

		$layout = JRequest::getVar('layout', 'default');

		$view   = &$this->getView('EndUser');
		$model	= &$this->getModel('AtelEndUser');

		$view->setLayout($layout);
		$view->setModel($model, true);
		$view->display();
	}

	/*
		* STEP 1 - CHECK USER EMAIL
		*/
	function checkEndUserLogin()
	{

		$post		=	JRequest::get('post');

		$model	= &$this->getModel('AtelEndUser');

		if ($result = $model->matchUserAndPasscode($post)) {

			// Session Start after Step 1 (check Email)
			$session = &JFactory::getSession();
			$session->set('enduser_data', $result);

			$msg = JText::_('You are successfully logged-in.');
			$link = 'index.php?option=com_atelman&task=insertRMADetail';
		} else {

			$msg = JText::_('Please insert correct Email Address and Password');
			$link = 'index.php?option=com_atelman&task=enduserrmarequest';
		}

		$this->setRedirect($link, $msg);
	}


	/*
		*	------------- END USER DETAIL FORM page
		*/

	function editEndUserDetail()
	{

		$session = &JFactory::getSession();
		$enduser_data = $session->get('enduser_data');

		if (empty($enduser_data)) {
			$msg = JText::_('Please insert your username to submit RMA');
			$link = 'index.php?option=com_atelman&task=enduserrmarequest';
			$this->setRedirect($link, $msg);
		} else {
			$layout = JRequest::getVar('layout', 'endusereditform');

			$view   = &$this->getView('EndUser');
			$model	= &$this->getModel('AtelEndUser');

			$view->setLayout($layout);
			$view->setModel($model, true);
			$view->display();
		}
	}

	function insertEndUserDetail()
	{

		$layout = JRequest::getVar('layout', 'enduserform');

		$view   = &$this->getView('EndUser');
		$model	= &$this->getModel('AtelEndUser');

		$view->setLayout($layout);
		$view->setModel($model, true);
		$view->display();
	}

	/* Edit Profile */
	function saveEditEndUserForm()
	{

		$post		=	JRequest::get('post');

		$model	= &$this->getModel('AtelEndUser');

		// Session Start
		$session = &JFactory::getSession();
		$session->set('enduser_data', $post);

		$password = trim($post['code']);
		$cpassword = trim($post['code2']);

		if (!empty($password) || !empty($cpassword)) {

			if ($password != $cpassword) {
				$msg = JText::_('Your password does not match.');
				$link = 'index.php?option=com_atelman&task=editEndUserDetail';
				$this->setRedirect($link, $msg);
				return;
			}
		}

		if ($result = $model->saveEndUserForm($post)) {
			$msg = JText::_('Your information are saved.');
			$link = 'index.php?option=com_atelman&task=insertRMADetail';
		} else {
			$msg = JText::_('Saving Error!');
			$link = 'index.php?option=com_atelman&task=editEndUserDetail';
		}

		$this->setRedirect($link, $msg);
	}

	/* First time Registration */
	function saveEndUserForm()
	{

		$post		=	JRequest::get('post');

		// Session Start
		$session = &JFactory::getSession();
		$session->set('enduser_data', $post);

		// match password?
		$password = trim($post['code']);
		$cpassword = trim($post['code2']);
		if ($password != $cpassword) {
			$msg = JText::_('Your password does not match.');
			$link = 'index.php?option=com_atelman&task=insertEndUserDetail';
			$this->setRedirect($link, $msg);
			return;
		}

		$model	= &$this->getModel('AtelEndUser');

		// Check Username is exist
		if ($result = $model->checkEndUserUsername($post)) {
			$msg = JText::_('Username has been taken. Please use different username.');
			$link = 'index.php?option=com_atelman&task=insertEndUserDetail';
			$this->setRedirect($link, $msg);
			return;
		}

		if ($result = $model->saveEndUserForm($post)) {
			$session->set('enduser_data', $result);
			$msg = JText::_('Your information are saved.');
			$link = 'index.php?option=com_atelman&task=insertRMADetail';
		} else {
			$msg = JText::_('Saving Error!');
			$link = 'index.php?option=com_atelman&task=insertEndUserDetail';
		}

		$this->setRedirect($link, $msg);
	}


	/*
		*	------------- RMA SUBMISSION FORM page
		*/
	function insertRMADetail()
	{

		$layout = JRequest::getVar('layout', 'rmarequest');

		$session = &JFactory::getSession();
		$enduser_data = $session->get('enduser_data');

		if (empty($enduser_data)) {
			$msg = JText::_('Please insert your username to submit RMA');
			$link = 'index.php?option=com_atelman&task=enduserrmarequest';
			$this->setRedirect($link, $msg);
		} else {

			$view   = &$this->getView('EndUser');
			$model	= &$this->getModel('AtelEndUser');

			$view->setLayout($layout);
			$view->setModel($model, true);
			$view->display();
		}
	}

	/*
		*	------------- Passcode page
		*/
	function insertPasscode()
	{

		$layout = JRequest::getVar('layout', 'passcode');

		$session = &JFactory::getSession();
		$enduser_data = $session->get('enduser_data');

		$model	= &$this->getModel('AtelEndUser');

		if (empty($enduser_data)) {
			$msg = JText::_('Please insert your email address');
			$link = 'index.php?option=com_atelman&task=enduserrmarequest';
			$this->setRedirect($link, $msg);
		} else {
			$view   = &$this->getView('EndUser');
			$model	= &$this->getModel('AtelEndUser');

			$view->setLayout($layout);
			$view->setModel($model, true);
			$view->display();
		}
	}

	function cancelEndUser()
	{

		$model	= &$this->getModel('AtelEndUser');
		$result = $model->logoutUser();

		$msg = JText::_('Thank you for using End User RMA Submission');
		$link = 'index.php?option=com_atelman&task=enduserrmarequest';

		$this->setRedirect($link, 'Thank you for using End User RMA Submission');
	}

	/*function loginPasscode() {
		
			$post		=	JRequest::get('post');
			
			$session =& JFactory::getSession();
			
			$model	=& $this->getModel( 'AtelEndUser' );

			if($result = $model->matchEmailAndPasscode($post)) {
				$result1 = $model->updateParticular($post);
				$msg = JText::_('You are logged-in and your detail has been updated. Please insert your RMA Detail');
				$link = 'index.php?option=com_atelman&task=insertRMADetail';
			}
			else 
			{
				$msg = JText::_( 'Please insert your correct Password.' );
				$link = 'index.php?option=com_atelman&task=insertPasscode';
			}
			
			$this->setRedirect($link, $msg);
			
		}*/


	function submitrma()
	{ /* For RMA Portal only */

		$session = &JFactory::getSession();

		$model	= &$this->getModel('AtelEndUser');
		$post = JRequest::get('post');

		$enduser_data = $session->get('enduser_data');
		$enduser_data = array_merge($enduser_data, $post);
		$session->set('enduser_data', $enduser_data);

		if ($rma_request_id = $model->submitrmaEndUser()) {

			$msg = JText::_('Thank you for submitting RMA Request');
			$tmp1 = $model->submitRMAConfirmationMailEndUser($rma_request_id);

			// Reset Email
			$session->set('enduser_data', '');
		} else {

			$msg = JText::_('Submitting RMA Failed!');
		}

		$link = 'index.php?option=com_atelman&task=enduserrmarequest';

		$this->setRedirect($link, $msg);
	}

	function saveAndSubmitLater()
	{

		$session = &JFactory::getSession();

		$model	= &$this->getModel('AtelEndUser');
		$post = JRequest::get('post');

		$enduser_data = $session->get('enduser_data');
		$enduser_data = array_merge($enduser_data, $post);
		$session->set('enduser_data', $enduser_data);

		if ($rma_request_id = $model->saveAndSubmitLater()) {

			$msg = JText::_('Your RMA Detail has been saved.');

			$session->set('enduser_data', '');
		} else {

			$msg = JText::_('Submitting RMA Failed!');
		}

		$link = 'index.php?option=com_atelman&task=enduserrmarequest';

		$this->setRedirect($link, $msg);
	}



	/*
			*
			*
			*
		*/
	function ajax()
	{
		global $mainframe;

		$helper 	= new ATelmanHelper();

		$section = JRequest::getVar('section', '');

		switch ($section) {
			case 'getCompany':

				$model	= &$this->getModel('AtelEndUser');
				$post	=	JRequest::get('post');

				if ($company_list = $model->getCompanyList($post)) {
					$status = true;
				} else {
					$status = false;
					$statusTxt = 'Company does not exist';
				}

				echo json_encode(array(
					"status"	=> 	$status,
					"statusTxt" => 	$statusTxt,
					"data" => $company_list
				));

				break;
			case 'getWarrantyStatus':
				$model	= &$this->getModel('AtelCheckRequest');
				$post	=	JRequest::get('post');

				if ($statusTxt = $model->getWarrantyStatus($post)) {
					$status = true;
				} else {
					$status = false;
					$statusTxt = 'Warranty does not exist';
				}

				echo json_encode(array(
					"status"	=> 	$status,
					"statusTxt" => 	$statusTxt
				));

				break;
			case 'getRMAStatus':
				$model	= &$this->getModel('AtelCheckRequest');
				$post	=	JRequest::get('post');

				if ($statusObj = $model->getRMAStatus($post['rmacode'])) {
					$status = true;

					$dates = '0000-00-00';

					if ($statusObj->status == 'receive') {
						$dates = $statusObj->received_date;
					}
					if ($statusObj->status == 'ship') {
						$dates = $statusObj->shipped_date;
					}
					if ($statusObj->status == 'close') {
						$dates = $statusObj->closed_date;
					}

					$statusTxt = $statusObj->status_name . (($dates != '0000-00-00') ? ' on ' . date("d M Y", strtotime($dates)) : '') . (($statusObj->status == 'receive') ? '; replacement unit(s) will be shipped in approximately ' . $statusObj->shipping_duration . ' day(s).' : '.');
				} else {
					$status = false;
					$statusTxt = 'RMA Number does not exist.';
				}

				echo json_encode(array(
					"status"	=> 	$status,
					"statusTxt" => 	$statusTxt
				));
				break;
			case 'getProductListing':

				$model	= &$this->getModel('AtelProduct');
				$post	=	JRequest::get('post');

				$rows = $model->getProductsByKeyword($post['keyword']);

				$product_list = '';

				if (!empty($rows)) {

					$status = true;

					//$product_list .= '<a href="javascript:void(0)" onclick="javascript:chooseProductNo('.$post['row_id'].', 0)">None</a>';
					foreach ($rows as $r) :
						$product_complete = $r->model_no . ' (' . $r->product_no . ') ';
						$product_list .= '<a href="javascript:void(0)" onclick="javascript:chooseProductNo(' . $post['row_id'] . ', ' . $r->id . ', \'' . $product_complete . '\')">' . $product_complete . ' </div>';
					endforeach;
				} else {
					$status = false;
				}


				echo json_encode(array(
					"status"	=> 	$status,
					"data" => 	$product_list
				));
				break;

			/**
					Get Serial Number plus Product Number
				 **/
			case 'getSerialNo':
				$model	= &$this->getModel('AtelProduct');
				$post	=	JRequest::get('post');

				$rows = $model->getSerialNoByKeyword($post['keyword']);

				$serial_no_list = '';

				if (!empty($rows)) {

					$status = true;

					//$serial_no_list .= '<a href="javascript:void(0)" onclick="javascript:chooseProductNo('.$post['row_id'].', 0)">None</a>';
					foreach ($rows as $r) :

						$serial_no_complete = $r->serial_no;
						$product_id = $r->product_id;
						$product_model = $r->model_no;
						$product_number = $r->product_no;

						$serial_no_list .= '<a href="javascript:void(0)" onclick="javascript:chooseSerialNo(' . $post['row_id'] . ', \'' . $serial_no_complete . '\',\'' . $product_id . '\',\'' . $product_model . ' (' . $product_number . ') \')">' . $serial_no_complete . ' </div>';
					endforeach;
				} else {
					$status = false;
				}


				echo json_encode(array(
					"status"	=> 	$status,
					"data" => 	$serial_no_list
				));
				break;


			/**
					Get Serial Number for End User
				 **/
			case 'getSerialNoEndUser':
				$model	= &$this->getModel('AtelEndUser');
				$post	=	JRequest::get('post');

				$rows = $model->getSerialNoEndUser($post);

				$serial_no_list = array();

				if (!empty($rows)) {

					$status = true;

					foreach ($rows as $r) :

						$serial_no_complete 		= (($r->serial_no_2) ? $r->serial_no_2 : $r->serial_no);
						$product_id 						= (!empty($r->replacement_pn) ? $helper->getProductByPartNumber($r->replacement_pn)->id : $r->product_id);
						$product_model 					= (!empty($r->replacement_pn) ? $helper->getProductByPartNumber($r->replacement_pn)->model_no : $r->model_no);
						$product_number 				= (!empty($r->replacement_pn) ? $r->replacement_pn : $r->product_no);
						$invoice_no 						= $r->invoice_no;
						$so_no 									= $r->so_no;
						$po_no 									= $r->po_no;
						$warranty 							= '';
						$previous_rma_number		=	(isset($r->previous_rma_number) ? $r->previous_rma_number : 'N/A');
						$warranty_id						=	$r->id;
						$warranty_customer_id		=	$r->customer_id;
						$ship_date 							= date('d/m/Y', strtotime($r->purchase_date));
						//$expiry_date 					= (($r->extended_warranty>0)?$r->extended_expired_date:($r->expired_date_manual == '0000-00-00'?$r->expired_date:$r->expired_date_manual));
						$expiry_date						= (($r->expired_date_manual == '0000-00-00' ? (($r->extended_warranty > 0) ? $r->extended_expired_date : $r->expired_date) : $r->expired_date_manual));
						$strtotime_expiry_date 	= strtotime($expiry_date) + (24 * 60 * 60);
						$expiry_date 						= date('d/m/Y', $strtotime_expiry_date - 1);

						if (time() <= $strtotime_expiry_date) {
							$warranty = 'IN';
						}

						if (time() > $strtotime_expiry_date) {
							$warranty = 'OUT';
						}

						// Purchase date : 01-10-2014...DOA latest date : 31-12-2014
						$tmp = split("-", $r->purchase_date); // 2014-12-31
						$year = $tmp[0];
						$month = $tmp[1] + 3;
						$day = $tmp[2];

						$doa_time = date("Y-m-d", mktime(0, 0, 0, $month, $day, $year));
						$days90 = (int) strtotime($doa_time) - 1;

						if (time() <= $days90) {
							$warranty = 'DOA';
						}

						$serial_no_list[$serial_no_complete] = '<a href="javascript:void(0)" onclick="javascript:chooseSerialNo(' . $post['row_id'] . ', \'' . $serial_no_complete . '\',\'' . $product_id . '\',\'' . $product_model . '\' , \'' . $product_number . '\',\'' . $warranty . '\', \'' . $invoice_no . '\' ,\'' . $so_no . '\',\'' . $po_no . '\',\'' . $ship_date . '\',\'' . $expiry_date . '\',\'' . $warranty_id . '\',\'' . $warranty_customer_id . '\',\'' . $previous_rma_number . '\')">' . $serial_no_complete . ' </div>';

					endforeach;
				} else if (empty($post['keyword'])) {
					$status = false;
				} else {
					$serial_no_list[] = '<a href="mailto:RMA-AsiaPacific@alliedtelesis.com.sg">Serial Number not found</a>';
					$status = true;
				}


				echo json_encode(array(
					"status"	=> 	$status,
					"data" => 	implode("", $serial_no_list)
				));

				break;

			case 'submitRMAPrint':

				$data = JRequest::getVar('jdata', '');

				parse_str($data, $output);

				# get a list of sort columns and their data to pass to array_multisort
				$sort = array();
				foreach ($output['print'] as $k => $v) {
					$sort['product_no'][$k] = $v['product_no'];
					$sort['so_no'][$k] = $v['so_no'];
					$sort['serial_no'][$k] = $v['serial_no'];
				}
				# sort by event_type desc and then title asc
				array_multisort($sort['product_no'], SORT_ASC, $sort['serial_no'], SORT_ASC, $output['print']);

?>
				<img src="images/ATelesis_2color_web.png" alt="ATelesis_2color_web.png" /><br />
				<table style="margin-top:20px;">
					<tr>
						<td width="150px">Company</td>
						<td>: <?php echo stripslashes($output['fullname']) ?></td>
					</tr>
					<tr>
						<td>Contact</td>
						<td>: <?php echo stripslashes($output['contact_name']) ?></td>
					</tr>
					<tr>
						<td>Address</td>
						<td>: <?php echo stripslashes($output['address']) ?></td>
					</tr>
					<tr>
						<td>City</td>
						<td>: <?php echo stripslashes($output['city']) ?></td>
					</tr>
					<tr>
						<td>State/Province</td>
						<td>: <?php echo stripslashes($output['state']) ?></td>
					</tr>
					<tr>
						<td>ZIP/Postal Code</td>
						<td>: <?php echo stripslashes($output['postal_code']) ?></td>
					</tr>
					<tr>
						<td>Country/Region</td>
						<td>: <?php echo stripslashes($output['country']) ?></td>
					</tr>
					<tr>
						<td>Telephone</td>
						<td>: <?php echo stripslashes($output['telephone']) ?></td>
					</tr>
					<tr>
						<td>Fax</td>
						<td>: <?php echo stripslashes($output['fax']) ?></td>
					</tr>
					<tr>
						<td>Email</td>
						<td>: <?php echo stripslashes($output['email']) ?></td>
					</tr>
				</table>
				<style type="text/css" media="print">
					@page {
						size: landscape;
					}
				</style>

				<table style="margin-top:20px;border-collapse:collapse" border="1">
					<tr>
						<th style="padding:10px" align="left">#</th>
						<th style="padding:10px" align="left">RMA Number</th>
						<th style="padding:10px" align="left">Status</th>
						<th style="padding:10px" align="left">Part Number</th>
						<th style="padding:10px" align="left">Model Number</th>
						<th style="padding:10px" align="left">Serial Number</th>
						<th style="padding:10px" align="left">Fault Description</th>
						<th style="padding:10px" align="left">SO Number</th>
						<th style="padding:10px" align="left">Invoice Number</th>
						<th style="padding:10px" align="left">Ship Date</th>
						<th style="padding:10px" align="left">Expiry Date</th>
						<th style="padding:10px" align="left">Request Date</th>
						<th style="padding:10px" align="left">Warranty</th>
						<th style="padding:10px" align="left">Previous RMA Number</th>
						<th style="padding:10px" align="left">Remarks</th>
					</tr>
					<?php

					$stats = ATelmanHelper::getRMAStatusTextArray();

					foreach ($output['print'] as $key => $item) :

						if (!$item['serial_no']) continue;
					?>

						<tr>
							<td style="padding:10px" valign="top"><strong><?php echo $key + 1; ?></strong></td>
							<td style="padding:10px" valign="top">N/A</td>
							<td style="padding:10px" valign="top"><?php echo $stats['open'] ?></td>
							<td style="padding:10px" valign="top" width="100px"><?php echo $item['product_no'] ?></td>
							<td style="padding:10px" valign="top" width="250px"><?php echo $item['product_model'] ?></td>
							<td style="padding:10px" valign="top" width="100px"><?php echo $item['serial_no'] ?></td>
							<td style="padding:10px" valign="top" width="250px"><?php echo nl2br($item['description']) ?></td>
							<td style="padding:10px" valign="top"><?php echo $item['so_no'] ?></td>
							<td style="padding:10px" valign="top"><?php echo $item['invoice_no'] ?></td>
							<td style="padding:10px" valign="top"><?php echo date("d M Y", strtotime(str_replace("/", "-", $item['ship_date']))) ?></td>
							<td style="padding:10px" valign="top"><?php echo date("d M Y", strtotime(str_replace("/", "-", $item['expiry_date']))) ?></td>
							<td style="padding:10px" valign="top"><?php echo date("d M Y", time()) ?></td>
							<td style="padding:10px" valign="top"><?php echo $item['warranty_status'] ?></td>
							<td style="padding:10px" valign="top"><?php echo isset($item['previous_rma_number']) ? $item['previous_rma_number'] : 'N/A' ?></td>
							<td style="padding:10px" valign="top" width="250px"><?php echo nl2br($item['remarks']) ?></td>
						</tr>

					<?php endforeach; ?>
				</table>
<?php

				break;

			default:
				break;
		}

		$mainframe->close();
		exit;
	}
	/*
			*
			*	Adding Row for Table (AJAX)
			*
		*/
	function ajaxaddrow()
	{
		global $mainframe;

		$section 	= 	JRequest::getVar('section', '');
		$row_id		=	JRequest::getVar('row_id');

		switch ($section) {
			case 'warranty_reg':
				$helper 	= new ATelmanHelper();

				$country	= $helper->getCountryHTML($row_id);
				require('views/ajaxaddrow/warranty_reg.php');
				break;
			case 'rma_request':
				$helper 	= new ATelmanHelper();
				require('views/ajaxaddrow/rma_request.php');
				break;
			case 'rma_request_enduser':
				$helper 	= new ATelmanHelper();
				require('views/ajaxaddrow/rma_request_enduser.php');
				break;
		}
		$mainframe->close();
		exit;
	}

	function ajaxDistributor()
	{
		global $mainframe;

		$db = JFactory::getDBO();

		$country_id 	= 	JRequest::getVar('country_id', '');

		if ($country_id) {
			$query = " SELECT * FROM #__users WHERE gid = 24 AND country_id = '$country_id' ORDER BY name ASC ";
			$db->setQuery($query);
			$items = $db->loadObjectList();
		}

		$company = array();
		$company[] = JHTML::_('select.option',  '',  '-- Select Customer / Distributor --');

		if (!empty($items)) {
			foreach ($items as $i) :
				$company[] = JHTML::_('select.option',  $i->customer_id,  JText::_($i->name));
			endforeach;
		} else {
		}

		echo JHTML::_('select.genericlist',   $company, 'customer_id[]', '  ', 'value', 'text');
		$mainframe->close();
		exit;
	}
	function save()
	{
		global $mainframe;

		$post		=	JRequest::get('post');

		$section 	= 	$post['section'];
		$Itemid		=	$post['Itemid'];

		switch ($section) {
			case 'warranty_reg':
				$model	= &$this->getModel('AtelWarrantyReg');
				$mails  = &$this->getModel('AtelMails');

				if ($warranty_reg_id = $model->save($post)) {
					$msg = JText::_('Warranty Registration has been saved');
					$tmp = $mails->sendmail($section, $warranty_reg_id, 'admin');
				} else {
					$msg = JText::_('Warranty Registration has not been saved');
				}

				$link = 'index.php?option=com_atelman&task=warrantyreg&Itemid=' . $Itemid;

				break;

			case 'rma_request':

				$model	= &$this->getModel('AtelRMARequest');

				$mails  = &$this->getModel('AtelMails');

				if ($rma_request_id = $model->save($post)) {
					$msg = JText::_('RMA Request has been saved');
					//$tmp = $mails->sendmail($section, $rma_request_id, 'admin'); // send to super admin
					//$tmp1 = $mails->sendmail($section, $rma_request_id, 'submitter'); // send to submitter
					//$tmp2 = $mails->sendmail($section, $rma_request_id, 'distributor'); // send to distributor if available(by cust. id)
				} else {
					$msg = JText::_('RMA Request has not been saved');
				}

				$link = 'index.php?option=com_atelman&task=rmarequest&Itemid=' . $Itemid;

				break;
		}
		$this->setRedirect($link, $msg);
	}
}
