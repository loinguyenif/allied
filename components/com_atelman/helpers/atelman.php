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
	// singapore
	
	/**
	 *	Set Status Select HTML for Filter Purposes only
	 *
	 * @param string url 
	 * @return URL hash
	 */
	 
	public function getWorldCountryHTML() {
		
		$db =& JFactory::getDBO();
		
		$query = " SELECT * FROM #__at_world_countries ";
			$db->setQuery( $query );
			$rows = $db->loadObjectList();
			
		$options = array();
		$options[]	= JHTML::_('select.option','','-- Select Country --');
		foreach($rows as $r) :
			$options[] 	= 	JHTML::_('select.option',$r->country_code, $r->country_name);
		endforeach;	
		
		return JHTML::_('select.genericlist', $options, 'country' , ' ' ,'value','text');
	}
	
	public function getCountryHTML($row_id) {
		
		$db =& JFactory::getDBO();
		
		$query = " SELECT * FROM #__at_countries ORDER by country ASC ";
			$db->setQuery( $query );
			$rows = $db->loadObjectList();
			
		$options = array();
		$options[]	= JHTML::_('select.option','','-- Select Country --');
		foreach($rows as $r) :
			$options[] 	= 	JHTML::_('select.option',$r->id, $r->country);
		endforeach;	
		
		return JHTML::_('select.genericlist', $options,'purchase_country[]' , ' class="required" onchange="javascript:searchCompanyBasedOnCountry(this.value, '.$row_id.')" ' ,'value','text','');
	}
	
	public function getCompanyHTML($row_id) {
		
		$db =& JFactory::getDBO();
		
		$query = " SELECT * FROM #__users WHERE gid = 24 ORDER BY name ASC ;";
			$db->setQuery( $query );
			$rows = $db->loadObjectList();
			
		$options = array();
		$options[]	= JHTML::_('select.option','','-- Select Company --');
		
		foreach($rows as $r) :
			$options[] 	= 	JHTML::_('select.option',$r->id, $r->name);
		endforeach;	
		
		return JHTML::_('select.genericlist', $options,'purchase_from[]' , ' class="required" ' ,'value','text');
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
	
	function validateEMAIL($email) {
		$result = preg_match("/[a-zA-Z0-9_-.+]+@[a-zA-Z0-9-]+.[a-zA-Z]+/i", $email);
		return $result;
	}
	
}
