<?php
	
	// Check to ensure this file is included in Joomla!
	defined('_JEXEC') or die( 'Restricted access' );
	
	jimport( 'joomla.application.component.model' );
	
	class AtelmanModelAtelDownload extends JModel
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
		
		function delete($id)
		{
			if(empty($id)) return false;
			
			$db = JFactory::getDBO();
			
			$query = " SELECT d.filename, d.rma_item_id, i.rmacode, w.serial_no FROM #__at_rma_downloads AS d "
			.	" LEFT JOIN #__at_rma_items AS i ON i.id = d.rma_item_id "
			. " LEFT JOIN #__at_warranty_items AS w ON w.id = i.warranty_item_id "
			.	" WHERE d.id = '$id' LIMIT 1 ";
			
			$db->setQuery( $query );
			$data = $db->loadObject();
			
			$filename = $data->filename;
			$rma_item_id = $data->rma_item_id;
			$rmacode = $data->rmacode;
			$serial_no = $data->serial_no;

			/* check whether this file is the only one in #__rma_downloads, if so, delete the file */
			if($this->checkFilename($filename)) {
				
				$path = JPATH_ADMINISTRATOR.'/atelesis_docs';
				$direct_to_file = $path.'/'.$filename;
				
				unlink($direct_to_file);
			}
			
			$query = " DELETE FROM #__at_rma_downloads WHERE id = '$id' ";
			$db->setQuery( $query );
			$result = $db->query();
			
			return $result;
		}
		
		function download($id) 
		{
			$db = JFactory::getDBO();
			
			$row = $this->getItem($id);
			
			$filename = $row->filename;
			
			$path = JPATH_ADMINISTRATOR.'/atelesis_docs';
			$direct_to_file = $path.'/'.$filename;
			
			$ch = curl_init();
			$headers = array("Host: svr-ata-portal.atg.lc");
			$fp = fopen($direct_to_file, 'w+');
			curl_setopt($ch, CURLOPT_FILE, $fp);
			curl_setopt($ch, CURLOPT_URL, "http://svr-ata-rma.atg.lc/administrator/atelesis_docs/".$filename);
      curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); 
			curl_exec($ch);
			curl_close($ch);
			fclose($fp);
			
			if(!file_exists($direct_to_file)) return false;

			$now = gmdate("D, d M Y H:i:s");
			
			header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
			header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
			header("Last-Modified: {$now} GMT");
			
			// force download
			header("Content-Type: application/force-download");
			header("Content-Type: application/octet-stream");
			header("Content-Type: application/download");
			
			// disposition / encoding on response body
			header("Content-Disposition: attachment;filename={$filename}");
			header("Content-Transfer-Encoding: binary");
			
			// Send the file contents.
			readfile($direct_to_file);
			exit;
		}
		
		function getItem($id) {
			
			$db = JFactory::getDBO();
			
			$query = " SELECT * FROM #__at_rma_downloads WHERE id = '$id' LIMIT 1 ";
			$db->setQuery( $query );
			$row = $db->loadObject();
			
			return $row;
			
		}
		
		/*
		*
		* If Filename Result > 1, return false ( do not delete file )
		*
		*/
		function checkFilename($filename) {
			
			$db = JFactory::getDBO();
			
			$query = " SELECT COUNT(id) FROM #__at_rma_downloads WHERE filename = '$filename' ";
			$db->setQuery( $query );
			$result = $db->loadResult();

			if($result > 1) {
				return false;
			} else {
				return true;
			}
			
		}
	}
