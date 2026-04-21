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
class AtelmanModelAtelWarrantyReg extends JModel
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

	function save($post)
	{
		
		$db =& JFactory::getDBO();
		
		$atelwarrantyreg =& JTable::getInstance('AtelWarrantyReg','Table');
		$atelwarrantyitem =& JTable::getInstance('AtelWarrantyItem','Table');
		
		if( !$atelwarrantyreg->bind( $post ) ){
        	return false;
    	} 
		
		$tmp = $atelwarrantyreg->store();
		
		$warrantor_id 				= 	$atelwarrantyreg->id; // new id for warranty registration
		
		$arr_product 					= 	$post['product_id'];
		$arr_serial_no 				= 	$post['serial_no'];
		$arr_purchase_date 		= 	$post['purchase_date'];
		$arr_customer_id			= 	$post['customer_id'];
		$arr_comments 				= 	$post['comments'];
		
		$total = count($arr_product);
		
		for($i = 0; $i < $total;$i++) :
		
			$query = " SELECT warranty FROM #__at_products WHERE id = ". $db->Quote($arr_product[$i],false);
				$db->setQuery( $query );
				$warranty_month = $db->loadResult();
			
			$purchase_date = date("d-m-Y",strtotime($arr_purchase_date[$i]));
			
			$tmp = split('-',$purchase_date); // d - m - Y
			
			$day 		= 	$tmp[0]-1;
			$month 	= 	$tmp[1]+intval($warranty_month)+3; // add another 3 months warranty in addition of warranty_month for END USER
			$year		=		$tmp[2];
			
			$purchase_date = date("Y-m-d", mktime(0, 0, 0, $tmp[1], $tmp[0], $tmp[2]));
			$expired_date = date("Y-m-d", mktime(0, 0, 0, $month, $day, $year));
			
			// get serial no , with specific id, to make sure exist in db
			$query = " SELECT id FROM #__at_warranty_items WHERE serial_no = ". $db->Quote($arr_serial_no[$i], false);
				$db->setQuery( $query );
			
			if($warranty_item_id = $db->loadResult()) {
				
				$atelwarrantyitem->id								=		$warranty_item_id;
				$atelwarrantyitem->warranty_id 			= 	$warrantor_id;
				$atelwarrantyitem->product_id 			= 	$arr_product[$i];
				$atelwarrantyitem->serial_no 				=	 	$arr_serial_no[$i];
				$atelwarrantyitem->purchase_date 		= 	$purchase_date;
				$atelwarrantyitem->customer_id			=		$arr_customer_id[$i];
				$atelwarrantyitem->comments 				= 	$arr_comments[$i];
				$atelwarrantyitem->expired_date 		= 	$expired_date;	// must add the data from date of purchase one here
			
				$atelwarrantyitem->store();
			}
		endfor;
		
		return $warrantor_id;
	}
	
}
