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
class AtelmanViewWarrantyReg extends JView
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
			
			$query = ' SELECT w.*,w2.*,w.id AS warranty_item_id,  p.product_no,p.model_no,p.warranty, wc.country_name AS country_name_3, u.name AS customer_name, u.id AS customer_user_id '
						.	' , u.is_internal, p.is_previous3years '
						. ' FROM #__at_warranty_items AS w '
						. ' LEFT JOIN #__at_warranty_register AS w2 ON w2.id = w.warranty_id '
						. ' LEFT JOIN #__at_products AS p ON p.id = w.product_id '
						. ' LEFT JOIN #__at_world_countries AS wc ON wc.country_code = w2.country '
						. ' LEFT JOIN #__users AS u ON w.customer_id = u.customer_id '
						. ' WHERE w.id = '. $db->Quote($cid);
						
				$db->setQuery( $query );
				$row = $db->loadObject();
			
			if($currentUser->gid == 24) { // distributor, must see from groups management first
				
				/*$query = " SELECT gx.group_id, ga.`access` "
						.	" FROM #__at_group_xref AS gx "
						.	" LEFT JOIN #__at_group_access AS ga ON ga.group_id = gx.group_id "
						.	" WHERE gx.user_id = ".$currentUser->id
						.	" ";
						
					$db->setQuery( $query );
					$group = $db->loadObject();
				//echo print_r($group);
				$this->assignRef('group', $group);
				*/
				
			} 
			
			if($currentUser->gid == 23) {
				
			}
			
			$helper = new ATelmanHelper();
			
			// this portion to set Expiry Date (Automatically) based on Purchase Date July 1st 2010, and Is_Internal Customer.
			// Nothing to do, just to display it.
			$expired_date_based_on_product = date("d/m/Y", strtotime($row->expired_date));
			$lists['warranty_based_on_product'] = $expired_date_based_on_product.'<input type="hidden" name="expired_date" value="'.$expired_date_based_on_product.'" ';
			
			if($currentUser->gid == 25 || $currentUser->gid == 34) { // if Admin or Supervisor, can edit

				$lists['customer_id'] = $this->getCustomer($row->customer_id);
				$lists['so_no'] = '<input type="text" name="so_no" value="'.$row->so_no.'">';
				$lists['po_no'] = '<input type="text" name="po_no" value="'.$row->po_no.'">';
				$lists['invoice_no'] = '<input type="text" name="invoice_no" value="'.$row->invoice_no.'">';
				$lists['serial_no'] = '<input type="text" name="serial_no" value="'.$row->serial_no.'">';
				$lists['serial_no_2'] = '<input type="text" name="serial_no_2" value="'.$row->serial_no_2.'">';
				$lists['replacement_pn'] = '<input type="text" name="replacement_pn" value="'.$row->replacement_pn.'">';
				$lists['product_no'] = '<input type="text" name="product_no" value="'.$row->product_no.'">';
				$lists['model_no'] = ($row->model_no)?$row->model_no:'N/A';
				
				if($row->purchase_date != '0000-00-00') $purchase_date = date("d/m/Y",strtotime($row->purchase_date));
				if($row->expired_date_manual != '0000-00-00') $expired_date = date("d/m/Y",strtotime($row->expired_date_manual));
				// purchase date
				
				$lists['purchase_date'] =  JHTML::calendar($purchase_date, 'purchase_date', 'purchase_date', '%d/%m/%Y', ' class="validate-dates" onblur="javascript:void(0)" ')." Date Format : DD/MM/YYYY ";
				
				// expired_date
				$lists['expired_date'] =  JHTML::calendar($expired_date, 'expired_date_manual', 'expired_date_manual', '%d/%m/%Y', ' class="validate-dates" ')." Date Format : DD/MM/YYYY ";
				
				// extended_warranty
				$lists['extended_warranty'] = '<input type="text" name="extended_warranty" value="'.$row->extended_warranty.'">&nbsp;'.($row->extended_warranty?date("d/m/Y",strtotime($row->extended_expired_date)):'');
				
			} else { // else, cannot edit certain field.
			
				$lists['customer_id'] = $row->customer_id?$row->customer_id:'N/A';
				$lists['so_no'] = $row->so_no?$row->so_no:'N/A';
				$lists['po_no'] = $row->po_no?$row->po_no:'N/A';
				$lists['invoice_no'] = ($row->invoice_no)?$row->invoice_no:'N/A';
				$lists['serial_no'] = ($row->serial_no)?$row->serial_no:'N/A';
				$lists['serial_no_2'] = ($row->serial_no_2)?$row->serial_no_2:'N/A';
				$lists['replacement_pn'] = ($row->replacement_pn)?$row->replacement_pn:'N/A';
				$lists['product_no'] = ($row->product_no)?$row->product_no:'N/A';
				$lists['model_no'] = ($row->model_no)?$row->model_no:'N/A';
				
				// expired_date
				$lists['purchase_date'] = ($row->purchase_date != '0000-00-00')?date("d/m/Y",strtotime($row->purchase_date)):'N/A';
				
				// expired_date
				$lists['expired_date'] = ($row->expired_date_manual != '0000-00-00')?date("d/m/Y",strtotime($row->expired_date_manual)):'N/A';
				
				// extended_warranty
				$lists['extended_warranty'] = $row->extended_warranty;
				$lists['extended_warranty_date'] = ($row->extended_expired_date != '0000-00-00'?date("d/m/Y",strtotime($row->extended_expired_date)):'N/A');
			}

			
			$this->assignRef('item',		$row);
			$this->assignRef('lists',		$lists);
			$this->assignRef('user', 		$currentUser);
			
		} else { // listing
			
			$filter_order		= $mainframe->getUserStateFromRequest( "$option.warrantyreg.filter_order",		'filter_order',	'a.name','cmd' );
			$filter_order_Dir	= $mainframe->getUserStateFromRequest( "$option.warrantyreg.filter_order_Dir",	'filter_order_Dir',	'',	'word' );
			
			$filter_distributor		= $mainframe->getUserStateFromRequest( "$option.warrantyreg.filter_distributor",	'filter_distributor',	0,'int' );
			$filter_country		= $mainframe->getUserStateFromRequest( "$option.warrantyreg.filter_country",	'filter_country',	0,	'int' );
			$filter_expiry_month	= $mainframe->getUserStateFromRequest( "$option.warrantyreg.filter_expiry_month",'filter_expiry_month',0,	'int' );
			$search				= $mainframe->getUserStateFromRequest( "$option.warrantyreg.search",			'search', 	'',		'string' );
			$search2				= $mainframe->getUserStateFromRequest( "$option.warrantyreg.search2",			'search2', 	'',		'string' );
			
			//$purchase_year = $mainframe->getUserStateFromRequest( "$option.warrantyreg.filter_purchase_year",'filter_purchase_year',	date("Y"),	'int' );
			
			$where = array();
			
			if (strpos($search, '"') !== false) {
				$search = str_replace(array('=', '<'), '', $search);
			}

			$limit		= $mainframe->getUserStateFromRequest( 'global.list.limit', 'limit', $mainframe->getCfg('list_limit'), 'int' );
			$limitstart = $mainframe->getUserStateFromRequest( $option.'.warrantyreg.limitstart', 'limitstart', 0, 'int' );
	
			
			if (isset( $search ) && $search != '')
			{
				$searchquery 		=	array();
				$searchEscaped 	= $db->Quote( '%'.$db->getEscaped( $search, true ).'%', false );
				$searchquery[] 	= ' w.so_no LIKE '.$searchEscaped;
				$searchquery[] 	= ' w.po_no LIKE '.$searchEscaped;
				
				$where[] = ( count( $searchquery ) ?  ' ( ' . implode( ' OR ', $searchquery ) . ' ) ' : '' );
			}

			if (isset( $search2 ) && $search2 != '')
			{
				$searchquery 		=	array();
				$searchEscaped 	= $db->Quote( '%'.$db->getEscaped( $search2, true ).'%', false );
				$searchquery[] 	= ' p.product_no LIKE '.$searchEscaped;
				$searchquery[] 	= ' p.model_no LIKE '.$searchEscaped;
				$searchquery[] 	= ' w.serial_no LIKE '.$searchEscaped. ' OR w.serial_no_2 LIKE '.$searchEscaped;
				
				$where[] = ( count( $searchquery ) ?  ' ( ' . implode( ' OR ', $searchquery ) . ' ) ' : '' );
			}
			
			
			if($currentUser->gid == 24) { // distributor, see his own data
				
				/*$query = " SELECT gx.group_id, GROUP_CONCAT( gcx.country_id SEPARATOR ',') AS countries, gcox.user_id FROM #__at_group_xref AS gx "
						.	" LEFT JOIN #__at_group_country_xref AS gcx ON gcx.group_id = gx.group_id "
						.	" LEFT JOIN #__at_group_distributor_xref AS gcox ON gcox.group_id = gx.group_id "
						.	" WHERE gx.user_id = ".$currentUser->id
						.	" GROUP BY gx.group_id ";

					$db->setQuery( $query );
					$group = $db->loadObject();
				*/
				
				$where[] = ' w.customer_id = '.$currentUser->customer_id;
				$where[] = ' u.country_id = '.$currentUser->country_id;
				
			} 
			
			if($currentUser->gid == 23) { // Manager, can his own country, and can see other data within country but diff user
			
				$where[] = ' u.country_id = '.$currentUser->country_id;
				
			}
		
		
			// ensure filter_order has a valid value.
			if (!in_array($filter_order, array('w.id','p.product_no','p.model_no','w.serial_no','u.username','real_expiry_date'))) {
				$filter_order = 'w.id';
			}
	
			if (!in_array(strtoupper($filter_order_Dir), array('ASC', 'DESC'))) {
				$filter_order_Dir = '';
			}
			
			if($filter_distributor) {
				$where[] = ' w.customer_id = '. $filter_distributor;
			}
			
			if($filter_country) {
				$where[] = ' u.country_id = '. $filter_country;
			}
	
			if($filter_expiry_month) {
				$where[] = ' 	( ( w.expired_date <= DATE_ADD(CURDATE(), INTERVAL '.$filter_expiry_month.' MONTH) AND w.expired_date >= CURDATE() ) OR '
									.'		( w.expired_date_manual <= DATE_ADD(CURDATE(), INTERVAL '.$filter_expiry_month.' MONTH) AND w.expired_date_manual >= CURDATE() ) OR '
									.'		( w.extended_expired_date <= DATE_ADD(CURDATE(), INTERVAL '.$filter_expiry_month.' MONTH) AND w.extended_expired_date >= CURDATE() )  '
									.'	)';
			}
			
			$orderby = ' ORDER BY '. $filter_order .' '. $filter_order_Dir;
			
			$where = ( count( $where ) ? ' WHERE (' . implode( ') AND (', $where ) . ')' : '' );

			$query = ' SELECT COUNT(w.id) '
				. ' FROM #__at_warranty_items AS w '
				. ' LEFT JOIN #__at_products AS p ON p.id = w.product_id '
				. ' LEFT JOIN #__users AS u ON u.customer_id = w.customer_id '
				. ' LEFT JOIN #__at_countries AS c ON c.id = u.country_id '
				. $where
				;

				$db->setQuery( $query );
				$total = $db->loadResult();
		
			jimport('joomla.html.pagination');
			$pagination = new JPagination( $total, $limitstart, $limit );
		
			$query = ' SELECT w.id,w.serial_no,w.serial_no_2,w.extended_warranty,w.expired_date,w.extended_expired_date, w.customer_id, w.replacement_pn, p2.model_no AS model_no2, '
						.	'		(IF (w.expired_date_manual != "0000-00-00", w.expired_date_manual, '
						.	' 		IF (w.extended_expired_date != "0000-00-00",w.extended_expired_date, '
						.	'				IF (w.expired_date != "0000-00-00",w.expired_date,"0000-00-00") ) )) as real_expiry_date, '
						.	' p.product_no , p.model_no, c.country, u.name AS company_name,u.address AS company_address, u.username '
						. ' FROM #__at_warranty_items AS w '
						. ' LEFT JOIN #__at_products AS p ON p.id = w.product_id '
						. ' LEFT JOIN #__at_products AS p2 ON p2.product_no = w.replacement_pn '
						. ' LEFT JOIN #__users AS u ON u.customer_id = w.customer_id '
						. ' LEFT JOIN #__at_countries AS c ON c.id = u.country_id '
						. $where
						. $orderby
						;		
			
				$db->setQuery( $query, $pagination->limitstart, $pagination->limit );
				$rows = $db->loadObjectList();
			
			// table ordering
			$lists['order_Dir']	= $filter_order_Dir;
			$lists['order']		= $filter_order;
		
			// search filter
			$lists['search']	= $search;
			$lists['search2'] = $search2;
			
			$helper = new ATelmanHelper();
			
			// company filter
			$lists['companies'] = $helper->getDistributorFilter($filter_distributor, $filter_country);
			
			// country filter
			$lists['countries'] = $helper->getCountryFilter($filter_country);

			// expiry date 
			$lists['expiry_month'] =  $helper->getExpiryMonthFilter($filter_expiry_month);
			
			
			$this->assignRef('user',		JFactory::getUser());
			$this->assignRef('lists',		$lists);
			$this->assignRef('items',		$rows);
			$this->assignRef('pagination',	$pagination);
			
			$this->assignRef('purchase_year', $purchase_year);
		}
		
		parent::display($tpl);
	}
	
	function getCustomer($customer_id) {
		$db = JFactory::getDBO(); 
		
		$arry = array(); 
		
		$arry[] = JHTML::_('select.option',  0,  '-- Select Customer / Distributor --' );
		
		$query = " SELECT u.customer_id, u.name AS name "
						.	" FROM #__users AS u "
						//.	" RIGHT JOIN #__at_companies AS c ON c.customer_id = u.customer_id "
						.	" WHERE u.gid = 24 OR u.gid = 23 "
						.	" GROUP BY u.customer_id ORDER BY u.name, u.customer_id ASC ";
						
		$db->setQuery( $query );
		$rows = $db->loadObjectList();
		
		if(!empty($rows)) :
		foreach($rows as $r):
			$arry[] = JHTML::_('select.option',  $r->customer_id,  JText::_( $r->name . ' ['.$r->customer_id .']') );
		endforeach;
		endif;
		
		return JHTML::_('select.genericlist',   $arry, 'customer_id', 'class="inputbox" size="1" ', 'value', 'text', $customer_id );
		return '';
	}
}