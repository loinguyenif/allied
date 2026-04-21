<?php
	
	define( '_JEXEC', 1 );
	define('JPATH_BASE', dirname(__FILE__));
	define( 'DS', DIRECTORY_SEPARATOR );
	//setlocale(LC_ALL, 'en_US.UTF-8');	
	set_time_limit(0);
	
	/*$pass = $_GET['pass'];
		$username = $_GET['user'];
		
		$username 	= 	'admin';
		$pass		= 	'12345';
		
		// Credentials
		if($username != 'admin') return;
		if($pass != '12345') return;
	*/
	
	require_once ( JPATH_BASE .DS.'includes'.DS.'defines.php' );
	require_once ( JPATH_BASE .DS.'includes'.DS.'framework.php' );
	require_once ( JPATH_BASE .DS.'libraries'.DS.'joomla'.DS.'user'.DS.'helper.php' );
	
	$mainframe =& JFactory::getApplication('site');
	
	$db = JFactory::getDBO();

	$image_file_path = JPATH_SITE.'/atelftp';
	
	$d = dir($image_file_path) or die("Wrong path: $image_file_path");
	
	while (false !== ($entry = $d->read())) {
		
		if($entry != '.' && $entry != '..' && !is_dir($dir.$entry)) {
			
			
			/* check the CSV extensions */
			if(!preg_match('/^customer\.csv$/i', $entry))
			continue;
			
			/* if have same file name, use that id */
			
			
			if (($handle = fopen($image_file_path.'/'.$entry, "r")) !== FALSE) {
				
				$line = fgetcsv($handle, 4096, ","); // database header;
				
				$header = array();
				
				foreach($line as $t) :
				$header[] = $t;
				endforeach;
				
				$cnt = count($header);
				
				if($cnt != 2) {
					continue;
				}
				$text ='';	
    		while (($data = fgetcsv($handle, 4096, ",")) !== FALSE) {
					
					/* 	Data Field */
					
					$customer_id 	= 	trim($data[0]);
					$name 			= 	trim($data[1]);
					
					// check whether Customer ID alreadyd exist, if exist, do not insert data into user db
					$query = " SELECT id FROM #__users WHERE customer_id = ".$db->Quote(trim($customer_id), false);
						$db->setQuery($query);
						$cust_id_exist = $db->loadResult();
					
					if($cust_id_exist)
						continue;
					
					$salt = JUserHelper::genRandomPassword(32);
					$crypt = JUserHelper::getCryptedPassword($customer_id, $salt);
					$password = $crypt . ':' . $salt;
					
					$query = " INSERT INTO #__users(name,username,password,usertype,block, sendEmail,gid,customer_id) "
					.	" VALUES(". $db->Quote($db->getEscaped($name), false)
					.	", ". $db->Quote($customer_id,false)
					. ", ". $db->Quote($password, false)
					.	", ". $db->Quote('Administrator',false)
					.	", 0 "
					.	", 0 "
					.	", 24 " // distributor
					.	", ". $db->Quote($customer_id,false)
					.	" ) ";
					
					$db->setQuery( $query );
					$db->query();
					
					$user_id = $db->insertid();
				
				
					/* acl_aro */
					$query = " INSERT INTO #__core_acl_aro(section_value,`value`, order_value, name, `hidden`) "
					.	" VALUES(". $db->Quote('users', false)
					.	", ". $db->Quote($user_id,false)
					.	", 0 "
					.	", ". $db->Quote($db->getEscaped($name),false)
					.	", 0 "
					.	" ) ";
					
					$db->setQuery( $query );
					$db->query();
					
					$aro_id = $db->insertid();
					
					/* acl_aro */
					$query = " INSERT INTO #__core_acl_groups_aro_map(group_id, aro_id) "
					.	" VALUES( 24 " // distributor group
					.	", ".$db->Quote($aro_id,false)
					.	" ) ";
					
					$db->setQuery( $query );
					$db->query();
					

				}
				
    		fclose($handle);
				//unlink($image_file_path.'/'.$entry);
				
			}
			
		}
	}
	
	$d->close();
	
?>