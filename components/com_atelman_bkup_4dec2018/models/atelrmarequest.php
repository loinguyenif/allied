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
class AtelmanModelAtelRMARequest extends JModel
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
		
		$atelrmarequest=& JTable::getInstance('AtelRMARequest','Table');
		$atelrmaitem =& JTable::getInstance('AtelRMAItem','Table');
		
		$user = JFactory::getUser();
		
		if(!$user->guest) {
			$post['user_id'] = $user->id;
		}
		
		if( !$atelrmarequest->bind( $post ) )
        	return false;
		
		$tmp = $atelrmarequest->store();
		
		$row_id = $atelrmarequest->id; // new id for rma request id
		
		$arr_product 			= 	$post['product_id'];
		$arr_serial_no			= 	$post['serial_no'];
		$arr_description		= 	$post['description'];
		$arr_invoice_no			= 	$post['invoice_no'];
		$arr_remarks			= 	$post['remarks'];
		
		$total = count($arr_product);
		
		for($i = 0; $i < $total;$i++) :
			
			$product_id = $arr_product[$i];
			$serial_no	= $arr_serial_no[$i];
			
			$where = array();
			
			$where[]	=	" product_id = ".$db->Quote($product_id,false);
			$where[]	=	" serial_no = ".$db->Quote($serial_no,false);
			
			$where 		= ( count( $where ) ? ' WHERE ' . implode( ' AND ', $where ) : '' );
			
			$query = " SELECT id,expired_date FROM #__at_warranty_items ". $where;
				$db->setQuery( $query );
				$witem = $db->loadObject();
			
			// warranty is still in-valid or out-valid
			$wstatus = '';
			$rmacode = '';
			
			/*$timing = time(); 
			if(strtotime($witem->expired_date) > $timing) {
				$rmacode = 'T50-'.$timing.'-'.$i;
				$wstatus = 'in';
			} else {
				$rmacode = 'T58-'.$timing.'-'.$i;
				$wstatus = 'out';
			}
			*/
			
			$atelrmaitem->id					=	'';
			$atelrmaitem->rma_request_id 		= 	$row_id;
			$atelrmaitem->rmacode				=	$rmacode;
			$atelrmaitem->warranty_item_id		= 	$witem->id;
			$atelrmaitem->warranty_status		=	$wstatus;
			$atelrmaitem->description			=	$arr_description[$i];
			$atelrmaitem->invoice_no			=	$arr_invoice_no[$i];
			$atelrmaitem->remarks				=	$arr_remarks[$i];
			
			$atelrmaitem->store();
			
		endfor;
		
		return $row_id;
	}
	
	/*function getRMAStatus($rmacode = '') {
		
		if(!$rmacode)
			return false;
		
		$db =& JFactory::getDBO();
		
		$query = " SELECT * FROM #__at_rma_status ";
			$db->setQuery( $query );
			$rows = $db->loadObjectList();
		
		$statuses = array();
		foreach($rows as $r) :
			$statuses[$r->status_code] = $r->status_name;
		endforeach;
		
		$query = " SELECT `status` FROM #__at_rma_items WHERE rmacode = ". $db->Quote($rmacode,false);
			$db->setQuery( $query );
			$status = $db->loadResult();
		
		return $statuses[$status];
	}*/
}
