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
	class AtelmanModelAtelProduct extends JModel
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
			
			$user = JFactory::getUser();
			$db =& JFactory::getDBO();
			
			$db->setQuery( 'SELECT * FROM #__at_products WHERE id IN ('.implode(',',$cid).')');
			$items = $db->loadObjectList();
			
			$db->setQuery( 'DELETE FROM #__at_products WHERE id IN ('.implode(',',$cid).')' );
			
			if($db->query()) {
				
				foreach($items as $item) : 
				JPluginHelper::importPlugin('atelesis','logs');
				$dispatcher 					=& JDispatcher::getInstance();
				$log->section 				= 'PRODUCT_ITEM';
				$log->action_type 		= 'DELETE';  
				$log->action_by 			= $user->id;  
				$log->action_remarks 	= 'Delete Product - '. $item->model_no.' ('.$item->product_no.') ';  
				$log->id 							= '';
				
				$before_update				= json_encode($item);
				$after_update 				= json_encode(array());
				
				// Fire the onAfterStoreUser trigger
				$dispatcher->trigger('onAfterAction',  array($log, $before_update, $after_update));
				endforeach;
				return true;
			}
			
			return false;
		}
		
		function save($post) 
		{
			$db =& JFactory::getDBO();	
			$user = JFactory::getUser();
			
			$atelproduct =& JTable::getInstance('AtelProduct','Table');
			
			if( !$atelproduct->bind( $post ) ){
				return false;
			} 
			
			$atelproduct->id = $post['cid'];
			
			$item = array();
			
			if($post['cid']) {
				$query = " SELECT * FROM #__at_products WHERE id = ". $db->Quote($post['cid'], false);
				$db->setQuery( $query );
				$item = $db->loadObject();
			}
			
			if($atelproduct->store()) {
				
				JPluginHelper::importPlugin('atelesis','logs');
				$dispatcher =& JDispatcher::getInstance();
				$log->section = 'PRODUCT_ITEM';
				if($post['cid']) {
					$log->action_type = 'EDIT_SAVE';  
					} else {
					$log->action_type = 'NEW_SAVE';  
				}
				$log->action_by 			= $user->id;  
				$log->action_remarks 	= 'Saving Product Item on Part Number : '.(($post['product_no'])?$post['product_no']:'N/A');  
				$log->id 							= (($item->id)?$item->id:$atelproduct->id);
				
				$before_update = json_encode($item);
				$after_update = json_encode($post);
				
				// Fire the onAfterStoreUser trigger
				$dispatcher->trigger('onAfterAction',  array($log, $before_update, $after_update));
				
				return $atelproduct;
			}
			return false;
		}
		
		/*
			Get SErial Number by Keyword
			
			Now : Need to enhance it whether this user is Manager or not. If yes, grab country, and get all user within those country
			
		*/
		function getSerialNoByKeyword($keyword = '') {
			
			if(empty($keyword)) return false;
			
			$db =& JFactory::getDBO();
			$user = JFactory::getUser();
			
			$query = " SELECT customer_id, country_id FROM #__users WHERE id = ". $user->id;
			$db->setQuery( $query );
			$tmpobj = $db->loadObject();
			
			$customer_id 		= 	$tmpobj->customer_id;
			$country_id 		= 	$tmpobj->country_id;
			$group_id 			= 	$user->gid; // 23	= Manager, 24 = Distributor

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
			
			$keyword = strtolower($keyword);
			$keywordEscaped = $db->Quote( $db->getEscaped( $keyword, true ).'%', false );
			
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
		
		/*function getItems( )
			{
			global $mainframe, $option;
			$db	=& JFactory::getDBO();
			
			$filter_order		= $mainframe->getUserStateFromRequest( 'com_search.filter_order',		'filter_order',		'hits', 'cmd' );
			$filter_order_Dir	= $mainframe->getUserStateFromRequest( 'com_search.filter_order_Dir',	'filter_order_Dir',	'',		'word' );
			$limit				= $mainframe->getUserStateFromRequest( 'global.list.limit',				'limit',			$mainframe->getCfg('list_limit'), 'int' );
			$limitstart			= $mainframe->getUserStateFromRequest( 'com_search.limitstart',			'limitstart',		0,		'int' );
			$search				= $mainframe->getUserStateFromRequest( 'com_search.search',				'search',			'',		'string' );
		if (strpos($search, '"') !== false) {
		$search = str_replace(array('=', '<'), '', $search);
		}
		$search = JString::strtolower($search);
		$showResults		= JRequest::getInt('search_results');
		
		// sanitize $filter_order
		if (!in_array($filter_order, array('search_term', 'hits'))) {
		$filter_order = 'hits';
		}
		
		if (!in_array(strtoupper($filter_order_Dir), array('ASC', 'DESC'))) {
		$filter_order_Dir = '';
		}
		
		// table ordering
		if ( strtoupper($filter_order_Dir) == 'ASC' ) {
		$this->lists['order_Dir'] = 'ASC';
		} else {
		$this->lists['order_Dir'] = 'DESC';
		}
		$this->lists['order'] = $filter_order;
		
		// search filter
		$this->lists['search']= $search;
		
		$where = array();
		if ($search) {
		$where[] = 'LOWER( search_term ) LIKE '.$db->Quote( '%'.$db->getEscaped( $search, true ).'%', false );
		}
		
		$where 		= ( count( $where ) ? ' WHERE ' . implode( ' AND ', $where ) : '' );
		
		$orderby 	= ' ORDER BY '. $filter_order .' '. $filter_order_Dir .', hits DESC';
		
		// get the total number of records
		$query = 'SELECT COUNT(*)'
		. ' FROM #__core_log_searches'
		. $where;
		$db->setQuery( $query );
		$total = $db->loadResult();
		
		jimport( 'joomla.html.pagination' );
		$pageNav = new JPagination( $total, $limitstart, $limit );
		
		$query = ' SELECT * '
		. ' FROM #__core_log_searches '
		. $where
		. $orderby;
		$db->setQuery( $query, $pageNav->limitstart, $pageNav->limit );
		
		$rows = $db->loadObjectList();
		
		JPluginHelper::importPlugin( 'search' );
		
		if (!class_exists( 'JSite' ))
		{
		// This fools the routers in the search plugins into thinking it's in the frontend
		require_once( JPATH_COMPONENT.DS.'helpers'.DS.'site.php' );
		}
		
		for ($i=0, $n = count($rows); $i < $n; $i++) {
		// determine if number of results for search item should be calculated
		// by default it is `off` as it is highly query intensive
		if ( $showResults ) {
		$results = $mainframe->triggerEvent( 'onSearch', array( $rows[$i]->search_term ) );
		
		$count = 0;
		for ($j = 0, $n2 = count( $results ); $j < $n2; $j++) {
		$count += count( $results[$j] );
		}
		
		$rows[$i]->returns = $count;
		} else {
		$rows[$i]->returns = null;
		}
		}
		
		return $rows;
		}
		*/
		}
				