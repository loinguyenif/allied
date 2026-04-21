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
	class AtelmanViewServiceContract extends JView
	{
		function display($tpl=null)
		{
			global $mainframe, $option;
			
			$db				=& JFactory::getDBO();
			$currentUser	=& JFactory::getUser();
			$acl			=& JFactory::getACL();
			
			$helper = new ATelmanHelper();
			
			$layout			=	JRequest::getVar('layout');
			
			if($layout == 'edit') {
				
				$cid	=	JRequest::getCmd('cid');
				
				$query = 'SELECT s.*,cp.id AS service_contract_item_id , cp.serial_no, cp.model_no, cp.part_no,  u.name AS distributor_name '
				. ' FROM #__at_service_contract AS s '
				. ' LEFT JOIN #__at_service_contract_product_xref AS cp ON cp.service_contract_id = s.id '
				. ' LEFT JOIN #__users AS u ON u.customer_id = s.customer_id '
				. ' WHERE cp.id = '. $db->Quote($cid);
				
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
				
				
				
				if($row->replacement_date != '0000-00-00') $replacement_date = date("d/m/Y",strtotime($row->replacement_date));
				//if($row->rma_assigned_date != '0000-00-00') $rma_assigned_date = date("d/m/Y",strtotime($row->rma_assigned_date));
				
				if($currentUser->gid == 25 || $currentUser->gid == 32 || $currentUser->gid == 34) { 
					$lists['start_date'] 		=  JHTML::calendar(date("d/m/Y", strtotime($row->start_date)), 'start_date', 'start_date', '%d/%m/%Y', ' class="validate-dates" onblur="javascript:void(0)" ')."<br />Date Format : DD/MM/YYYY ";
					$lists['expiry_date'] 		=  JHTML::calendar(date("d/m/Y", strtotime($row->expiry_date)), 'expiry_date', 'expiry_date', '%d/%m/%Y', ' class="validate-dates" onblur="javascript:void(0)" ')."<br />Date Format : DD/MM/YYYY ";
				}
				
				
				$this->assignRef('item',		$row);
				$this->assignRef('layout',		$layout);
				$this->assignRef('user', 		$currentUser);
				$this->assignRef('downloads', $filenameArr);
				$this->assignRef('lists',		$lists);
				$this->assignRef('companiesHTML', $this->getCompanies());
			} 
			else if($layout == 'submitcontract') 
			{

				$query = " SELECT country FROM #__at_countries WHERE id = '".$currentUser->country_id."' ";
				$db->setQuery( $query );
				$currentUser->country_name = $db->loadResult();
				
				$lists['expiry_date'] 	=  JHTML::calendar('', 'expiry_date', 'expiry_date', '%d/%m/%Y', ' class="validate-dates" onblur="javascript:void(0)" ')."<br />Date Format : DD/MM/YYYY ";
				
				$this->assignRef('user', 		$currentUser);
				$this->assignRef('lists', $lists);
				$this->assignRef('companiesHTML', $this->getCompanies());
				
			} 
			else 
			{ // listing
				
				$filter_order		= $mainframe->getUserStateFromRequest( "$option.servicecontract.filter_order",	'filter_order',		's.created_date',	'cmd' );
				$filter_order_Dir	= $mainframe->getUserStateFromRequest( "$option.servicecontract.filter_order_Dir",	'filter_order_Dir',	'DESC',		'word' );
				$filter_expiry			= $mainframe->getUserStateFromRequest( "$option.servicecontract.filter_expiry",	'filter_expiry',	0,		'int' );
				$filter_distributor		= $mainframe->getUserStateFromRequest( "$option.servicecontract.filter_distributor",	'filter_distributor',	0,'int' );
				
				$search				= $mainframe->getUserStateFromRequest( "$option.servicecontract.search",			'search', 			'',		'string' );
				
				if (strpos($search, '"') !== false) {
					$search = str_replace(array('=', '<'), '', $search);
				}
				
				$limit		= $mainframe->getUserStateFromRequest( 'global.list.limit', 'limit', $mainframe->getCfg('list_limit'), 'int' );
				$limitstart = $mainframe->getUserStateFromRequest( $option.'.servicecontract.limitstart', 'limitstart', 0, 'int' );
				
				$where = array();
				if (isset( $search ) && $search!= '')
				{
					$searchEscaped = $db->Quote( '%'.$db->getEscaped( $search, true ).'%', false );
					$where[] = ' s.service_contract_no LIKE '.$searchEscaped
					. ' OR cp.part_no LIKE '.$searchEscaped
					. ' OR cp.model_no LIKE '. $searchEscaped 
					. ' OR cp.serial_no LIKE '. $searchEscaped;
				}
				
				$orderby 	= ' ORDER BY '. $filter_order .' '. $filter_order_Dir;
				
				if($filter_expiry == 1) {
					$where[] = ' s.expiry_date > '. $db->Quote( date("Y-m-d", time()) , false );
					$where[] = ' s.expiry_date <= DATE_ADD(CURDATE(), INTERVAL 6 MONTH)';
					// order asc
					$orderby 	= ' ORDER BY s.expiry_date ASC ,  '. $filter_order .' '. $filter_order_Dir;
				}
				
				// exclude any child group id's for this user
				$pgids = $acl->get_group_children( $currentUser->get('gid'), 'ARO', 'RECURSE' );
				
				
				if($currentUser->gid == 24) { // distributor, see his own data
					
					$where[] = ' s.customer_id LIKE '.$db->Quote($currentUser->customer_id);
					//$where[] = ' u.country_id = '.$currentUser->country_id;
					
				} 
				
				if($currentUser->gid == 23) { // Manager, can see his own country, and can see other data within country but diff user
						$query = " SELECT GROUP_CONCAT('\'',customer_id,'\'') FROM #__users WHERE country_id = ". $currentUser->country_id ." ";
							$db->setQuery($query);
							$result = $db->loadResult();
						$where[] = ' s.customer_id IN ('.$result.')';	
				}
				
				if($filter_distributor) {
					$where[] = ' s.customer_id LIKE '. $db->Quote($filter_distributor);
				}
				
				
				
				$where 		= ( count( $where ) ? ' WHERE (' . implode( ') AND (', $where ) . ')' : '' );
				
				$query = 'SELECT COUNT(cp.id) '
				. ' FROM #__at_service_contract_product_xref AS cp '
				. ' LEFT JOIN #__at_service_contract AS s ON s.id = cp.service_contract_id '
				. $filter
				. $where
				;
				$db->setQuery( $query );
				$total = $db->loadResult();

				jimport('joomla.html.pagination');
				$pagination = new JPagination( $total, $limitstart, $limit );
				
				$query = 'SELECT cp.*,s.*, CASE WHEN s.customer_id != \'\' THEN (SELECT u.name FROM #__users AS u WHERE u.customer_id = s.customer_id LIMIT 1) ELSE \'\' END AS distributor_name  , cp.id AS pid '
				. ' FROM #__at_service_contract_product_xref AS cp '
				. ' LEFT JOIN #__at_service_contract AS s ON s.id = cp.service_contract_id '
				. $filter
				. $where
				. $orderby;
				
				$db->setQuery( $query, $pagination->limitstart, $pagination->limit );
				$rows = $db->loadObjectList();
				
				
				
				// table ordering
				$lists['order_Dir']	= $filter_order_Dir;
				$lists['order']		= $filter_order;
				
				// expiry
				$lists['expiry'] = $this->getMostExpiry($filter_expiry);
				
				// search filter
				$lists['search']= $search;
				
				// company filter
				$lists['companies'] = $helper->getDistributorFilter($filter_distributor, $filter_country);
				
				
				// country filter
				//$lists['countries'] = $helper->getCountryFilter($filter_country);
				
				//$rmastatus = $helper->getRMAStatusTextArray();
				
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
		
		function getMostExpiry($filter_expiry) {
			$expiry = array();
			$expiry[] = JHTML::_('select.option',  '',  '-- due to 6 month expired --' );
			$expiry[] = JHTML::_('select.option',  0,  'No' );
			$expiry[] = JHTML::_('select.option',  1,  'Yes' );
			
			return JHTML::_('select.genericlist',   $expiry, 'filter_expiry', 'class="inputbox" size="1" onchange="document.adminForm.submit( );"', 'value', 'text', "$filter_expiry" );
		}
		
	}			