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
	defined('_JEXEC') or die( 'Restricted access' );
	
	jimport('joomla.application.component.controller');
	
	/**
		* @package		Joomla
		* @subpackage	Atelman
	*/
	
	class ATelmanController extends JController
	{
		function display() {
			$view   =& $this->getView( 'WarrantyReg' );
			//$view->setModel( $model, true );
			$view->setLayout($layout);
			$view->display();
			
		}
		function warrantyreg() {
			$layout = JRequest::getVar('layout', 'default');
			
			$view   =& $this->getView( 'WarrantyReg' );
			//$view->setModel( $model, true );
			$view->setLayout($layout);
			$view->display();
		}
		
		function rmarequest() {
			
			$layout = JRequest::getVar('layout', 'default');
			
			$view   =& $this->getView( 'RMARequest' );
			$model	=& $this->getModel( 'AtelRMARequest' );
			
			$view->setLayout($layout);
			$view->setModel( $model, true );
			$view->display();
		}
		
		function checkrequestpage() {
			$layout = JRequest::getVar('layout', 'default');
			
			$view   =& $this->getView( 'CheckStatus' );
			$model	=& $this->getModel( 'AtelCheckRequest' );
			
			$view->setLayout($layout);
			$view->setModel( $model, true );
			$view->display();
		}
		/*
			*
			*
			*
		*/
		function ajax() {
			global $mainframe;
			
			$section = JRequest::getVar('section', '');
			
			switch($section) {
				case 'getWarrantyStatus' : 
				$model	=& $this->getModel( 'AtelCheckRequest' );
				$post	=	JRequest::get('post');
				
				if($statusTxt = $model->getWarrantyStatus($post)) {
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
				case 'getRMAStatus' :
				$model	=& $this->getModel( 'AtelCheckRequest' );
				$post	=	JRequest::get('post');
				
				if($statusObj = $model->getRMAStatus($post['rmacode'])) {
					$status = true;
					
					$dates = '0000-00-00';
					
					if($statusObj->status == 'receive') {$dates = $statusObj->received_date;}
					if($statusObj->status == 'ship') {$dates = $statusObj->shipped_date;}
					if($statusObj->status == 'close') {$dates = $statusObj->closed_date;}
					
					$statusTxt = $statusObj->status_name.(($dates != '0000-00-00')?' on '.date("d M Y",strtotime($dates)):'').(($statusObj->status == 'receive')?'; replacement unit(s) will be shipped in approximately '.$statusObj->shipping_duration.' day(s).':'.' );
				} else {
					$status = false;
					$statusTxt = 'RMA Number does not exist.';
				}
				
				echo json_encode(array(					   
				"status"	=> 	$status,
				"statusTxt" => 	$statusTxt
				));
				break;
				case 'getProductListing' :
				
				$model	=& $this->getModel( 'AtelProduct' );
				$post	=	JRequest::get('post');
				
				$rows = $model->getProductsByKeyword($post['keyword']);
				
				$product_list = '';
				
				if(!empty($rows)) {
					
					$status = true;
					
					//$product_list .= '<a href="javascript:void(0)" onclick="javascript:chooseProductNo('.$post['row_id'].', 0)">None</a>';
					foreach($rows as $r) :
					$product_complete = $r->model_no. ' ('.$r->product_no.') ';
					$product_list .= '<a href="javascript:void(0)" onclick="javascript:chooseProductNo('.$post['row_id'].', '.$r->id.', \''.$product_complete.'\')">'.$product_complete.' </div>';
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
				case 'getSerialNo' :
				$model	=& $this->getModel( 'AtelProduct' );
				$post	=	JRequest::get('post');
				
				$rows = $model->getSerialNoByKeyword($post['keyword']);
				
				$serial_no_list = '';
				
				if(!empty($rows)) {
					
					$status = true;
					
					//$serial_no_list .= '<a href="javascript:void(0)" onclick="javascript:chooseProductNo('.$post['row_id'].', 0)">None</a>';
					foreach($rows as $r) :
					
					$serial_no_complete = $r->serial_no;
					$product_id = $r->product_id;
					$product_model = $r->model_no;
					$product_number = $r->product_no;
					
					$serial_no_list .= '<a href="javascript:void(0)" onclick="javascript:chooseSerialNo('.$post['row_id'].', \''.$serial_no_complete.'\',\''.$product_id.'\',\''.$product_model.' ('.$product_number.') \')">'.$serial_no_complete.' </div>';
					endforeach;
					
					} else {
					$status = false;
				}
				
				
				echo json_encode(array(					   
				"status"	=> 	$status,
				"data" => 	$serial_no_list
				));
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
		function ajaxaddrow() {
			global $mainframe;
			
			$section 	= 	JRequest::getVar('section', '');
			$row_id		=	JRequest::getVar('row_id');
			
			switch($section) {
				case 'warranty_reg' :
				$helper 	= new ATelmanHelper();
				
				$country	= $helper->getCountryHTML($row_id);
				require('views/ajaxaddrow/warranty_reg.php');
				break;
				case 'rma_request' :
				$helper 	= new ATelmanHelper();
				require('views/ajaxaddrow/rma_request.php');
				break;
			}
			$mainframe->close();
			exit;
		}
		
		function ajaxDistributor() {
			global $mainframe;
			
			$db = JFactory::getDBO();
			
			$country_id 	= 	JRequest::getVar('country_id', '');
			
			if($country_id) {
			$query = " SELECT * FROM #__users WHERE gid = 24 AND country_id = '$country_id' ORDER BY name ASC ";
				$db->setQuery( $query );
				$items = $db->loadObjectList();
			}
			
			$company = array();
			$company[] = JHTML::_('select.option',  '',  '-- Select Customer / Distributor --' );
			
			if(!empty($items)) {
				foreach($items as $i) :
					$company[] = JHTML::_('select.option',  $i->customer_id,  JText::_( $i->name ) );
				endforeach;
				
			} else {
			}
			
			echo JHTML::_('select.genericlist',   $company, 'customer_id[]', '  ', 'value', 'text' );
			$mainframe->close();
			exit;
		}
		function save() {
			global $mainframe;
			
			$post		=	JRequest::get('post');
			
			$section 	= 	$post['section'];
			$Itemid		=	$post['Itemid'];
			
			switch($section) {
				case 'warranty_reg' :
				$model	=& $this->getModel( 'AtelWarrantyReg' );
				$mails  =& $this->getModel( 'AtelMails');
				
				if($warranty_reg_id = $model->save($post)) {
			$msg = JText::_( 'Warranty Registration has been saved' );
			$tmp = $mails->sendmail($section, $warranty_reg_id,'admin');
			} else {
			$msg = JText::_( 'Warranty Registration has not been saved' );
			}
			
			$link = 'index.php?option=com_atelman&task=warrantyreg&Itemid='.$Itemid;
			
			break;
			
			case 'rma_request' :
			
			$model	=& $this->getModel( 'AtelRMARequest' );
			
			$mails  =& $this->getModel( 'AtelMails');
			
			if($rma_request_id = $model->save($post)) {
			$msg = JText::_( 'RMA Request has been saved' );
			$tmp = $mails->sendmail($section, $rma_request_id, 'admin'); // send to super admin
			$tmp1 = $mails->sendmail($section, $rma_request_id, 'submitter'); // send to submitter
			$tmp2 = $mails->sendmail($section, $rma_request_id, 'distributor'); // send to distributor if available(by cust. id)
			} else {
			$msg = JText::_( 'RMA Request has not been saved' );
			}
			
			$link = 'index.php?option=com_atelman&task=rmarequest&Itemid='.$Itemid;
			
			break;
			}
			$this->setRedirect($link, $msg);
			}
			}			