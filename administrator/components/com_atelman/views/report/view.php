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
	class AtelmanViewReport extends JView
	{
		function display($tpl=null)
		{
			global $mainframe, $option;
			
			$db				=& JFactory::getDBO();
			$currentUser	=& JFactory::getUser();
			$acl			=& JFactory::getACL();
			$helper = new ATelmanHelper();
			
			$layout			=	JRequest::getVar('layout');
			// report rma
			
			// report type
			$lists['rma_report_type'] = $helper->getSelectHTML('rma_report_type','rma_report_type');
			$lists['from_date'] =  JHTML::calendar($from_date, 'from_date', 'from_date', '%d/%m/%Y', ' class="validate-dates" onblur="javascript:void(0)" ');
			$lists['to_date'] =  JHTML::calendar($to_date, 'to_date', 'to_date', '%d/%m/%Y', ' class="validate-dates" onblur="javascript:void(0)" ');
			$lists['country'] = $this->countryCheckbox('country_id',5);
			
			$this->assignRef('lists',		$lists);
			
			parent::display($tpl);
		}
		function countryCheckbox($id, $column) {
		
			$db = JFactory::getDBO(); 
			
			$arry = array();
			
			$query = " SELECT id, country AS value FROM #__at_countries ORDER BY country ASC ";
			
			$db->setQuery( $query );
			$rows = $db->loadObjectList();
			
			
			$count_total = count($rows)+1;
			$count_tmp = ceil($count_total / $column);
			
			$width = (100/$column).'%';
			
			$arry_tmp = array();
				
			if(!empty($rows)) {
			
				$arry[] = '<div class="column" style="width:'.$width.'">';
				$arry[] = '<input type="checkbox" id="rma-all-countries" class="all-country-chxbox" name="" value="" /><label for="rma-all-countries">All Countries</label><br />';
				
				$key = 2;
				$i = 0;
			
				foreach($rows as $r) {
					
					$arry_tmp[] = '<input type="checkbox" class="country-chxbox" id="chxbox-'.$id.$r->id.'" name="'.$id.'[]" value="'.$r->id.'" /> <label for="chxbox-'.$id.$r->id.'">'.$r->value.'</label>';
					
					$key++;
					$i++;
					
					if($key == $count_tmp+1) { // place it to a new column for next item;
					
						$arry[] = implode('<br />', $arry_tmp);
						$arry_tmp = array();
						$key = 1;
						
						$arry[] = '</div>';
						
						if($i < $count_total) {
							$arry[] = '<div class="column" style="width:'.$width.'">';
						}
					}
					
					
					
				}

				if($i < $count_total) {
					$arry[] = implode('<br />', $arry_tmp);
					$arry[] = '</div>';
				}
			}
			
			return implode('', $arry);
		}
	}				