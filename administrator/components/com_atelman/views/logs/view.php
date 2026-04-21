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
 * @subpackage	Product
 * @since 1.5
 */
class AtelmanViewLogs extends JView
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
			
			$query = 'SELECT l.*, u.name '
						. ' FROM #__at_logs AS l '
						.	' LEFT JOIN #__users AS u ON u.id = l.action_by '
						. ' WHERE l.id = '. $db->Quote($cid);
						
				$db->setQuery( $query );
				$row = $db->loadObject();
		
			$this->assignRef('item',		$row);
			
			
		} else { // listing
			
			$filter_order		= $mainframe->getUserStateFromRequest( "$option.atelmanlogs.filter_order",		'filter_order',		'l.action_date',	'cmd' );
			$filter_order_Dir	= $mainframe->getUserStateFromRequest( "$option.atelmanlogs.filter_order_Dir",	'filter_order_Dir',	'DESC',			'word' );
			$search				= $mainframe->getUserStateFromRequest( "$option.atelmanlogs.search",			'search', 			'',			'string' );
		
			if (strpos($search, '"') !== false) {
				$search = str_replace(array('=', '<'), '', $search);
			}
			
			$search = strtolower($search);

			$limit		= $mainframe->getUserStateFromRequest( 'global.list.limit', 'limit', $mainframe->getCfg('list_limit'), 'int' );
			$limitstart = $mainframe->getUserStateFromRequest( $option.'.atelmanlogs.limitstart', 'limitstart', 0, 'int' );

			$where = array();
		
			if (isset( $search ) && $search!= '')
			{
				$searchEscaped = $db->Quote( '%'.$db->getEscaped( strtolower($search), true ).'%', false );
				$where[] = 'LOWER(l.section) LIKE '.$searchEscaped.' OR LOWER(l.action_type) LIKE '.$searchEscaped.' OR LOWER(u.name) LIKE '.$searchEscaped;
			}
		
			
			$filter = '';

			// ensure filter_order has a valid value.
			if (!in_array($filter_order, array('l.action_date'))) {
				$filter_order = 'l.id';
			}

			if (!in_array(strtoupper($filter_order_Dir), array('DESC'))) {
				$filter_order_Dir = 'ASC';
			}

			$orderby = ' ORDER BY '. $filter_order .' '. $filter_order_Dir;
			$where = ( count( $where ) ? ' WHERE (' . implode( ') AND (', $where ) . ')' : '' );

			$query = 'SELECT COUNT(l.id)'
					. ' FROM #__at_logs AS l '
					. $filter
					. $where
					;
				$db->setQuery( $query );
				$total = $db->loadResult();

			jimport('joomla.html.pagination');
			$pagination = new JPagination( $total, $limitstart, $limit );

			$query = 'SELECT l.*, u.name '
						. ' FROM #__at_logs AS l '
						.	' LEFT JOIN #__users AS u ON u.id = l.action_by '
						. $filter
						. $where
						. $orderby
						;
					
				$db->setQuery( $query, $pagination->limitstart, $pagination->limit );
				$rows = $db->loadObjectList();
			
			//$lists['type'] 	= JHTML::_('select.genericlist',   $types, 'filter_type', 'class="inputbox" size="1" onchange="document.adminForm.submit( );"', 'value', 'text', "$filter_type" );

			// table ordering
			$lists['order_Dir']	= $filter_order_Dir;
			$lists['order']		= $filter_order;

			// search filter
			$lists['search']= $search;

			$this->assignRef('user',		JFactory::getUser());
			$this->assignRef('lists',		$lists);
			$this->assignRef('items',		$rows);
			$this->assignRef('pagination',	$pagination);
		} 
		
		parent::display($tpl);
	}
}