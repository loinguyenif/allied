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
		/**
			* Show Search Statistics
		*/
		function display()
		{
			$model	=& $this->getModel( 'Search' );
			$view   =& $this->getView( 'Dashboard' ); // list user + groups + access
			$view->setModel( $model, true );
			$view->display();
		}
		function product() {
			$layout = JRequest::getVar('layout', 'default');
			
			$view   =& $this->getView( 'product' );
			$view->setLayout($layout);

			$view->display();
		}
		
		function warrantyreg() {
			$user	=& JFactory::getUser();
			
			$layout = JRequest::getVar('layout', 'default');
			
			// must check the cid, coz they have restriction on ACL based on cid
			$cid	=	JRequest::getVar('cid');
			
			$model =& $this->getModel('AtelWarrantyItem');
			
			
			if($layout == 'edit') :
			
				$db = JFactory::getDBO();
					
				$query = " SELECT u.country_id, u.id FROM #__users AS u "
							.	" LEFT JOIN #__at_warranty_items AS w ON w.customer_id = u.customer_id "
							.	" WHERE w.id = '$cid' LIMIT 1 ";
							
				$db->setQuery( $query );
				$userObj = $db->loadObject();
					
			
				if($user->gid == 23) { // Manager, can view based on country_id
						
					if($user->country_id != $userObj->country_id) {
						$this->setRedirect( 'index.php',JText::_('ALERTNOTAUTH'));
						return;
					}
						
				} else if($user->gid == 24) { // Distributor, can onlyview his own data
							
					if($user->id != $userObj->id) {
						$this->setRedirect( 'index.php',JText::_('ALERTNOTAUTH'));
						return;
					}
			
				}
			
			endif;
			
			
			/*if($cid && $user->gid == 24) {
				if(!$model->check_acl($cid)) {
					$this->setredirect( 'index.php', JText::_('ALERTNOTAUTH') );
					return;
				}
			}*/
			
			$view   =& $this->getView( 'WarrantyReg' );
			//$view->setModel( $model, true );
			$view->setLayout($layout);
			$view->display();
		}
		
		function rmarequest() {
			
			$layout = JRequest::getVar('layout', 'default');
			
			$user = JFactory::getUser();
			
			if($layout == 'edit') :
				// must check the cid, coz they have restriction on ACL based on cid
				$cid	=	JRequest::getVar('cid');
			
				$db = JFactory::getDBO();
					
				$query = " SELECT u.country_id, u.id, r.id AS rma_item_id FROM #__users AS u "
							//.	" LEFT OUTER JOIN #__at_warranty_items AS w ON w.customer_id = u.customer_id "
							.	" LEFT OUTER JOIN #__at_rma_items AS r ON u.customer_id = r.customer_id "
							.	" WHERE r.id = '$cid' LIMIT 1 ";
				
				$db->setQuery( $query );
				$userObj = $db->loadObject();
			
				if($user->gid == 23) { // Manager, can view based on country_id
						
					if($user->country_id != $userObj->country_id) {
						$this->setRedirect( 'index.php',JText::_('ALERTNOTAUTH'));
						return;
					}
						
				} else if($user->gid == 24) { // Distributor, can onlyview his own data
							
					if($user->id != $userObj->id) {
						$this->setRedirect( 'index.php',JText::_('ALERTNOTAUTH'));
						return;
					}
			
				}
			
				if(!$userObj->rma_item_id) {
					$this->setredirect( 'index.php?option=com_atelman&task=rmarequest', JText::_('ID_NOT_EXIST') );
					return;
				}
			
			endif;
			
			$view   =& $this->getView( 'RMARequest' );
			$view->setLayout($layout);
			//$view->setModel( $model, true );
			$view->display();
		}
		
		function report() {
			$layout = JRequest::getVar('layout', 'default');
			
			$view   =& $this->getView( 'report' );
			$view->setLayout($layout);

			$view->display();
		}
		
		function country() {
			
			$layout = JRequest::getVar('layout', 'default');
			
			$view   =& $this->getView( 'Country' );
			$view->setLayout($layout);
			//$view->setModel( $model, true );
			$view->display();
		}
		function company() {
			
			$layout = JRequest::getVar('layout', 'default');
			
			$view   =& $this->getView( 'Company' );
			$view->setLayout($layout);
			//$view->setModel( $model, true );
			$view->display();
		}
		function grouping() {
			
			$layout = JRequest::getVar('layout', 'default');
			
			$view   =& $this->getView( 'Grouping' );
			$view->setLayout($layout);
			//$view->setModel( $model, true );
			$view->display();
		}
		
		function logs() {
			
			$layout = JRequest::getVar('layout', 'default');
			
			$view   =& $this->getView( 'Logs' );
			$view->setLayout($layout);
			//$view->setModel( $model, true );
			$view->display();
		}
		
		
		
		
		
		
		
		/*
			*
			*	ADD Form Function on submitting 
			*
		*/
		
		function add() {
			
			$viewName = JRequest::getVar('view', 'dashboard', 'default', 'cmd');
			
			$view   =& $this->getView( $viewName );
			switch($viewName) {
				case 'product':
				$layout = 'edit';
				break;
				case 'country':
				$layout = 'edit';
				break;
				case 'company':
				$layout = 'edit';
				break;
				case 'rmarequest':
				$layout = 'edit';
				break;
				case 'warrantyreg' :
				$layout = 'edit';
				JRequest::setVar('layout',$layout);
				break;
				case 'grouping'	:
				$layout = 'edit';
				JRequest::setVar('layout',$layout);
				break;
				default:
				break;
			}
			
			$view->setLayout($layout);
			$view->display();
			
		}
		function upload() {
			
			$viewName = JRequest::getVar('view', 'product', 'default', 'cmd');
			
			$view   =& $this->getView( $viewName );
			
			$layout = 'importcsv';
			
			$view->setLayout($layout);
			$view->display();
		}
		
		function import_isb() {
			
			JRequest::checkToken() or die( 'Invalid Token' );
			
			$model 		= $this->getModel('csv');
			
			if ($model->CSVimportfile('isb')) {
				$msg = JText::_( 'Import isbdata.csv has been successfull !! ' );
				} else {
				$msg = JText::_( 'Error : Import isbdata.csv has been successfull !' );
			}
			
			$link = 'index.php?option=com_atelman&task=warrantyreg';
			
			$this->setRedirect($link, $msg);
			
		}
		
		function import_isbdata() {
			
			JRequest::checkToken() or die( 'Invalid Token' );
			
			$model 		= $this->getModel('csv');
			
			if ($model->CSVimportfile('isbdata')) {
				$msg = JText::_( 'Import isbdata.csv has been successfull ! ' );
				} else {
				$msg = JText::_( 'Error : Import isbdata.csv has been failed !' );
			}
			
			$link = 'index.php?option=com_atelman&task=warrantyreg';
			
			$this->setRedirect($link, $msg);
			
		}
		
		/*
			*
			*	Import CSV -- Allied Telesis Product only for now
			*
		*/
		
		function import_csv() {
			
			JRequest::checkToken() or die( 'Invalid Token' );
			
			$section		= JRequest::getVar('section');
			
			switch($section) {
				case 'product' : 
				$model 		= $this->getModel('csv');
				
				if ($row = $model->CSVProductInsert()) {
					$msg = JText::_( 'Product CSV Saved ! ' );
					} else {
					$msg = JText::_( 'Error : Product CSV Not Saved' );
				}
				
				$link = 'index.php?option=com_atelman&task=product';
				break;	
				case 'warrantyreg' : 
				
				$model 		= $this->getModel('csv');
				
				if ($row = $model->CSVWarrantyRegistrationInsert()) {
					$msg = JText::_( 'Warranty Registration CSV Saved ! ' );
					} else {
					$msg = JText::_( 'Error : Warranty Registration Not Saved' );
				}
				
				$link = 'index.php?option=com_atelman&task=warrantyreg';
				
				break;
			}
			
			
			$this->setRedirect($link, $msg);
			
		}
		
		
		/**
			*	
			*	
			*
		**/
		
		
		function csv_update() {
			JRequest::checkToken() or die( 'Invalid Token' );
			
			$model		= &$this->getModel('csv');
			
			if ($row = $model->CSVWarrantyRegistrationUpdate()) {
				$msg = JText::_( 'Warranty Registration Updated');
			} else {
				$msg = JText::_( 'Warranty Registration is not updated. Please follow the note below' );
			}
			$link = 'index.php?option=com_atelman&task=warrantyreg&layout=updateregwarranty';
				
			$this->setRedirect($link, $msg);
		}
		
		
		/**
			*	
			*	
			*
		**/
		
		
		function export_csv() {
			JRequest::checkToken() or die( 'Invalid Token' );
			
			$model		= &$this->getModel('csv');
			
			$post		=	JRequest::get('post');
			
			$tmp = $model->exportCSV($post);
	
			exit;
		}
		/*
		*
		*	Update RMA Page
		*
		*/
		function updatermapage() {
			
			$layout = JRequest::getVar('layout', 'updatermalist');
			
			$model	=& $this->getModel( 'AtelRMARequest' );
			$view   =& $this->getView( 'rmarequest' );
			$view->setLayout($layout);
			$view->setModel( $model, true );
			$view->display();
			
		}
		
		/*
			*
		*	RMA Import
		*
		*/
		function rmaimport() {
			
		JRequest::checkToken() or die( 'Invalid Token' );
			
			$view		= 	JRequest::getVar('view');
				
			$model 		= $this->getModel('csv');
				
			if ($row = $model->CSVRMAImport()) {
				$msg = JText::_( 'CSV RMA Import Success' );
			} else {
				$msg = JText::_( 'CSV RMA Import Failed' );
			}
			$link = 'index.php?option=com_atelman&task=rmarequest';
			
			$this->setRedirect($link, $msg);
		}
		
		/**
			*	Save Function - goes to dashboard page
		**/
		function save() {
			
			JRequest::checkToken() or die( 'Invalid Token' );
			
			$view		= 	JRequest::getVar('view');
			
			$post		=	JRequest::get('post');
			
			switch($view) {
				case 'product' : 
				
				$model 		= $this->getModel('atelproduct');
				
				if ($row = $model->save($post)) {
					$msg = JText::_( 'Product Saved ! ' );
					} else {
					$msg = JText::_( 'Error : Product Not Saved' );
				}
				$link = 'index.php?option=com_atelman&task=product';
				break;
				case 'country' : 
				
				$model 		= $this->getModel('atelcountry');
				
				if ($row = $model->save($post)) {
					$msg = JText::_( 'Country Manager Saved ! ' );
					} else {
					$msg = JText::_( 'Error : Product Manager Not Saved' );
				}
				$link = 'index.php?option=com_atelman&task=country';
				break;
				case 'company' : 
				
				$model 		= $this->getModel('atelcompany');
				
				if ($row = $model->save($post)) {
					$msg = JText::_( 'Company Saved ! ' );
					} else {
					$msg = JText::_( 'Error : Company Not Saved' );
				}
				$link = 'index.php?option=com_atelman&task=company';
				break;	
				case 'grouping' :
				$model 		= $this->getModel('atelgrouping');
				
				if ($row = $model->save($post)) {
					$msg = JText::_( 'Groups Saved ! ' );
					} else {
					$msg = JText::_( 'Error : Group Not Saved' );
				}
				$link = 'index.php?option=com_atelman&task=grouping';
				break;
				case 'warrantyreg' :
				$model 		= $this->getModel('atelwarrantyitem');
				
				if ($row = $model->save($post)) {
					$msg = JText::_( 'Warranty Registration(s) Saved ! ' );
					} else {
					$msg = JText::_( 'Error : Warranty Registration(s) Not Saved OR Product No. does not exist' );
				}
				$link = 'index.php?option=com_atelman&task=warrantyreg';
				break;
				case 'rmarequest' :
				$model 		= $this->getModel('atelrmaitem');
				$mails 		= $this->getModel('mail');
				
				if ($row = $model->save($post)) {
					$msg = JText::_( 'RMA Request(s) Saved ! ' );
					$tmp = $mails->sendmail('rmarequest');
				} else {
					$msg = $model->getError();
				}
				$link = 'index.php?option=com_atelman&task=rmarequest';
				break;
				
				case 'updatermalist':
				
				$model 		= $this->getModel('atelrmarequest');
				$mails 		= $this->getModel('mail');
				
				$post		=	JRequest::get('post');

				if ($model->updaterma($post)) {
					
					// send email per CIDs
					$tmp = $mails->sendMailByIdBatch($post['cid']);
					
					$msg = JText::_( 'RMA Item(s) has been updated and Notification Email(s) have been sent' );
					
				} else {
					$msg = JText::_( 'Error : RMA Item(s) has not been updated!' );
				}
			
				$link = 'index.php?option=com_atelman&task=rmarequest';
			
				break;
				case 'servicecontract': /* 19 nov 2019 */
					$model 	= $this->getModel('atelservicecontract');
					$post		=	JRequest::get('post');

					if ($model->updateservicecontract($post)) {
						$msg = JText::_( 'Service Contract has been updated' );
					} else {
						$msg = JText::_( 'Error : Service Contract has not been updated!' );
					}
			
					$link = 'index.php?option=com_atelman&task=servicecontract';
				break;							 
				default:
				break;
			}
			
			
			
			$this->setRedirect($link, $msg);
		}
		
		/**
			*	Apply Function - stays in the page
		**/
		function apply() {
			
			JRequest::checkToken() or die( 'Invalid Token' );
			
			$view		= JRequest::getVar('view');
			$cid		= JRequest::getVar('cid');
			
			$post		=	JRequest::get('post');
			
			switch($view) {
				case 'product' : 
				$model 		= $this->getModel('atelproduct');
				if ($row = $model->save($post)) {
					$msg = JText::_( 'Product Saved ! ' );
					} else {
					$msg = JText::_( 'Error : Product Not Saved' );
				}

				if(!$cid)
					$cid = $row->id;
					
				$link = 'index.php?option=com_atelman&task=product&layout=edit&cid='. $cid;
				break;
				case 'country' : 
				$model 		= $this->getModel('atelcountry');
				if ($row = $model->save($post)) {
					$msg = JText::_( 'Country Manager Saved ! ' );
					} else {
					$msg = JText::_( 'Error : Country Manager Not Saved' );
				}
				$link = 'index.php?option=com_atelman&task=country&layout=edit&cid='. $cid;
				break;
				case 'company' : 
				$model 		= $this->getModel('atelcompany');
				if ($row = $model->save($post)) {
					$msg = JText::_( 'Company Saved ! ' );
					} else {
					$msg = JText::_( 'Error : Company Not Saved' );
				}
				$link = 'index.php?option=com_atelman&task=company&layout=edit&cid='. $cid;
				break;		
				case 'grouping' :
				$model 		= $this->getModel('atelgrouping');
				
				if ($row = $model->save($post)) {
					$msg = JText::_( 'Groups Saved ! ' );
					} else {
					$msg = JText::_( 'Error : Group Not Saved. Please fill up required field(s)' );
				}
				$link = 'index.php?option=com_atelman&task=grouping&layout=edit&cid='.$cid;
				break;
				case 'warrantyreg' :
				
				$model 		= $this->getModel('atelwarrantyitem');
				$cid 			= '';
				
				if ($row = $model->save($post)) {
					$msg = JText::_( 'Warranty Registration(s) Saved ! ' );
					$cid = $row->id;
					} else {
					$msg = JText::_( 'Error : Warranty Registration(s) Not Saved OR Product No. does not exist' );
				}
				
				if(!empty($cid))
					$link = 'index.php?option=com_atelman&task=warrantyreg&layout=edit&cid='.$row->id;
				else
					$link = 'index.php?option=com_atelman&task=warrantyreg';
					
					
				break;	
				case 'rmarequest' :
				$model 		= $this->getModel('atelrmaitem');
				$mails 		= $this->getModel('mail');
				
				if ($row = $model->save($post)) {
					$msg = JText::_( 'RMA Request(s) Saved ! ' );
					//$tmp = $mails->sendmail('rmarequest');
				} else {
					$msg = $model->getError();
				}
				//$link = 'index.php?option=com_atelman&task=rmarequest';
				$link = 'index.php?option=com_atelman&task=rmarequest&layout=edit&cid='.$cid;
				break;
				
				case 'updatermalist':
				
				$model 	= $this->getModel('atelrmarequest');
				$post		=	JRequest::get('post');

				if ($model->updaterma($post)) {
					
					$msg = JText::_( 'RMA Item(s) has been updated' );
					
				} else {
					$msg = JText::_( 'Error : RMA Item(s) has not been updated!' );
				}
			
				$link = 'index.php?option=com_atelman&task=rmarequest&layout=updatermalist&cid='.$post['cid'];
			
				break;
				
				case 'servicecontract': /* 19 nov 2019 */
					$model 	= $this->getModel('atelservicecontract');
					$post		=	JRequest::get('post');

					if ($model->updateservicecontract($post)) {
					
						$msg = JText::_( 'Service Contract has been updated' );
					
					} else {
						$msg = JText::_( 'Error : Service Contract has not been updated!' );
					}
			
					$link = 'index.php?option=com_atelman&task=servicecontract&layout=edit&cid='.$post['cid'];
				break;
				default:
				break;
			}
			
			$this->setRedirect($link, $msg);
		}
		
		
		
		
		
		/**
			*	Cancel Function - usually go to dashboard / listings
		**/
		function cancel() {
			
			$view		= 	JRequest::getVar('view');
			$cid		= 	JRequest::getVar('cid');
			$msg 		= 	'Operation Cancelled';
			
			switch($view) {
				case 'product' : 		
				$link = 'index.php?option=com_atelman&task=product';
				break;
				case 'country' : 		
				$link = 'index.php?option=com_atelman&task=country';
				break;
				case 'company' : 		
				$link = 'index.php?option=com_atelman&task=company';
				break;
				case 'grouping' :
				$link = 'index.php?option=com_atelman&task=grouping';
				break;
				case 'warrantyreg' :
				$link = 'index.php?option=com_atelman&task=warrantyreg';
				break;
				case 'logs' : 
				$link = 'index.php?option=com_atelman&task=logs';
				break;	
				case 'rmarequest':
				case 'reportrma':
				case 'updatermalist':
				$link = 'index.php?option=com_atelman&task=rmarequest';
				break;
				case 'servicecontract' : // 19 nov 2019 
				$link = 'index.php?option=com_atelman&task=servicecontract';
				break;
											
				default:
				$link = 'index.php?option=com_atelman&task=product';
				break;
			}	
			
			$this->setRedirect($link, $msg);
		}
		
		
		
		
		
		
		/**
			*	Remove Function - usually go to dashboard / listings
		**/
		function remove() {
			
			JRequest::checkToken() or die( 'Invalid Token' );
			
			$view		= JRequest::getVar('view');
			$cid		= JRequest::getVar('cid', array());
			
			switch($view) {
				case 'product' : 
				
				$model 		= $this->getModel('atelproduct');
				if ($row = $model->remove($cid)) {
					$msg = JText::_( 'Product(s) Removed ! ' );
					} else {
					$msg = JText::_( 'Error : Product(s) Not Removed' );
				}
				$link = 'index.php?option=com_atelman&task=product';
				
				break;
				case 'country' : 
				
				$model 		= $this->getModel('atelcountry');
				if ($row = $model->remove($cid)) {
					$msg = JText::_( 'Country Manager(s) Removed ! ' );
					} else {
					$msg = JText::_( 'Error : Country Manager(s) Not Removed' );
				}
				$link = 'index.php?option=com_atelman&task=country';
				
				break;
				case 'company' : 
				
				$model 		= $this->getModel('atelcompany');
				if ($row = $model->remove($cid)) {
					$msg = JText::_( 'Company(ies) Removed ! ' );
					} else {
					$msg = JText::_( 'Error : Company(ies) Not Removed' );
				}
				$link = 'index.php?option=com_atelman&task=company';
				
				break;		
				
				case 'grouping' :
				$model 		= $this->getModel('atelgrouping');
				
				if ($row = $model->remove($cid)) {
					$msg = JText::_( 'Group(s) Removed ! ' );
					} else {
					$msg = JText::_( 'Error : Group(s) Not Removed' );
				}
				$link = 'index.php?option=com_atelman&task=grouping';
				break;		
				case 'warrantyreg' :
				$model 		= $this->getModel('atelwarrantyreg');
				
				if ($row = $model->remove($cid)) {
					$msg = JText::_( 'Warranty Registration(s) Removed ! ' );
					} else {
					$msg = JText::_( 'Error : Warranty Registration(s) Not Removed' );
				}
				$link = 'index.php?option=com_atelman&task=warrantyreg';		
				break;	
				case 'rmarequest' : 
				
				$model 		= $this->getModel('atelrmaitem');
				if ($row = $model->remove($cid)) {
					$msg = JText::_( 'RMA Request(s) Removed ! ' );
					} else {
					$msg = JText::_( 'Error : RMA Request(s) Not Removed' );
				}
				$link = 'index.php?option=com_atelman&task=rmarequest';
				
				break;		
				case 'servicecontract' : 
				
				$model 		= $this->getModel('atelservicecontractitem');
				if ($row = $model->remove($cid)) {
					$msg = JText::_( 'Service Contract Item Removed ! ' );
					} else {
					$msg = JText::_( 'Error : Service Contract Item Not Removed' );
				}
				$link = 'index.php?option=com_atelman&task=servicecontract';
				
				break;							  
				default:
				break;
			}
			
			$this->setRedirect($link, $msg);
		}
		
		
		
		/**
			*	Print Function - by PDF
		**/
		
		function prints() {
			
			JRequest::checkToken() or die( 'Invalid Token' );
			
			$view		= JRequest::getVar('view');
			$cid		= JRequest::getVar('cid');
			
			$post		=	JRequest::get('post');
			
			switch($view) {
				
				case 'rmarequest' :
				$model 		= $this->getModel('atelrmarequest');

				$link = 'index.php?option=com_atelman&task=rmarequest&layout=edit&cid='.$cid;
				
				if($post['file_id']) {
					$test = $model->prints($post);
					exit;
					return;
				} else {
					$msg = "You have not chosen file(s) to print.";
				}
				break;
				
				default:
				break;
			}
			
				$this->setRedirect($link, $msg);
		}
		
		
		/**
			*	Email Function for RMA Request Detail Page (FILE)
		**/
		
		function emails() {
			
			JRequest::checkToken() or die( 'Invalid Token' );
			
			$view		= JRequest::getVar('view');
			$cid		= JRequest::getVar('cid');
			
			$post		=	JRequest::get('post');
			
			switch($view) {
				
				case 'rmarequest' :
				$model 		= $this->getModel('atelrmarequest');

				if($model->emails($post)) {
					$msg = 'Email has been sent to '. str_replace(';',',',$post['recipients']);
				} else {
					$msg = 'Email has not been sent. Please check your email or tick your file(s) choice to be emailed.';
				}

				$link = 'index.php?option=com_atelman&task=rmarequest&layout=edit&cid='.$cid;
				
				break;
				
				default:
				
				break;
			}
			
			$this->setRedirect($link, $msg);
		}
		
		
		
		
		/**
			*	Delete PDF Function -  RMA Request Detail Page
		**/
		
		function delete_files() {
			
			JRequest::checkToken() or die( 'Invalid Token' );
			
			$view		= JRequest::getVar('view');
			$cid		= JRequest::getVar('cid');
			
			$post		=	JRequest::get('post');
			
			switch($view) {
				
				case 'rmarequest' :
				$model 		= $this->getModel('atelrmarequest');

				if ($row = $model->delete_files($post)) {
					$msg = JText::_( 'File has been removed! ' );
					} else {
					$msg = JText::_( 'Error : File(s) Not Removed' );
				}
				
				$link = 'index.php?option=com_atelman&task=rmarequest&layout=edit&cid='.$cid;
			
				break;
				
				default:
				break;
			}
			
			$this->setRedirect($link, $msg);
			
		}
		
		
		
		
		
		/*
		*
		*
		*
		*
		*
		*/
		
		function ajaxLoadTotalCSV(){
			global $mainframe;

			$db = JFactory::getDBO();
			
			$type = JRequest::getVar('type');
			
			switch($type) {
				case 'isb':
					$query = " SELECT COUNT(id) FROM #__at_warranty_items ";
						$db->setQuery( $query );
						$total = $db->loadResult();
					break;
			}
			
			echo json_encode(array(					   
				"total"	=> 	$total
			));
			
			$mainframe->close();
			exit;
		}
		
		/**
		*
		*	Check Warranty Status - stays in the page
		*
		*	
		**/
		
		function checkwarranty() {
			
			global $mainframe;

			$model	=& $this->getModel( 'AtelWarrantyReg' );
			
			$obj = $model->checkWarranty();
			
			echo json_encode(array(
				"status" => $obj->status,
				"html_data"	=> 	$obj->html
			));
				
			$mainframe->close();
			exit;
			
		}
		
		/**
			*	Check RMA Status - stays in the page
		**/
		function checkrma() {
			
			global $mainframe;

			$db = JFactory::getDBO();
			
			$rma_number = JRequest::getVar('rma_number');
			
			if($rma_number) {
				$query = " SELECT s.status_name,s.status_code, i.shipping_duration, i.received_date, i.shipped_date, i.closed_date FROM #__at_rma_items AS i "
							.	" LEFT JOIN #__at_rma_status AS s ON s.status_code = i.status "
							.	" WHERE i.rmacode = '$rma_number' LIMIT 1 ";
							
					$db->setQuery( $query );
					$rma_item = $db->loadObject();
			}
			
			if(!empty($rma_item)) {
				
				$dates = '0000-00-00';
				
				if($rma_item->status_code == 'receive') {$dates = $rma_item->received_date;}
				if($rma_item->status_code == 'ship') {$dates = $rma_item->shipped_date;}
				if($rma_item->status_code == 'close') {$dates = $rma_item->closed_date;}
				
				$status_code = $rma_item->status_name.(($dates != '0000-00-00')?' on '.date("d M Y",strtotime($dates)):'').(($rma_item->status_code == 'receive')?'; replacement unit(s) will be shipped in approximately '.$rma_item->shipping_duration.' day(s).':'.');
			}
			
			echo json_encode(array(
				"status" => ((!empty($rma_item))?1:0),
				"status_code"	=> 	$status_code
			));
				
			$mainframe->close();
			exit;
			
		}
		/**
		
		**/
		function submitrma() {
		
			$model	=& $this->getModel( 'AtelRMARequest' );
			$mails  =& $this->getModel( 'AtelMails');
			$post = JRequest::get('post');
			
			if($rma_request_id = $model->submitrma($post)) {
				
				$msg = JText::_( 'RMA Request has been saved' );
				$tmp1 = $mails->submitRMAConfirmationMail($rma_request_id);
				
			} else {
			
				$msg = JText::_( 'RMA Request has not been saved' );
				
			}
			
			$link = 'index.php?option=com_atelman&task=rmarequest';
			
			$this->setRedirect($link, $msg);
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
				/*case 'warranty_reg' :
				$helper 	= new ATelmanHelper();
				
				$country	= $helper->getCountryHTML($row_id);
				require('views/ajaxaddrow/warranty_reg.php');
				break;
				*/
				
				case 'rma_request' :
				
				require('views/ajaxaddrow/rma_request.php');
				
				break;
				
				// 19 nov 2019
				case 'service_contract' :
				
				require('views/ajaxaddrow/service_contract.php');
				
				break;
			}
			$mainframe->close();
			exit;
		}
		
		
		/*
			*
			* AJAX Function goes here
			*
		*/
		function ajax() {
			global $mainframe;
			
			$helper					= 	new ATelmanHelper();
			$section = JRequest::getVar('section', '');
			
			switch($section) {
			
				case 'loadCompany' :
				
					$model	=& $this->getModel( 'AtelCompany' );
					$customer_id = JRequest::getVar('customer_id', ''); // customer_id
					
					$row = $model->loadCompany($customer_id);
					
					echo json_encode(array(					   
						"status"	=> 	( !empty($row) ? 1 : 0 ),
						"data" => 	$row
					));
					
				break;	
				
				/**
					Get Serial Number plus Product Number
				**/
				
				case 'getSerialNo' :
				$model	=& $this->getModel( 'AtelProduct' );
				$post	=	JRequest::get('post');
				
				$rows = $model->getSerialNoByKeyword($post['keyword']);
				
				$serial_no_list = array();
				
				if(!empty($rows)) {
					
					$status = true;
					
					foreach($rows as $r) :
					
					$serial_no_complete 		= (($r->serial_no_2)?$r->serial_no_2:$r->serial_no);
					$product_id 						= (!empty($r->replacement_pn)?$helper->getProductByPartNumber($r->replacement_pn)->id:$r->product_id);
					$product_model 					= (!empty($r->replacement_pn)?$helper->getProductByPartNumber($r->replacement_pn)->model_no:$r->model_no);
					$product_number 				= (!empty($r->replacement_pn)?$r->replacement_pn:$r->product_no);
					$invoice_no 						= $r->invoice_no;
					$so_no 									= $r->so_no;
					$po_no 									= $r->po_no;
					$warranty 							= '';
					$previous_rma_number		=	(isset($r->previous_rma_number)?$r->previous_rma_number:'N/A');
					$warranty_id						=	$r->id;
					$warranty_customer_id		=	$r->customer_id;
					$ship_date 							= date('d/m/Y', strtotime($r->purchase_date));
					//$expiry_date 					= (($r->extended_warranty>0)?$r->extended_expired_date:($r->expired_date_manual == '0000-00-00'?$r->expired_date:$r->expired_date_manual));
					$expiry_date						=(($r->expired_date_manual == '0000-00-00'?(($r->extended_warranty>0)?$r->extended_expired_date:$r->expired_date):$r->expired_date_manual));
					$strtotime_expiry_date 	= strtotime($expiry_date)+(24*60*60);
					$expiry_date 						= date('d/m/Y', $strtotime_expiry_date-1);
					
					if(time() <= $strtotime_expiry_date) {
						$warranty = 'IN';
					}
					
					if(time() > $strtotime_expiry_date) {
						$warranty = 'OUT';
					}
					
					// Purchase date : 01-10-2014...DOA latest date : 31-12-2014
					$tmp = split("-",$r->purchase_date); // 2014-12-31
					$year = $tmp[0];
					$month = $tmp[1]+3;
					$day = $tmp[2];
					
					$doa_time = date("Y-m-d", mktime(0, 0, 0, $month, $day, $year));
					$days90 = (int) strtotime($doa_time)-1;
					
					if(time() <= $days90) {
						$warranty = 'DOA';
					}

					$serial_no_list[$serial_no_complete] = '<a href="javascript:void(0)" onclick="javascript:chooseSerialNo('.$post['row_id'].', \''.$serial_no_complete.'\',\''.$product_id.'\',\''.$product_model.'\' , \''.$product_number.'\',\''.$warranty.'\', \''.$invoice_no.'\' ,\''.$so_no.'\',\''.$po_no.'\',\''.$ship_date.'\',\''.$expiry_date.'\',\''.$warranty_id.'\',\''.$warranty_customer_id.'\',\''.$previous_rma_number.'\')">'.$serial_no_complete.' </div>';
					
					endforeach;
					
				} else if(empty($post['keyword'])){
					$status = false;
				} else {
					$serial_no_list[] = '<a href="mailto:RMA-AsiaPacific@alliedtelesis.com.sg">Serial Number not found</a>';
					$status = true;
				}
				
				
				echo json_encode(array(					   
				"status"	=> 	$status,
				"data" => 	implode("",$serial_no_list)
				));
				break;
				
				case 'RMAReport':
				
					$data = JRequest::getVar('jdata', '');

					parse_str($data, $output);
					
					$model	=& $this->getModel( 'AtelRMAReport' );
				
					$result = $model->getReport($output);
					
					echo $result;
					exit;
				break;
				case 'submitRMAPrint':
					
					$data = JRequest::getVar('jdata', '');

					parse_str($data, $output);
					
					# get a list of sort columns and their data to pass to array_multisort
					$sort = array();
					foreach($output['print'] as $k=>$v) {
						$sort['product_no'][$k] = $v['product_no'];
						$sort['so_no'][$k] = $v['so_no'];
						$sort['serial_no'][$k] = $v['serial_no'];
					}
					# sort by event_type desc and then title asc
					array_multisort( $sort['product_no'], SORT_ASC, $sort['serial_no'], SORT_ASC , $output['print'] );
					
			?>
			<img src="../images/ATelesis_2color_web.png" alt="ATelesis_2color_web.png" /><br />
			<table style="margin-top:20px;">
			<tr><td width="150px">Company</td><td>: <?php echo stripslashes($output['fullname']) ?></td></tr>
			<tr><td>Contact</td><td>: <?php echo stripslashes($output['contact_name']) ?></td></tr>
			<tr><td>Address</td><td>: <?php echo stripslashes($output['address']) ?></td></tr>
			<tr><td>City</td><td>: <?php echo stripslashes($output['city']) ?></td></tr>
			<tr><td>State/Province</td><td>: <?php echo stripslashes($output['state']) ?></td></tr>
			<tr><td>ZIP/Postal Code</td><td>: <?php echo stripslashes($output['postal_code']) ?></td></tr>
			<tr><td>Country/Region</td><td>: <?php echo stripslashes($output['country']) ?></td></tr>
			<tr><td>Telephone</td><td>: <?php echo stripslashes($output['telephone']) ?></td></tr>
			<tr><td>Fax</td><td>: <?php echo stripslashes($output['fax']) ?></td></tr>
			<tr><td>Email</td><td>: <?php echo stripslashes($output['email']) ?></td></tr>
			</table>
			<style type="text/css" media="print">
			@page { size: landscape; }
			</style>

			<table style="margin-top:20px;border-collapse:collapse" border="1" >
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
				
				foreach($output['print'] as $key => $item) : 
				
				if(!$item['serial_no']) continue;
			?>
			
			<tr>
				<td style="padding:10px" valign="top"><strong><?php echo $key+1; ?></strong></td>
				<td style="padding:10px" valign="top">N/A</td>
				<td style="padding:10px" valign="top"><?php echo $stats['open'] ?></td>
				<td style="padding:10px" valign="top" width="100px"><?php echo $item['product_no'] ?></td>
				<td style="padding:10px" valign="top" width="250px"><?php echo $item['product_model'] ?></td>
				<td style="padding:10px" valign="top" width="100px"><?php echo $item['serial_no'] ?></td>
				<td style="padding:10px" valign="top" width="250px"><?php echo nl2br($item['description']) ?></td>
				<td style="padding:10px" valign="top"><?php echo $item['so_no'] ?></td>
				<td style="padding:10px" valign="top"><?php echo $item['invoice_no'] ?></td>
				<td style="padding:10px" valign="top"><?php echo date("d M Y",strtotime(str_replace("/","-",$item['ship_date']))) ?></td>
				<td style="padding:10px" valign="top"><?php echo date("d M Y",strtotime(str_replace("/","-",$item['expiry_date']))) ?></td>
				<td style="padding:10px" valign="top"><?php echo date("d M Y",time()) ?></td>
				<td style="padding:10px" valign="top"><?php echo $item['warranty_status'] ?></td>
				<td style="padding:10px" valign="top"><?php echo isset($item['previous_rma_number'])?$item['previous_rma_number']:'N/A' ?></td>
				<td style="padding:10px" valign="top" width="250px"><?php echo nl2br($item['remarks']) ?></td>
			</tr>
			
			<?php endforeach; ?>
			</table>
<?php					
					
				break;
				case 'RMARequestPrint':
					// do something here
					$rma_id = JRequest::getVar('rma_id', '');
					$rma_number = JRequest::getVar('rma_number');
					
					$model	=& $this->getModel( 'AtelRMARequest' );

					if($rma_number) {
						$rma_request_data = $model->getRMARequestData('rma_number', $rma_number);
						$rows = $model->getDataByRMANumber($rma_number);
					} else if($rma_id){
						$rma_request_data = $model->getRMARequestData('rma_id', $rma_id);
						$rows = $model->getDataByRMARequestId($rma_request_data->id);
					}
?>
			<img src="../images/ATelesis_2color_web.png" alt="ATelesis_2color_web.png" /><br />
			<table style="margin-top:20px;">
			<tr><td width="150px">Company</td><td>: <?php echo stripslashes($rma_request_data->fullname) ?></td></tr>
			<tr><td>Contact</td><td>: <?php echo stripslashes($rma_request_data->contact_name) ?></td></tr>
			<tr><td>Address</td><td>: <?php echo stripslashes($rma_request_data->address) ?></td></tr>
			<tr><td>City</td><td>: <?php echo stripslashes($rma_request_data->city) ?></td></tr>
			<tr><td>State/Province</td><td>: <?php echo stripslashes($rma_request_data->state) ?></td></tr>
			<tr><td>ZIP/Postal Code</td><td>: <?php echo stripslashes($rma_request_data->postal_code) ?></td></tr>
			<tr><td>Country/Region</td><td>: <?php echo stripslashes($rma_request_data->country) ?></td></tr>
			<tr><td>Telephone</td><td>: <?php echo stripslashes($rma_request_data->telephone) ?></td></tr>
			<tr><td>Fax</td><td>: <?php echo stripslashes($rma_request_data->fax) ?></td></tr>
			<tr><td>Email</td><td>: <?php echo stripslashes($rma_request_data->email) ?></td></tr>
			</table>
			<style type="text/css" media="print">
			@page { size: landscape; }
			</style>

			<table style="margin-top:20px;border-collapse:collapse" border="1" >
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
		
				foreach($rows as $key => $item) : 
				
					// expiry date
					$expiry_date = $item->expired_date;
					if($item->expired_date_manual != '0000-00-00') $expiry_date = $item->expired_date_manual;
					if($item->extended_expired_date != '0000-00-00') $expiry_date = $item->extended_expired_date;
			?>
			
			<tr>
				<td style="padding:10px" valign="top"><strong><?php echo $key+1; ?></strong></td>
				<td style="padding:10px" valign="top" width="100px"><?php echo $item->rmacode ?></td>
				<td style="padding:10px" valign="top"><?php echo $stats[$item->status] ?></td>
				<td style="padding:10px" valign="top" width="100px"><?php echo $item->product_no ?></td>
				<td style="padding:10px" valign="top" width="250px"><?php echo $item->model_no ?></td>
				<td style="padding:10px" valign="top" width="100px"><?php echo $item->requested_sn ?></td>
				<td style="padding:10px" valign="top" width="250px"><?php echo nl2br($item->description) ?></td>
				<td style="padding:10px" valign="top"><?php echo $item->so_no ?></td>
				<td style="padding:10px" valign="top"><?php echo $item->invoice_no ?></td>
				<td style="padding:10px" valign="top"><?php echo date("d M Y",strtotime($item->purchase_date)) ?></td>
				<td style="padding:10px" valign="top"><?php echo date("d M Y",strtotime($expiry_date)) ?></td>
				<td style="padding:10px" valign="top"><?php echo date("d M Y",strtotime($item->rma_created_date)) ?></td>
				<td style="padding:10px" valign="top"><?php echo $item->warranty_status ?></td>
				<td style="padding:10px" valign="top"><?php echo isset($item->previous_rma_number)?$item->previous_rma_number:'N/A' ?></td>
				<td style="padding:10px" valign="top" width="250px"><?php echo nl2br($item->remarks) ?></td>
			</tr>
			
			<?php endforeach; ?>
			</table>
<?php					
				
				break;
				/* iFoundries - 9 dec 2019 */
				case 'submitServiceContractPrint':
				
					$data = JRequest::getVar('jdata', '');
					
					parse_str($data, $output);
					
					$model	=& $this->getModel( 'AtelServiceContract' );

					$customer_detail = $model->getCustomerDataByCustomerID($output['fullname_tmp']);
					
					# get a list of sort columns and their data to pass to array_multisort
					$sort = array();
					foreach($output['print'] as $k=>$v) {
						$sort['product_no'][$k] = $v['product_no'];
						$sort['so_no'][$k] = $v['so_no'];
						$sort['serial_no'][$k] = $v['serial_no'];
					}
					# sort by event_type desc and then title asc
					array_multisort( $sort['product_no'], SORT_ASC, $sort['serial_no'], SORT_ASC , $output['print'] );
					
			?>
			<img src="../images/ATelesis_2color_web.png" alt="ATelesis_2color_web.png" /><br />
			<table style="margin-top:20px;">
			<tr><td width="180px">Company</td><td>: <?php echo stripslashes($output['fullname']) ?></td></tr>
			<tr><td>Contact</td><td>: <?php echo stripslashes($customer_detail->contact_name) ?></td></tr>
			<tr><td>Address</td><td>: <?php echo stripslashes($customer_detail->address) ?></td></tr>
			<tr><td>City</td><td>: <?php echo stripslashes($customer_detail->city) ?></td></tr>
			<tr><td>State/Province</td><td>: <?php echo stripslashes($customer_detail->state) ?></td></tr>
			<tr><td>ZIP/Postal Code</td><td>: <?php echo stripslashes($customer_detail->postal_code) ?></td></tr>
			<tr><td>Country/Region</td><td>: <?php echo stripslashes($customer_detail->country) ?></td></tr>
			<tr><td>Telephone</td><td>: <?php echo stripslashes($customer_detail->telephone) ?></td></tr>
			<tr><td>Fax</td><td>: <?php echo stripslashes($customer_detail->fax) ?></td></tr>
			<tr><td>Email</td><td>: <?php echo stripslashes($customer_detail->email) ?></td></tr>
			
			<tr><td>Service Contract No.</td><td>: <?php echo stripslashes($output['service_contract_no']) ?></td></tr>
			<tr><td>Service Type</td><td>: <?php echo stripslashes($output['service_type']) ?></td></tr>
			<tr><td>PO Number</td><td>: <?php echo stripslashes($output['po_no']) ?></td></tr>
			<tr><td>Cover Length</td><td>: <?php echo stripslashes($output['cover_length']) ?></td></tr>
			<tr><td>Client Name</td><td>: <?php echo stripslashes($output['client_name']) ?></td></tr>
			<tr><td>Expiry Date</td><td>: <?php echo date("d M Y", strtotime($output['expiry_date'])) ?></td></tr>
			<tr><td>Remarks</td><td>: <?php echo stripslashes($output['remarks']) ?></td></tr>
			
			</table>
			<style type="text/css" media="print">
			@page { size: landscape; }
			</style>

			<table style="margin-top:20px;border-collapse:collapse" border="1" >
				<tr>
					<th style="padding:10px" align="left">#</th>
					<th style="padding:10px" align="left">Serial Number</th>
					<th style="padding:10px" align="left">Part Number</th>
					<th style="padding:10px" align="left">Model Number</th>
				</tr>
			<?php 
			
				$stats = ATelmanHelper::getRMAStatusTextArray();
				
				foreach($output['print'] as $key => $item) : 
				
				if(!$item['serial_no']) continue;
			?>
			
			<tr>
				<td style="padding:10px" valign="top"><strong><?php echo $key+1; ?></strong></td>
				<td style="padding:10px" valign="top" width="100px"><?php echo $item['serial_no'] ?></td>
				<td style="padding:10px" valign="top" width="100px"><?php echo $item['product_no'] ?></td>
				<td style="padding:10px" valign="top" width="250px"><?php echo $item['product_model'] ?></td>
			</tr>
			
			<?php endforeach; ?>
			</table>
<?php					
				break;
				
				/* iFoundries - 11 dec 2019 */
				case 'ServiceContractPrint':
					// do something here
					$s_id = JRequest::getVar('s_id', '');
					$s_number = JRequest::getVar('s_number');
					
					$model	=& $this->getModel( 'AtelServiceContract' );

					$service_contract_data = $model->getServiceContractData('service_contract_id', $s_id);
					$rows = $model->getDataByServiceContractId($service_contract_data->id);
					
?>
			<img src="../images/ATelesis_2color_web.png" alt="ATelesis_2color_web.png" /><br />
			<table style="margin-top:20px;">
			<tr><td width="150px">Company</td><td>: <?php echo stripslashes($service_contract_data->name) ?></td></tr>
			<tr><td>Contact</td><td>: <?php echo stripslashes($service_contract_data->contact_name) ?></td></tr>
			<tr><td>Address</td><td>: <?php echo stripslashes($service_contract_data->address) ?></td></tr>
			<tr><td>City</td><td>: <?php echo stripslashes($service_contract_data->city) ?></td></tr>
			<tr><td>State/Province</td><td>: <?php echo stripslashes($service_contract_data->state) ?></td></tr>
			<tr><td>ZIP/Postal Code</td><td>: <?php echo stripslashes($service_contract_data->postal_code) ?></td></tr>
			<tr><td>Country/Region</td><td>: <?php echo stripslashes($service_contract_data->country) ?></td></tr>
			<tr><td>Telephone</td><td>: <?php echo stripslashes($service_contract_data->telephone) ?></td></tr>
			<tr><td>Fax</td><td>: <?php echo stripslashes($service_contract_data->fax) ?></td></tr>
			<tr><td>Email</td><td>: <?php echo stripslashes($service_contract_data->email) ?></td></tr>
			
			<tr><td>Service Contract No.</td><td>: <?php echo stripslashes($service_contract_data->service_contract_no) ?></td></tr>
			<tr><td>Service Type</td><td>: <?php echo stripslashes($service_contract_data->service_type) ?></td></tr>
			<tr><td>PO Number</td><td>: <?php echo stripslashes($service_contract_data->po_no) ?></td></tr>
			<tr><td>Cover Length</td><td>: <?php echo stripslashes($service_contract_data->cover_length) ?></td></tr>
			<tr><td>Client Name</td><td>: <?php echo stripslashes($service_contract_data->client_name) ?></td></tr>
			<tr><td>Expiry Date</td><td>: <?php echo date("d M Y", strtotime($service_contract_data->expiry_date)) ?></td></tr>
			<tr><td>Start Date</td><td>: <?php echo date("d M Y",strtotime($service_contract_data->start_date)) ?></td></tr>
			<tr><td>Remarks</td><td>: <?php echo stripslashes($service_contract_data->remarks) ?></td></tr>
			</table>
			<style type="text/css" media="print">
			@page { size: landscape; }
			</style>

			<table style="margin-top:20px;border-collapse:collapse" border="1" >
				<tr>
					<th style="padding:10px" align="left">#</th>
					<th style="padding:10px" align="left">Serial Number</th>
					<th style="padding:10px" align="left">Part Number</th>
					<th style="padding:10px" align="left">Model Number</th>
				</tr>
			<?php 
			
				$stats = ATelmanHelper::getRMAStatusTextArray();
		
				foreach($rows as $key => $item) : 

			?>
			
			<tr>
				<td style="padding:10px" valign="top"><strong><?php echo $key+1; ?></strong></td>
				<td style="padding:10px" valign="top" width="100px"><?php echo $item->serial_no ?></td>
				<td style="padding:10px" valign="top" width="100px"><?php echo $item->part_no ?></td>
				<td style="padding:10px" valign="top" width="250px"><?php echo $item->model_no ?></td>
				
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
		*
		*
		*/
		function download() {
			
			global $mainframe;
			
			$action = JRequest::getVar('action', '');
			
			$db = JFactory::getDBO();
			$user = JFactory::getUser();
			
			$model	=& $this->getModel( 'AtelDownload' );
			
			switch($action) {
				
				case 'download':
				
				$id = JRequest::getVar('cid');
				
				$row = $model->getItem($id);
				
				$result = $model->download($id);
				
				if(!$result) {
					$msg 	= 'Oops!! File is not exist';
					$link = 'index.php?option=com_atelman&task=rmarequest&layout=edit&cid='.$row->rma_item_id;
					$this->setRedirect($link, $msg);
					return;
				}
				
				exit;
				
				break;
				
				case 'delete' :
				
				$id = JRequest::getVar('cid');
				
				$row = $model->getItem($id);
				
				if($result = $model->delete($id)) {
					
					$msg = $row->filename.' has been deleted.';
					
					JPluginHelper::importPlugin('atelesis','logs');
					$dispatcher =& JDispatcher::getInstance();
					$item->section = 'RMA_ITEM';
					$item->action_type = 'DELETE';
					$item->action_by = $user->id;  
					$item->action_remarks = "Deleted $filename";
				
					// Fire the onAfterStoreUser trigger
					$dispatcher->trigger('onAfterAction',  array($item));
					
				} else {
					$msg = $row->filename.' has not been deleted.';
				}
				
				$link = 'index.php?option=com_atelman&task=rmarequest&layout=edit&cid='.$row->rma_item_id;
				
				$this->setRedirect($link, $msg);
				
				break;
			}
			
		}
		
		function export_logs() {
			
			$model		= &$this->getModel('csv');
			
			$tmp = $model->exportLogs();
	
			exit;
		}
		
		
		/* 
			Service Contract 
			19 Nov 2019
			iFoundries
		*/
		
		function servicecontract() {
			
			$layout = JRequest::getVar('layout', 'default');
			
			$user = JFactory::getUser();
			
			if($layout == 'edit') :
				// must check the cid, coz they have restriction on ACL based on cid
				$cid	=	JRequest::getVar('cid');
			
				$db = JFactory::getDBO();
					
				$query = " SELECT u.country_id, u.id, cp.id AS service_contract_item_id, s.customer_id FROM #__users AS u "
							.	" LEFT JOIN #__at_service_contract AS s ON s.customer_id = u.customer_id "
							.	" LEFT JOIN #__at_service_contract_product_xref AS cp ON cp.service_contract_id = s.id "
							.	" WHERE cp.id = '$cid' LIMIT 1 ";
				
				$db->setQuery( $query );
				$userObj = $db->loadObject();
				
				if($user->gid == 23) { // Manager, can view based on country_id
						
					if($user->country_id != $userObj->country_id) {
						$this->setRedirect( 'index.php',JText::_('ALERTNOTAUTH'));
						return;
					}
						
				} else if($user->gid == 24) { // Distributor, can onlyview his own data
							
					if($user->customer_id !=  $userObj->customer_id) {
						$this->setRedirect( 'index.php',JText::_('ALERTNOTAUTH'));
						return;
					}
			
				}
			
				if(!$userObj->service_contract_item_id) {
					$this->setredirect( 'index.php?option=com_atelman&task=servicecontract', JText::_('ID_NOT_EXIST') );
					return;
				}
			
			endif;
			
			$view   =& $this->getView( 'ServiceContract' );
			$view->setLayout($layout);
			//$view->setModel( $model, true );
			$view->display();
		}
		
		
		/**
		
		**/
		function submitcontract() {
		
			$model	=& $this->getModel( 'AtelServiceContract' );
			
			$post = JRequest::get('post');
			
			if($rma_request_id = $model->submitcontract($post)) {
				
				$msg = JText::_( 'Service Contract has been created' );
				//$tmp1 = $model->submitRMAConfirmationMail($rma_request_id);
				
			} else {
			
				$msg = JText::_( 'Service Contract has not been created' );
				
			}
			
			$link = 'index.php?option=com_atelman&task=servicecontract';
			
			$this->setRedirect($link, $msg);
		}
		
		/*
			*
		*	Service Contract Import
		*
		*/
		function servicecontractimport() {
			
		JRequest::checkToken() or die( 'Invalid Token' );
			
			$view		= 	JRequest::getVar('view');
				
			$model 		= $this->getModel('csvservicecontract');
				
			if ($row = $model->CSVServiceContractImport()) {
				$msg = JText::_( 'CSV Service Contract Import Success' );
			} else {
				$msg = JText::_( 'CSV Service Contract Import Failed' );
			}
			$link = 'index.php?option=com_atelman&task=servicecontract';
			
			$this->setRedirect($link, $msg);
		}
		
		/**
			*	
			*	
			*
		**/
		
		
		function export_csv_service_contract() {
			JRequest::checkToken() or die( 'Invalid Token' );
			
			$model		= &$this->getModel('csvservicecontract');
			
			$post		=	JRequest::get('post');
			
			$tmp = $model->exportCSV($post);
	
			exit;
		}
		
		/**
			Email Reminder for Service Contract (1 month before Contract Ended)
		**/
		
		function sendEmailReminderForExpiredServiceContract() {
		
			$model	=& $this->getModel( 'AtelServiceContract' );
			
			$result = $model->sendReminderEmail();
				
			exit;
		}
	}				