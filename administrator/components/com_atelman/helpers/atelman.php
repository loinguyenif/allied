<?php
/**
 * @package		Joomla.Site
 * @subpackage	com_mailto
 * @copyright	Copyright (C) 2005 - 2012 Open Source Matters, Inc. All rights reserved.
 * @license		GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

/**
 * @package		Joomla.Site
 * @subpackage	com_atelman
 */
 
class ATelmanHelper
{
	/**
	 *	Set Status Select HTML for Filter Purposes only
	 *
	 * @param string url 
	 * @return URL hash
	 */
	 
	public function statusType($status) {
		
		$db = JFactory::getDBO(); 
		
		$query = " SELECT * FROM #__at_rma_status ORDER BY ordering ASC ";
			$db->setQuery( $query );
			$rows = $db->loadObjectList();
			
		$options = array();
		$options[] 	= 	JHTML::_('select.option','', '-- Select RMA Status --');
		foreach($rows as $r) :
			$options[] 	= 	JHTML::_('select.option',$r->status_code, $r->status_name);
		endforeach;	
		
		return JHTML::_('select.genericlist', $options,'filter_status' , ' onchange="document.adminForm.submit();"' ,'value','text', $status);
	}
	/**
	 *	Set Status Select HTML for Updating 
	 *
	 * @param string url 
	 * @return URL hash
	 */
	 
	public function statusTypeUpdate($status = '') {
		
		$user = JFactory::getUser();
		$db = JFactory::getDBO(); 
		
		$query = " SELECT * FROM #__at_rma_status ORDER BY ordering ASC ";
			$db->setQuery( $query );
			$rows = $db->loadObjectList();
			
		$options = array();
		
		$options[] 	= 	JHTML::_('select.option','', '','value','text');
		
		/**
		* 25 = Super Administrator
		* 32 = Logistics
		* 31 = Store
		* 34 = Supervisor
		**/
		
		foreach($rows as $r) :
		
			$disabled = false;
			
			// Store
			if($user->gid == 31 && $status == 'open') {
				continue;
			}
			
			if($user->gid == 31 && $status == 'await') {
				if($r->status_code != 'await' && $r->status_code != 'ship' && $r->status_code != 'receive' ) { continue; }
			}
			
			if($user->gid == 31 && ($status == 'receive' || $status == 'ship')) {
				if($r->status_code != 'ship' && $r->status_code != 'receive' ) { continue; }
			}
			
			if($user->gid == 31 && ($status == 'receive_close')) {
				if($r->status_code != 'ship') { continue; }
			}
			
			if($user->gid == 31 && ($status == 'ship_close')) {
				if($r->status_code != 'receive') { continue; }
			}
			
			
			if($user->gid == 31 && ($status == 'close')) {
				continue;
			}
			
			// Logistics
			if($user->gid == 32 && $status == 'open') {
				if($r->status_code != 'await') continue;
			}
			
			if($user->gid == 32 && ($status == 'receive' || $status == 'ship' || $status == 'receive_close' || $status == 'ship_close' )) {
				if($r->status_code != 'receive_close' && $r->status_code != 'ship_close') continue;
			}
			
			if($user->gid == 32 && $status == 'await') {
				if($r->status_code != 'await') continue;
			}
			
			if($user->gid == 32 && $status == 'close') {
				if($r->status_code != 'close') continue;
			}
			
			$options[] 	= 	JHTML::_('select.option',$r->status_code, $r->status_name,'value','text',$disabled);
			
		endforeach;	
		
		if(!empty($options)) {
			return JHTML::_('select.genericlist', $options,'status' , '' ,'value','text', '');
		} else {
			return '-';
		}
		
	}
	
	/**
	 *	Set Product ID on Product Table
	 *
	 * @param string url 
	 * @return URL hash
	 */
	public function productUpdate($product_id) {
		
		$atelproduct =& JTable::getInstance('AtelProduct','Table');
		
		$rows = $atelproduct->getItems();
		
		foreach($rows as $r) :
			$options[] 	= 	JHTML::_('select.option',$r->id, $r->product_no.' :: '.(($r->model_no)?$r->model_no:'-').' :: '.(($r->product_name)?$r->product_name:'-'));
		endforeach;
		
		return JHTML::_('select.genericlist', $options,'product_id' , ' ' ,'value','text', $product_id);
	}
	
	/**
	 *	Set Country Manager on Groups
	 *
	 * @param string url 
	 * @return URL hash
	 */
	 
	public function countryManager($countryArr = array(), $type = 'checkbox') {
		
		$atelcountry =& JTable::getInstance('AtelCountry','Table');
		
		$rows = $atelcountry->getItems();
		
		if($type == 'checkbox') {
			$html = '';
			
			if(!empty($rows)) : 
			foreach($rows as $r) :
				$checked = '';
				if(!empty($countryArr)) {
					if(in_array($r->id, $countryArr))
						$checked = ' checked="checked" ';
				}
				
				$html .= '<input type="checkbox" name="country_id[]" '.$checked.' value="'.$r->id.'">'. $r->country;
			endforeach;
			else :
				$html .= 'No Country Manager';
			endif;
			
			return $html;
			
		} else {
			// not finish and if needed
			$options[] = JHTML::_('select.option','', '--- Select Country ---');
			foreach($rows as $r) :
				$options[] 	= 	JHTML::_('select.option',$r->id, $r->name);
			endforeach;
		
			return JHTML::_('select.genericlist', $options, 'country_id[]' , ' ' ,'value','text', $country_id);
		}
	}
	/*
	*
	*
	*
	*/
	function getDistributorFilter($filter_distributor = 0, $country_id = 0, $user_ids = array() ) { // plus Manager now
		
		$db = JFactory::getDBO();
		$user = JFactory::getUser();
		
		$plus_sql = '';
		
		if(!empty($user_ids)) {
			$plus_sql .= " AND id IN (".implode(',',$user_ids).")";
		}
		
		if($user->gid == 23 && !empty($user->country_id)) {
			$plus_sql .= " AND country_id = ". $user->country_id;
		}
		
		if($country_id) {
			$plus_sql .= " AND country_id = ". $country_id;
		}
		
		$query = " SELECT DISTINCT(customer_id), name FROM atel_users WHERE (gid = 24 OR gid = 23) ".$plus_sql." GROUP BY customer_id ORDER BY name ASC ";
		$db->setQuery( $query );
			$rows = $db->loadObjectList();
		
		$company = array();
		
		$company[] = JHTML::_('select.option',  0,  '-- Select Customer / Distributor --' );
		
		foreach($rows as $r):
			$company[] = JHTML::_('select.option',  $r->customer_id,  JText::_( $r->name . ' ['.$r->customer_id .']') );
		endforeach;
		
		return JHTML::_('select.genericlist',   $company, 'filter_distributor', 'class="inputbox" size="1" onchange="document.adminForm.submit( );"', 'value', 'text', "$filter_distributor" );
		
	}
	/*
	*
	*
	*
	*/
	function getCountryFilter($filter_country = 0) {
		$db = JFactory::getDBO(); 
		
		$query = " SELECT * FROM #__at_countries ORDER BY country ASC ";
			$db->setQuery( $query );
			$rows = $db->loadObjectList();
		
		$country = array();
		
		$country[] = JHTML::_('select.option',  0,  '-- Select Country --' );
		foreach($rows as $r):
			$country[] = JHTML::_('select.option',  $r->id,  JText::_( $r->country ) );
		endforeach;
		
		return JHTML::_('select.genericlist',   $country, 'filter_country', 'class="inputbox" size="1" onchange="document.adminForm.submit( );"', 'value', 'text', "$filter_country" );
	}
	
	/**
	*
	*
	*
	*
	*/
	
	function getExpiryMonthFilter($filter_expiry_month) {
		
		$expirymonth = array();
		
		$expirymonth[] = JHTML::_('select.option',  0,  '-- Select Remaining Expiry Month --' ); // cheat to 3 year expiry date
		
		$expirymonth[] = JHTML::_('select.option',  3,  '3 Month(s) before expiry' );
		$expirymonth[] = JHTML::_('select.option',  6,  '6 Month(s) before expiry' );
		$expirymonth[] = JHTML::_('select.option',  9,  '9 Month(s) before expiry' );
		$expirymonth[] = JHTML::_('select.option',  12,  '1 Year(s) before expiry' );
		
		return JHTML::_('select.genericlist',   $expirymonth, 'filter_expiry_month', 'class="inputbox" size="1" onchange="document.adminForm.submit( );"', 'value', 'text', "$filter_expiry_month" );
		
	}
	
	
	/*
	*
	*
	*
	*/
	function getSelectHTML($section = '' , $name= '', $selected = '') {
		$db = JFactory::getDBO(); 
		
		$arry = array();
		
		switch($section) {
			case 'distributors':
				$query = " SELECT id, CONCAT(name, IF(address, CONCAT(' - ' ,address), '')) AS value FROM #__users WHERE gid = 24 AND block = 0 ORDER BY name ASC ";
				$arry[] = JHTML::_('select.option',  0,  '-- Select Distributor --' );
				
				$db->setQuery( $query );
				$rows = $db->loadObjectList();
				
				if(!empty($rows)) :
					foreach($rows as $r):
						$arry[] = JHTML::_('select.option',  $r->id,  JText::_( $r->value ) );
					endforeach;
				endif;
				
			break;
			case 'countries':
				$query = " SELECT id, country AS value FROM #__at_countries ORDER BY country ASC ";
				$arry[] = JHTML::_('select.option',  0,  '-- Select Countries --' );
				
				$db->setQuery( $query );
				$rows = $db->loadObjectList();
				
				if(!empty($rows)) :
					foreach($rows as $r):
						$arry[] = JHTML::_('select.option',  $r->id,  JText::_( $r->value ) );
					endforeach;
				endif;
			break;
			case 'rma_report_type':
				$arry[] = JHTML::_('select.option','','-- Select RMA Report Type --');
				$arry[] = JHTML::_('select.option','respond','Respond Time --> RMA Request Date - Assigned RMA Number');
				$arry[] = JHTML::_('select.option','receive','Receive Time --> Assigned RMA Number - Faulty Unit(s) Received');
				$arry[] = JHTML::_('select.option','ship','Ship Time --> Receipt Date - Ship Date');
				$arry[] = JHTML::_('select.option','total','Total Time --> RMA Request Date - Ship / Receipt Date');
				$arry[] = JHTML::_('select.option','most-rma-country','Most RMA Items --> Country');
				$arry[] = JHTML::_('select.option','most-rma-model','Most RMA Items --> Model');
			break;
		}

		return JHTML::_('select.genericlist',   $arry, $name, 'class="inputbox" size="1" ', 'value', 'text', $selected );
		
	}
	
	
	/*
	*
	*
	*
	*/
	function getCheckboxHTML($section = '' , $name= '', $selected = '') {
		$db = JFactory::getDBO(); 
		
		$arry = array();
		
		switch($section) {
			
			case 'countries':
				$query = " SELECT id, country AS value FROM #__at_countries ORDER BY country ASC ";
				
				$db->setQuery( $query );
				$rows = $db->loadObjectList();
				
				if(!empty($rows)) :
					foreach($rows as $r):
						$arry[] = '<input type="checkbox" id="chxbox-'.$name.$r->id.'" name="'.$name.'[]" value="'.$r->id.'" /> <label for="chxbox-'.$name.$r->id.'">'.$r->value.'</label>';
					endforeach;
				endif;
			break;
		}
		return implode('<br />', $arry);
		
	}
	
	
	
	function getRMAStatusTextArray() {
		$db = JFactory::getDBO(); 
		
		$query = " SELECT * FROM #__at_rma_status ORDER BY ordering ASC ";
			$db->setQuery( $query );
			$rows = $db->loadObjectList();
			
		$tmp = array();	
		foreach($rows as $r) :
			$tmp[$r->status_code] = $r->status_name;
		endforeach;
		
		return $tmp;
	}
	function getItemById($section, $id = 0) {
		
		if(!$id)
			return false;
			
		$db = JFactory::getDBO(); 
		
		switch($section) {
			case 'products':
				$query = " SELECT * FROM #__at_products WHERE id = '$id'  ";
			break;	
			case 'countries' :
				$query = " SELECT * FROM #__at_countries WHERE id = '$id'  ";
			break;
			case 'companies' :
				$query = " SELECT * FROM #__at_companies WHERE id = '$id'  ";
			break;
		}
			
		$db->setQuery( $query );
		$row = $db->loadObject();
		
		return $row;
	}
	
	function getProductByPartNumber($part_no) {
		
		if(!$part_no)
			return false;
			
		$db = JFactory::getDBO(); 
		
		$query = " SELECT * FROM #__at_products WHERE product_no = '$part_no'  ";
	
		$db->setQuery( $query );
		$row = $db->loadObject();
		
		return $row;
	}
}
