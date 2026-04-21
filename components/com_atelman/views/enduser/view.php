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
	class AtelmanViewEndUser extends JView
	{
		function display($tpl=null)
		{
			global $mainframe, $option;
			
			$db				=& JFactory::getDBO();
			
			$itemid = JRequest::getVar('Itemid');
			$application = JFactory::getApplication();
			$menu = $application->getMenu();
			$item = $menu->getItem( $itemid );
			
			$session =& JFactory::getSession();
			
			$enduser_data = $session->get('enduser_data');

			$this->assignRef('enduser_data',	$enduser_data	);
			$this->assignRef('lists',		$lists);
			$this->assignRef('items',		$rows);
			
			$this->assignRef('item', $item);
			$this->assignRef('statusesHTML', $statusesHTML);
			$this->assignRef('companiesHTML', $this->getCompanies());
			
			$this->assignRef('myenduserdata', $this->getMyEndUserData($enduser_data['id']));
			
			$doc =& JFactory::getDocument();
			
			$mainframe->setPageTitle('Allied Telesis - End User RMA Request'); //- creates custom title as it should
			
			parent::display($tpl);
		}
		
		function getMyEndUserData($id) {
			$db = JFactory::getDBO(); 
		
			if(empty($id)) return;
			
			$query = " SELECT * FROM #__at_endusers WHERE id = '$id' ";
				$db->setQuery($query);
				$data = $db->loadObject();
			
			return $data;
		}
		
		function getCompanies() {
			
			global $mainframe;
			$db = JFactory::getDBO(); 
			$user = JFactory::getUser();
			
			$where = array();
			/*if($user->gid == 23) { // Manager
				$where[] = ' u.country_id = '. $db->Quote($user->country_id,false);	
				$where[] = ' u.country_id != \'\' ';
				$where[] = ' u.customer_id != \'\' ';
				$where[] = ' u.gid != 25 '; // not Super Administrator
			}*/
			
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
			$company[] = JHTML::_('select.option',  $r->customer_id.'|'.$r->company_name,  JText::_( $r->company_name .' ['.$r->customer_id.']' ) );
			endforeach;
			
			return JHTML::_('select.genericlist',   $company, 'customer', 'class="inputbox required" size="1" style="width:100%;" ', 'value', 'text' , '');
		}
		
	}	