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

	function getProductsByKeyword($keyword = '')
	{
		
		if(empty($keyword)) 
			return false;
			
		$db =& JFactory::getDBO();
		
		$where = array();
		
		$keyword = strtolower($keyword);
		$keywordEscaped = $db->Quote( $db->getEscaped( $keyword, true ).'%', false );
		$where[] = ' LOWER(product_no) LIKE '.$keywordEscaped.' OR LOWER(model_no) LIKE '.$keywordEscaped.' OR LOWER(product_name) LIKE '.$keywordEscaped;
		
		$where = ( count( $where ) ? ' WHERE (' . implode( ') AND (', $where ) . ')' : '' );
		
		$query = " SELECT * FROM #__at_products ". $where. ' LIMIT 30 ';
			$db->setQuery( $query );
			$rows = $db->loadObjectList();	
			
		return $rows;
	}
	function getSerialNoByKeyword($keyword = '') {
		
		if(empty($keyword)) return false;
		
		$db =& JFactory::getDBO();
		
		$where = array();
		
		$keyword = strtolower($keyword);
		$keywordEscaped = $db->Quote( $db->getEscaped( $keyword, true ).'%', false );
		
		$where[] = ' LOWER(w.serial_no) LIKE '.$keywordEscaped;
		
		$where = ( count( $where ) ? ' WHERE (' . implode( ') AND (', $where ) . ')' : '' );
		
		$query = " SELECT w.*, p.product_no, p.model_no FROM #__at_warranty_items AS w "
						.	" LEFT JOIN #__at_products AS p ON p.id = w.product_id "
						. $where
						. ' LIMIT 30 ';
			$db->setQuery( $query );
			$rows = $db->loadObjectList();	
			
		return $rows;
	}
	
}
