<?php
	/**
		* @version		$Id: view.php 17299 2010-05-27 16:06:54Z ian $
		* @package		Joomla
		* @subpackage	Search
		* @copyright	Copyright (C) 2005 - 2010 Open Source Matters. All rights reserved.
		* @license		GNU/GPL, see LICENSE.php
		* Joomla! is free software. This version may have been modified pursuant
		* to the GNU General Public License, and as distributed it includes or
		* is derivative of works licensed under the GNU General Public License or
		* other free or open source software licenses.
		* See COPYRIGHT.php for copyright notices and details.
	*/
	
	// no direct access
	defined( '_JEXEC' ) or die( 'Restricted access' );
	
	jimport('joomla.application.component.view');
	
	/**
		* @package		Joomla
		* @subpackage	Search
		* @since 1.5
	*/
	class AtelmanViewRMARequest extends JView
	{
		function display($tpl=null)
		{
			global $mainframe, $option;
			
			$db				=& JFactory::getDBO();
			$currentUser	=& JFactory::getUser();
			$acl			=& JFactory::getACL();
			
			$helper = new ATelmanHelper();
			
			switch($this->getLayout()) {
				case 'updatermalist':
				$model = $this->getModel();
				
				$post = JRequest::get('post');
				
				
				if(empty($post)) {
					$get = JRequest::get('get');
					$cid = $get['cid'];
					} else {
					$cid = implode(",", $post['cid']);
				}
				
				$query = " SELECT * FROM #__at_rma_downloads WHERE rma_item_id IN(".$cid.") ";
				$db->setQuery( $query);
				$files = $db->loadObjectList();
				
				$this->assignRef('cid',  $cid);
				$this->assignRef('files', $files);
				
				break;
			}
			
			$layout			=	JRequest::getVar('layout');
			if($layout == 'edit') {
				
				$cid	=	JRequest::getCmd('cid');
				
				$query = 'SELECT r.*,rr.*, p.product_no, p.model_no, p.product_name, r.id AS rma_id, u.name AS customer_name, r.created_date AS rma_request_date, u.customer_id, rs.status_name , '
				.	' wi.serial_no, wi.serial_no_2, wi.invoice_no, wi.so_no, wi.purchase_date, wi.expired_date, wi.expired_date_manual, wi.extended_expired_date, '
				. ' ( SELECT r2.rmacode FROM #__at_rma_items AS r2 WHERE r2.customer_id = r.customer_id AND r2.so_no = r.so_no AND r2.replacement_sn = r.requested_sn ORDER BY r2.created_date DESC LIMIT 1) AS previous_rma_number '
				. ' FROM #__at_rma_items AS r '
				. ' LEFT JOIN #__at_rma_request AS rr ON rr.id = r.rma_request_id '
				. ' LEFT JOIN #__at_warranty_items AS wi ON wi.id = r.warranty_item_id '
				. ' LEFT JOIN #__at_products AS p ON p.id = r.product_id '
				. ' LEFT JOIN #__users AS u ON u.customer_id = r.customer_id '
				. ' LEFT JOIN #__at_rma_status AS rs ON rs.status_code = r.`status` '
				. ' WHERE r.id = '. $db->Quote($cid);
				
				$db->setQuery( $query );
				$row = $db->loadObject();
				
				if($currentUser->gid == 24) { // distributor, must see from groups management first
					$query = " SELECT gx.group_id, ga.`access` "
					.	" FROM #__at_group_xref AS gx "
					.	" LEFT JOIN #__at_group_access AS ga ON ga.group_id = gx.group_id "
					.	" WHERE gx.user_id = ".$currentUser->id
					.	" ";
					
					$db->setQuery( $query );
					$group = $db->loadObject();
					
					//echo print_r($group);
					$this->assignRef('group', $group);
					
				} 
				
				/* FILES */
				$query = " SELECT d.id, d.`status`, d.filename,d.created_date,d.is_airway_bill, s.status_code, s.status_name FROM #__at_rma_downloads AS d "
				.	" LEFT JOIN #__at_rma_status AS s ON s.status_code = d.status "
				.	" WHERE d.rma_item_id = ".$db->Quote($cid)." AND (d.status != 'RMAORDER' AND d.status != 'RMAREQUEST') "
				.	" ORDER BY d.created_date ASC ";
				
				$db->setQuery( $query );
				$filenames = $db->loadObjectList();
				
				$filenameArr = array();
				
				foreach($filenames as $f) :
				$filenameArr[$f->status_code.'-'.$f->is_airway_bill]['is_awb'] = $f->is_airway_bill;
				$filenameArr[$f->status_code.'-'.$f->is_airway_bill]['title'] = $f->status_name.(($f->is_airway_bill == 1)?' - Airway Bill':'');
				$filenameArr[$f->status_code.'-'.$f->is_airway_bill]['object_file'][] = $f->id."|".date("d/m/Y H:i",strtotime($f->created_date))."|".$f->filename;
				endforeach;
				
				/* FILES - RMA ORDER / REQUEST */
				$query = " SELECT * FROM #__at_rma_downloads "
				.	" WHERE rma_item_id = ".$db->Quote($cid)." AND (`status` = 'RMAORDER' OR `status` = 'RMAREQUEST') "
				.	" ORDER BY created_date ASC ";
				
				$db->setQuery( $query );
				$filenames = $db->loadObjectList();
				
				$filenameRMAArr = array();
				if(!empty($filenames)) {
					foreach($filenames as $f) :
					$status = '';
					switch($f->status) {
						case 'RMAORDER': $status = 'RMA Order'; break;
						case 'RMAREQUEST': $status = 'RMA Request'; break;
					}
					$filenameRMAArr[$f->status]['title'] = $status;
					$filenameRMAArr[$f->status]['object_file'][] = $f->id."|".date("d/m/Y H:i",strtotime($f->created_date))."|".$f->filename;
					endforeach;
				}
				
				if($row->replacement_date != '0000-00-00') $replacement_date = date("d/m/Y",strtotime($row->replacement_date));
				//if($row->rma_assigned_date != '0000-00-00') $rma_assigned_date = date("d/m/Y",strtotime($row->rma_assigned_date));
				if($row->received_date != '0000-00-00') $received_date = date("d/m/Y",strtotime($row->received_date));
				if($row->shipped_date != '0000-00-00') $shipped_date = date("d/m/Y",strtotime($row->shipped_date));
				if($row->closed_date != '0000-00-00') $closed_date = date("d/m/Y",strtotime($row->closed_date));
				
				if($currentUser->gid == 25 || $currentUser->gid == 32 || $currentUser->gid == 34) { 
					$lists['replacement_date'] 	=  JHTML::calendar($replacement_date, 'replacement_date', 'replacement_date', '%d/%m/%Y', ' class="validate-dates" onblur="javascript:void(0)" ')."<br />Date Format : DD/MM/YYYY ";
					//$lists['rma_assigned_date'] 	=  JHTML::calendar($rma_assigned_date, 'rma_assigned_date', 'rma_assigned_date', '%d/%m/%Y', ' class="validate-dates" onblur="javascript:void(0)" ')."<br />Date Format : DD/MM/YYYY ";
					$lists['received_date'] 	=  JHTML::calendar($received_date, 'received_date', 'received_date', '%d/%m/%Y', ' class="validate-dates" onblur="javascript:void(0)" ')."<br />Date Format : DD/MM/YYYY ";
					$lists['shipped_date'] 		=  JHTML::calendar($shipped_date, 'shipped_date', 'shipped_date', '%d/%m/%Y', ' class="validate-dates" onblur="javascript:void(0)" ')."<br />Date Format : DD/MM/YYYY ";
					$lists['closed_date'] 		=  JHTML::calendar($closed_date, 'closed_date', 'closed_date', '%d/%m/%Y', ' class="validate-dates" onblur="javascript:void(0)" ')."<br />Date Format : DD/MM/YYYY ";
				}
				
				if($row->expired_date_manual != '0000-00-00' && isset($row->expired_date_manual) ):
				$row->real_expired_date = date("d/m/Y", strtotime($row->expired_date_manual));
				elseif($row->extended_expired_date != '0000-00-00' && isset($row->extended_expired_date)) : 
				$row->real_expired_date = date("d/m/Y", strtotime($row->extended_expired_date));
				elseif($row->expired_date != '0000-00-00' && isset($row->expired_date) ) :
				$row->real_expired_date = date("d/m/Y", strtotime($row->expired_date));
				else :
				$row->real_expired_date = '-';
				endif;
				
				$row->purchase_date = date("d/m/Y", strtotime($row->purchase_date));
				$row->rma_request_date = date("d/m/Y", strtotime($row->rma_request_date));
				
				$this->assignRef('item',		$row);
				$this->assignRef('layout',		$layout);
				$this->assignRef('user', 		$currentUser);
				$this->assignRef('downloads', $filenameArr);
				$this->assignRef('rmas', $filenameRMAArr);
				$this->assignRef('lists',		$lists);
				
				} else if($layout == 'submitrma') {
				
				$query = " SELECT country FROM #__at_countries WHERE id = '".$currentUser->country_id."' ";
				$db->setQuery( $query );
				$currentUser->country_name = $db->loadResult();
				
				$this->assignRef('user', 		$currentUser);
				$this->assignRef('companiesHTML', $this->getCompanies());
				
				} else if($layout == 'checkrma') {
				// check rma
				
				} else { // listing
				
				$filter_order		= $mainframe->getUserStateFromRequest( "$option.rmarequest.filter_order",	'filter_order',		'r.created_date',	'cmd' );
				$filter_order_Dir	= $mainframe->getUserStateFromRequest( "$option.rmarequest.filter_order_Dir",	'filter_order_Dir',	'DESC',		'word' );
				$filter_status		= $mainframe->getUserStateFromRequest( "$option.rmarequest.filter_status",	'filter_status',	'',		'word' );
				$filter_distributor		= $mainframe->getUserStateFromRequest( "$option.rmarequest.filter_distributor",	'filter_distributor',	0,'int' );
				$filter_country		= $mainframe->getUserStateFromRequest( "$option.rmarequest.filter_country",	'filter_country',	0,	'int' );
				
				$search				= $mainframe->getUserStateFromRequest( "$option.rmarequest.search",			'search', 			'',		'string' );
				
				if (strpos($search, '"') !== false) {
					$search = str_replace(array('=', '<'), '', $search);
				}
				
				$limit		= $mainframe->getUserStateFromRequest( 'global.list.limit', 'limit', $mainframe->getCfg('list_limit'), 'int' );
				$limitstart = $mainframe->getUserStateFromRequest( $option.'.rmarequest.limitstart', 'limitstart', 0, 'int' );
				
				$where = array();
				if (isset( $search ) && $search!= '')
				{
					$searchEscaped = $db->Quote( '%'.$db->getEscaped( $search, true ).'%', false );
					$where[] = ' r.rmacode LIKE '.$searchEscaped
					. ' OR p.product_no LIKE '.$searchEscaped
					. ' OR p.model_no LIKE '. $searchEscaped 
					. ' OR r.requested_sn LIKE '. $searchEscaped
					. ' OR wi.serial_no LIKE '. $searchEscaped
					. ' OR wi.serial_no_2 LIKE '. $searchEscaped;
				}
				
				if($filter_status) {
					$where[] = 'r.`status` = '. $db->Quote( $filter_status, false );
				}
				
				// exclude any child group id's for this user
				$pgids = $acl->get_group_children( $currentUser->get('gid'), 'ARO', 'RECURSE' );
				
				
				if($currentUser->gid == 24) { // distributor, see his own data
					
					$where[] = ' wi.customer_id = '.$currentUser->customer_id;
					$where[] = ' u.country_id = '.$currentUser->country_id;
					
				} 
				
				if($currentUser->gid == 23) { // Manager, can his own country, and can see other data within country but diff user
					
					$where[] = ' u.country_id = '.$currentUser->country_id;
					
				}
				
				if($filter_distributor) {
					$where[] = ' u.customer_id = '.$filter_distributor;
				}
				
				if($filter_country) {
					$where[] = ' u.country_id = '. $filter_country;
				}
				
				$orderby 	= ' ORDER BY '. $filter_order .' '. $filter_order_Dir;
				
				$where 		= ( count( $where ) ? ' WHERE (' . implode( ') AND (', $where ) . ')' : '' );
				
				$query = 'SELECT COUNT(r.id)'
				. ' FROM #__at_rma_items AS r '
				. ' LEFT JOIN #__at_rma_request AS rr ON rr.id = r.rma_request_id '
				. ' LEFT JOIN #__at_warranty_items AS wi ON wi.id = r.warranty_item_id '
				. ' LEFT JOIN #__at_products AS p ON p.id = r.product_id '
				. ' LEFT JOIN #__users AS u ON u.customer_id = r.customer_id AND u.customer_id != \'\' '
				. ' LEFT JOIN #__at_countries AS c ON c.id = u.country_id '
				. $filter
				. $where
				;
				$db->setQuery( $query );
				$total = $db->loadResult();
				
				jimport('joomla.html.pagination');
				$pagination = new JPagination( $total, $limitstart, $limit );
				
				/*$tmpqry = 	" (CASE "
					.	"	WHEN r.is != '' THEN wi.serial_no_2 "
					. " WHEN wi.serial_no != '' THEN wi.serial_no" 
					. " 	ELSE 'N/A' "
					. " END)"
					. " AS real_serial_no ";
				*/								
				
				$query = 'SELECT r.*, rr.fullname AS customer_name, p.product_no, p.model_no, p.product_name, c.country, u.name AS distributor_name, wi.serial_no, wi.serial_no_2 , r.replacement_pn, p2.model_no AS model_no2 '
				. ' FROM #__at_rma_items AS r '
				. ' LEFT JOIN #__at_rma_request AS rr ON rr.id = r.rma_request_id '
				. ' LEFT JOIN #__at_warranty_items AS wi ON wi.id = r.warranty_item_id '
				. ' LEFT JOIN #__at_products AS p ON p.id = r.product_id '
				. ' LEFT JOIN #__at_products AS p2 ON p2.product_no = r.replacement_pn '
				. ' LEFT JOIN #__users AS u ON r.customer_id = u.customer_id AND u.customer_id != \'\' '
				. ' LEFT JOIN #__at_countries AS c ON c.id = u.country_id '
				. $filter
				. $where
				. $orderby
				;
				
				$db->setQuery( $query, $pagination->limitstart, $pagination->limit );
				$rows = $db->loadObjectList();
				
				// table ordering
				$lists['order_Dir']	= $filter_order_Dir;
				$lists['order']		= $filter_order;
				
				// statuses
				$lists['status'] = $helper->statusType($filter_status);
				
				// search filter
				$lists['search']= $search;
				
				// company filter
				$lists['companies'] = $helper->getDistributorFilter($filter_distributor, $filter_country);
				
				// country filter
				$lists['countries'] = $helper->getCountryFilter($filter_country);
				
				$rmastatus = $helper->getRMAStatusTextArray();
				
				$this->assignRef('user',		JFactory::getUser());
				$this->assignRef('lists',		$lists);
				$this->assignRef('items',		$rows);
				$this->assignRef('pagination',	$pagination);
				
				$this->assignRef('rmastatus', $rmastatus);
			}
			/**
				* 25 = Super Administrator
				* 32 = Logistics
				* 31 = Store
				* 34 = Supervisor
			**/
			if($currentUser->gid == 25 || $currentUser->gid == 32 || $currentUser->gid == 34 || $currentUser->gid == 31) { 
				
				// rma statuses
				$helper = new ATelmanHelper();
				$statusesHTML = $helper->statusTypeUpdate($row->status);
				
				} else {
				
				$query = " SELECT status_name FROM #__at_rma_status WHERE  status_code = '".$row->status."' ";
				$db->setQuery( $query );
				$statusesHTML = $db->loadResult();
				
			}
			
			$this->assignRef('statusesHTML', $statusesHTML);
			
			parent::display($tpl);
		}
		
		/*
			*
			*
			*
		*/
		function getCompanies() {
		
			global $mainframe;
			$db = JFactory::getDBO(); 
			$user = JFactory::getUser();
			
			$where = array();
			if($user->gid == 23) { // Manager
				$where[] = ' u.country_id = '. $db->Quote($user->country_id,false);	
				$where[] = ' u.country_id != \'\' ';
				$where[] = ' u.customer_id != \'\' ';
				$where[] = ' u.gid != 25 '; // not Super Administrator
			}
			
			$where = (count($where)? ' WHERE '. implode(' AND ', $where) : '');
			
			$query = " SELECT c.* FROM #__users AS u "
			.	" RIGHT JOIN #__at_companies AS c ON c.customer_id = u.customer_id "
			.	$where 
			." GROUP BY u.customer_id "
			." ORDER BY c.company_name ASC ";
			
			$db->setQuery( $query );
			$rows = $db->loadObjectList();
			
			$company = array();
			
			$company[] = JHTML::_('select.option',  '',  '-- Select Company --' );
			foreach($rows as $r):
			$company[] = JHTML::_('select.option',  $r->customer_id,  JText::_( $r->company_name .' ['.$r->customer_id.']' ) );
			endforeach;
			
			return JHTML::_('select.genericlist',   $company, 'fullname_tmp', 'class="inputbox required" size="1" style="width:100%;" onchange="javascript:loadCustomer(this.value)" ', 'value', 'text' , $user->customer_id);
		}
		
	}			