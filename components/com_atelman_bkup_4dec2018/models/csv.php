<?php
/**
* @version		$Id: poll.php 10752 2008-08-23 01:53:31Z eddieajau $
* @package		Joomla
* @subpackage	Polls
* @copyright	Copyright (C) 2005 - 2008 Open Source Matters. All rights reserved.
* @license		GNU/GPL, see LICENSE.php
* Joomla! is free software. This version may have been modified pursuant
* to the GNU General Public License, and as distributed it includes or
* is derivative of works licensed under the GNU General Public License or
* other free or open source software licenses.
* See COPYRIGHT.php for copyright notices and details.
*/

// Check to ensure this file is included in Joomla!
defined('_JEXEC') or die( 'Restricted access' );

jimport( 'joomla.application.component.model' );


class ATelmanModelCSV extends JModel
{
	function __construct()
	{
		global $mainframe;

		parent::__construct();

		
	}
	
	function CSVFileInsert() {
		$db = $this->getDBO();
		
		setlocale(LC_ALL, 'en_US.UTF-8');
		
		set_time_limit(0);
		
		jimport('joomla.filesystem.file');
		
		$file	=	JRequest::getVar('csvfile', NULL, 'files');
		
		if(!$file)
			return false;
			
		$filename = JFile::makeSafe($file['name']);
        
		if(!$filename)
			return false;
			
		//Set up the source and destination of the file
		$src = $file['tmp_name'];

		$header = array();
		
		$fp = fopen($src, 'r');
		
		$line = fgetcsv($fp, 4096); // database header;
		
		foreach($line as $t) :
			$header[] = $t;
		endforeach;
		
		$text = '';
		
		$atelproduct =& JTable::getInstance('AtelProduct','Table');

		while (($line = fgetcsv($fp, 5000, ',' ) ) !== FALSE) {
			if($line) { 
				$empty	=	false;
				
				foreach($line as $t) :
					if(!empty($t)) {
						$notempty = true;
						break;
					}
				endforeach;
				
				if($notempty) {
					$data = array();
					for($i = 0 ; $i < count($header); $i++) {
						$dt		=	str_replace("'","\'",$line[$i]);
						$dt		=	str_replace('"','\"',$dt);
						
						$data[] = "'".$dt."'";
						
					}
					
					jimport('joomla.user.helper');
					
					$fieldcount			= count($data);

					if($fieldcount != 4)
						return false;

					$atelproduct->id			= '';
					$atelproduct->product_no 	= $db->getEscaped( $line[0], true );
					$atelproduct->model_no 		= $db->getEscaped( $line[1], true );
					$atelproduct->product_name 	= $db->getEscaped( $line[2], true );
					$atelproduct->warranty 		= $db->getEscaped( $line[3], true );
					
					if($uniqueid = $atelproduct->checkProductNo(trim($atelproduct->product_no))) { // if exist, update it
						$atelproduct->id = $uniqueid;
					} 
										
					$tmp = $atelproduct->store();
				}
			}
		}
		fclose($fp);
		
		return true;
	}
}