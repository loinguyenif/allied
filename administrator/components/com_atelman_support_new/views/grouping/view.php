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
class ATelmanViewGrouping extends JView
{
	function display($tpl=null)
	{
		global $mainframe, $option;

		$db				=& JFactory::getDBO();
		$currentUser	=& JFactory::getUser();
		$acl			=& JFactory::getACL();

		$layout			=	JRequest::getVar('layout');

		if($layout == 'edit') {
			
			$cid	=	JRequest::getCmd('cid');
			
			$query = 'SELECT g.*, ga.access '
						. ' FROM #__at_groups AS g '
						. ' LEFT JOIN #__at_group_access AS ga ON ga.group_id = g.id '
						. ' WHERE id = '. $db->Quote($cid);
						
				$db->setQuery( $query );
				$row = $db->loadObject();

			// Country
			$query = 'SELECT country_id FROM #__at_group_country_xref WHERE group_id = '. $cid;
				$db->setQuery( $query );
				$countryArr = $db->loadResultArray();
				
			$helper = new ATelmanHelper();
			$country_manager = $helper->countryManager($countryArr);
			
			// Distributor from User Management
			$query = 'SELECT user_id FROM #__at_group_distributor_xref WHERE group_id = '. $cid;
				$db->setQuery( $query );
				$distributor_id = $db->loadResult();
				
			$distributor_manager = $this->getCompaniesHTML($distributor_id);
			
			// Users
			$query = 'SELECT user_id FROM #__at_group_xref WHERE group_id = '. $cid;
				$db->setQuery( $query );
				$userArr = $db->loadResultArray();
			
			$current_user = $this->getCurrentUserHTML($userArr);
			
			$user_manager = $this->getUserHTML(); 
			
			$this->assignRef('item',		$row);
			$this->assignRef('country_manager', $country_manager);
			$this->assignRef('distributor_manager', $distributor_manager);
			$this->assignRef('user_manager', $user_manager);
			$this->assignRef('current_user', $current_user);
			
		} else { // listing
			$filter_order		= $mainframe->getUserStateFromRequest( "$option.atgrouping.filter_order",		'filter_order',	'a.name',	'cmd' );
			$filter_order_Dir	= $mainframe->getUserStateFromRequest( "$option.atgrouping.filter_order_Dir",	'filter_order_Dir',	'',		'word' );
			$filter_country		= $mainframe->getUserStateFromRequest( "$option.atgrouping.filter_country",		'filter_country',	0,	'int' );
			$filter_distributor		= $mainframe->getUserStateFromRequest( "$option.atgrouping.filter_distributor",		'filter_distributor',	0,	'int' );
			$filter_groupaccess	= $mainframe->getUserStateFromRequest( "$option.atgrouping.filter_groupaccess",	'filter_groupaccess',	'' );
			
			$search				= $mainframe->getUserStateFromRequest( "$option.atgrouping.search",	'search', 	'',	'string' );
			
			$join = '';
			
			if (strpos($search, '"') !== false) {
				$search = str_replace(array('=', '<'), '', $search);
			}
			
			$search = JString::strtolower($search);

			$limit		= $mainframe->getUserStateFromRequest( 'global.list.limit', 'limit', $mainframe->getCfg('list_limit'), 'int' );
			$limitstart = $mainframe->getUserStateFromRequest( $option.'.atgrouping.limitstart', 'limitstart', 0, 'int' );

			$where = array();
			if (isset( $search ) && $search!= '')
			{
				$searchEscaped = $db->Quote( '%'.$db->getEscaped( $search, true ).'%', false );
				$where[] = ' LOWER(g.name) LIKE '.$searchEscaped;
			}
			
			// exclude any child group id's for this user
			$pgids = $acl->get_group_children( $currentUser->get('gid'), 'ARO', 'RECURSE' );
	
			if (is_array( $pgids ) && count( $pgids ) > 0)
			{
				JArrayHelper::toInteger($pgids);
				$where[] = ' a.gid NOT IN (' . implode( ',', $pgids ) . ')';
			}
			$filter = '';
		
			// ensure filter_order has a valid value.
			if (!in_array($filter_order, array('g.name'))) {
				$filter_order = 'g.name';
			}

			if (!in_array(strtoupper($filter_order_Dir), array('ASC', 'DESC'))) {
				$filter_order_Dir = '';
			}

			if($filter_country) {
				$where[] = ' gcnx.country_id = '. $filter_country;
				$join .= ' LEFT JOIN #__at_group_country_xref AS gcnx ON g.id = gcnx.group_id ';
			}
			
			if($filter_distributor) {
				$where[] = ' gcpx.user_id = '. $filter_distributor;
				$join .= ' LEFT JOIN #__at_group_distributor_xref AS gcpx ON g.id = gcpx.group_id ';
			}

			if($filter_groupaccess) {
				$where[] = ' gacc.`access` = '. $db->Quote($filter_groupaccess, false);
				$join .= ' LEFT JOIN #__at_group_access AS gacc ON g.id = gacc.group_id ';
			}

			$orderby = ' ORDER BY '. $filter_order .' '. $filter_order_Dir;
			$where = ( count( $where ) ? ' WHERE (' . implode( ') AND (', $where ) . ')' : '' );

			$query = 'SELECT COUNT(g.id)'
					. ' FROM #__at_groups AS g '
					. $join
					. $filter
					. $where
					;
				$db->setQuery( $query );
				$total = $db->loadResult();

			jimport('joomla.html.pagination');
			$pagination = new JPagination( $total, $limitstart, $limit );

			$query = 'SELECT g.* '
						. ' FROM #__at_groups AS g '
						. $join
						. $filter
						. $where
						. $orderby
						;
				$db->setQuery( $query, $pagination->limitstart, $pagination->limit );
				$rows = $db->loadObjectList();


			// table ordering
			$lists['order_Dir']	= $filter_order_Dir;
			$lists['order']		= $filter_order;

			// search filter
			$lists['search']= $search;

			// distributor filter
			$lists['distributor']= $this->getdistributorFilterHTML($filter_distributor);
			
			// country filter
			$lists['country']= $this->getCountryFilterHTML($filter_country);
			
			// group access
			$options 	= array();
			$options[] 	= JHTML::_('select.option','', '- Access -');
			$options[] 	= JHTML::_('select.option','r', 'Read Only');
			$options[] 	= JHTML::_('select.option','r,w', 'Read / Write');
			$lists['groupaccess']= JHTML::_('select.genericlist', $options, 'filter_groupaccess' , ' onchange="this.form.submit();" ' ,'value','text', $filter_groupaccess);
			
			$this->assignRef('user',		JFactory::getUser());
			$this->assignRef('lists',		$lists);
			$this->assignRef('items',		$rows);
			$this->assignRef('pagination',	$pagination);
		}
		
		$this->assignRef('layout',		$layout);
		parent::display($tpl);
	}
	
	/*
	*
	*
	*
	*/
	function getUserHTML() { 
		$db	=& JFactory::getDBO();
		
		$query = " SELECT u.*, gx.group_id FROM #__users AS u "
				.	" LEFT JOIN #__at_group_xref AS gx ON u.id = gx.user_id " 
				.	" WHERE u.gid = 24 AND gx.user_id IS NULL " // not chosen yet in group_xref
				.	" ORDER BY u.name ASC "; // must distributor only 
				
			$db->setQuery( $query );
			$rows = $db->loadObjectList();
			
		// not finish and if needed
		//$options[] = JHTML::_('select.option','', '--- Select User ---');
		$options = array();
		
		if(!empty($rows)) :
		foreach($rows as $r) :
			$options[] 	= 	JHTML::_('select.option',$r->id, $r->name);
		endforeach;
		endif;
		
		return JHTML::_('select.genericlist', $options, 'user_temp_id' , ' style="height:200px;width:200px;" multiple="multiple" ' ,'value','text', '');
	}
	function getCurrentUserHTML($userArr = array()) {
		
		$db	=& JFactory::getDBO();
		
		$html = '';
		
		$options = array();
		
		if(!empty($userArr)) :
		foreach($userArr as $userid) :
			$query = " SELECT * FROM #__users WHERE id = '$userid' ";
				$db->setQuery( $query );
				$row = $db->loadObject();
			
			$options[] 	= 	JHTML::_('select.option',$userid, $row->name);
			$hidden .= '<input type="hidden" id="current-user-manager-'.$userid.'" name="usersmanager[]" value="'.$userid.'" />';
		endforeach;
		endif;
		
		$html .= JHTML::_('select.genericlist', $options, 'tmp_usersmanager' , ' style="height:200px;width:200px;" multiple="multiple" readonly="readonly" ' ,'value','text', '');
		$html .= $hidden;
		
		return $html;
	}
	function getCompaniesHTML($distributor_id = 0) {

		$db	=& JFactory::getDBO();
		
		$query = 'SELECT * FROM #__users WHERE gid = 24 ORDER BY name ASC ';
			$db->setQuery( $query );
			$rows = $db->loadObjectList();
		
		$options[] = JHTML::_('select.option',0, '-- Select Distributor ---');
		foreach($rows as $r) :
			$options[] 	= 	JHTML::_('select.option',$r->id, $r->name);
		endforeach;
		
		$html = JHTML::_('select.genericlist', $options, 'distributor_id[]' , ' ' ,'value','text', $distributor_id);
		
		return $html;
	}
	function getdistributorFilterHTML($filter_distributor = 0) {
		$db	=& JFactory::getDBO();
		
		$query = 'SELECT * FROM #__users WHERE gid = 24 ORDER BY name ASC'; // distributor
			$db->setQuery( $query );
			$rows = $db->loadObjectList();
		
		$options[] = JHTML::_('select.option',0, 'All Distributor');
		foreach($rows as $r) :
			$options[] 	= 	JHTML::_('select.option',$r->id, $r->name);
		endforeach;
		
		$html = JHTML::_('select.genericlist', $options, 'filter_distributor' , ' onchange="this.form.submit();" ' ,'value','text', $filter_distributor);
		
		return $html;
	}
	function getCountryFilterHTML($filter_country = 0) {
		$db	=& JFactory::getDBO();
		
		$query = 'SELECT * FROM #__at_countries ORDER BY country ASC';
			$db->setQuery( $query );
			$rows = $db->loadObjectList();
		
		$options[] = JHTML::_('select.option',0, 'All Country');
		foreach($rows as $r) :
			$options[] 	= 	JHTML::_('select.option',$r->id, $r->country);
		endforeach;
		
		$html = JHTML::_('select.genericlist', $options, 'filter_country' , ' onchange="this.form.submit();" ' ,'value','text', $filter_country);
		
		return $html;
	}
}