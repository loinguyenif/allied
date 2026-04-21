<?php
	/**
		* @version		$Id: controller.php 15176 2010-03-04 21:49:55Z ian $
		* @package		Joomla
		* @subpackage	Users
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
	
	jimport('joomla.application.component.controller');
	
	/**
		* Users Component Controller
		*
		* @package		Joomla
		* @subpackage	Users
		* @since 1.5
	*/
	class UsersController extends JController
	{
		/**
			* Constructor
			*
			* @params	array	Controller configuration array
		*/
		function __construct($config = array())
		{
			parent::__construct($config);
			
			// Register Extra tasks
			$this->registerTask( 'add'  , 	'display'  );
			$this->registerTask( 'edit'  , 	'display'  );
			$this->registerTask( 'apply', 	'save'  );
			$this->registerTask( 'flogout', 'logout');
			$this->registerTask( 'unblock', 'block' );
		}
		
		/**
			* Displays a view
		*/
		function display( )
		{
			switch($this->getTask())
			{
				case 'add'     :
				{	JRequest::setVar( 'hidemainmenu', 1 );
					JRequest::setVar( 'layout', 'form'  );
					JRequest::setVar( 'view', 'user' );
					JRequest::setVar( 'edit', false );
				} break;
				
				case 'edit'    :
				{
					JRequest::setVar( 'hidemainmenu', 1 );
					JRequest::setVar( 'layout', 'form'  );
					JRequest::setVar( 'view', 'user' );
					JRequest::setVar( 'edit', true );
					
					$cid = JRequest::getVar('cid'); // array

					if(is_array($cid)) {
						$cid = $cid[0];
					}
					
					$user =& JFactory::getUser();
					
					if($user->gid < 25) {
					if($user->id != $cid) {
						$this->setRedirect( 'index.php',JText::_('ALERTNOTAUTH'));
						return;
					}
					}
					
				} break;
				default:
				{
					
					$layout = JRequest::getVar('layout', 'default');
					$user =& JFactory::getUser();
					
					JRequest::setVar('layout', $layout);
					
					if($layout == 'form_acct_request') {
					
					} else {
					
						if($user->gid == 24 || $user->gid == 23) { // distributor or Manager cannot see Users List
							$this->setRedirect( 'index.php',JText::_('ALERTNOTAUTH'));
						}
						
					}
				}
				break;
			}
			
			parent::display();
		}
		
		/**
			* Saves the record
		*/
		function save()
		{
			global $mainframe;
			
			// Check for request forgeries
			JRequest::checkToken() or jexit( 'Invalid Token' );
			
			$option = JRequest::getCmd( 'option');
			
			// Initialize some variables
			$db			= & JFactory::getDBO();
			$me			= & JFactory::getUser();
			$acl			=& JFactory::getACL();
			$MailFrom	= $mainframe->getCfg('mailfrom');
			$FromName	= $mainframe->getCfg('fromname');
			$SiteName	= $mainframe->getCfg('sitename');
			
			// Create a new JUser object
			$user = new JUser(JRequest::getVar( 'id', 0, 'post', 'int'));
			$original_gid = $user->get('gid');
			
			$post = JRequest::get('post');
			$post['username']	= JRequest::getVar('username', '', 'post', 'username');
			$post['password']	= JRequest::getVar('password', '', 'post', 'string', JREQUEST_ALLOWRAW);
			$post['password2']	= JRequest::getVar('password2', '', 'post', 'string', JREQUEST_ALLOWRAW);
			
			if (!$user->bind($post))
			{
				$mainframe->enqueueMessage(JText::_('CANNOT SAVE THE USER INFORMATION'), 'message');
				$mainframe->enqueueMessage($user->getError(), 'error');
				//$mainframe->redirect( 'index.php?option=com_users', $user->getError() );
				//return false;
				return $this->execute('edit');
			}
			
			$objectID 	= $acl->get_object_id( 'users', $user->get('id'), 'ARO' );
			$groups 	= $acl->get_object_groups( $objectID, 'ARO' );
			$this_group = strtolower( $acl->get_group_name( $groups[0], 'ARO' ) );
			
			
			if ( $user->get('id') == $me->get( 'id' ) && $user->get('block') == 1 )
			{
				$msg = JText::_( 'You cannot block Yourself!' );
				$mainframe->enqueueMessage($msg, 'message');
				return $this->execute('edit');
			}
			else if ( ( $this_group == 'super administrator' ) && $user->get('block') == 1 ) {
				$msg = JText::_( 'You cannot block a Super Administrator' );
				$mainframe->enqueueMessage($msg, 'message');
				return $this->execute('edit');
			}
			else if ( ( $this_group == 'administrator' ) && ( $me->get( 'gid' ) == 24 ) && $user->get('block') == 1 )
			{
				$msg = JText::_( 'WARNBLOCK' );
				$mainframe->enqueueMessage($msg, 'message');
				return $this->execute('edit');
			}
			else if ( ( $this_group == 'super administrator' ) && ( $me->get( 'gid' ) != 25 ) )
			{
				$msg = JText::_( 'You cannot edit a super administrator account' );
				$mainframe->enqueueMessage($msg, 'message');
				return $this->execute('edit');
			}
			// Are we dealing with a new user which we need to create?
			$isNew 	= ($user->get('id') < 1);
			if (!$isNew)
			{
				// if group has been changed and where original group was a Super Admin
				if ( $user->get('gid') != $original_gid && $original_gid == 25 )
				{
					// count number of active super admins
					$query = 'SELECT COUNT( id )'
					. ' FROM #__users'
					. ' WHERE gid = 25'
					. ' AND block = 0'
					;
					$db->setQuery( $query );
					$count = $db->loadResult();
					
					if ( $count <= 1 )
					{
						// disallow change if only one Super Admin exists
						$this->setRedirect( 'index.php?option=com_users', JText::_('WARN_ONLY_SUPER') );
						return false;
					}
				}
			}
			
			/*
				* Lets save the JUser object
			*/
			if (!$user->save())
			{
				
				$mainframe->enqueueMessage(JText::_('CANNOT SAVE THE USER INFORMATION'), 'message');
				$mainframe->enqueueMessage($user->getError(), 'error');
				return $this->execute('edit');
			}
			
			JPluginHelper::importPlugin('atelesis','logs');
			$dispatcher 					=& JDispatcher::getInstance();
			$log->section 				= 'CUSTOMER';
			
			$before_update 				= json_encode(array());
			$after_update 				= json_encode(array());
			
			if($isNew) { 
				$log->action_type 		= 'ADD'; 
				$log->action_remarks 	= 'Add Customer : ' . $user->username;
				$after_update 				= json_encode($user);
			} else { 
				$log->action_type 		= 'EDIT';
				$log->action_remarks 	= 'Edit Customer : '. $user->username;  
				$before_update				=	json_encode($post);
				$after_update 				= json_encode($user);
			}
			
			$log->action_by 			= $me->id;  
			$log->id							=	$user->id;
			
			// Fire the onAfterStoreUser trigger
			$dispatcher->trigger('onAfterAction',  array($log, $before_update, $after_update) );
			
			// for external and internal only part based on customer_id
			/*if($post['customer_id']) {
				if($post['is_internal'] == 1) { // internal
					
				} else {
				
				}
			}
			*/
			
			/*
				* Time for the email magic so get ready to sprinkle the magic dust...
			*/
			/*if ($isNew)
			{
				$adminEmail = $me->get('email');
				$adminName	= $me->get('name');
				
				$subject = JText::_('NEW_USER_MESSAGE_SUBJECT');
				$message = sprintf ( JText::_('NEW_USER_MESSAGE'), $user->get('name'), $SiteName, JURI::root(), $user->get('username'), $user->password_clear );
				
				if ($MailFrom != '' && $FromName != '')
				{
					$adminName 	= $FromName;
					$adminEmail = $MailFrom;
				}
				JUtility::sendMail( $adminEmail, $adminName, $user->get('email'), $subject, $message );
			}*/
			
			// If updating self, load the new user object into the session
			if ($user->get('id') == $me->get('id'))
			{
				// Get an ACL object
				$acl = &JFactory::getACL();
				
				// Get the user group from the ACL
				$grp = $acl->getAroGroup($user->get('id'));
				
				// Mark the user as logged in
				$user->set('guest', 0);
				$user->set('aid', 1);
				
				// Fudge Authors, Editors, Publishers and Super Administrators into the special access group
				if ($acl->is_group_child_of($grp->name, 'Registered')      ||
				$acl->is_group_child_of($grp->name, 'Public Backend'))    {
					$user->set('aid', 2);
				}
				
				// Set the usertype based on the ACL group name
				$user->set('usertype', $grp->name);
				
				$session = &JFactory::getSession();
				$session->set('user', $user);
			}
			
			switch ( $this->getTask() )
			{
				case 'apply':
				$msg = JText::sprintf( 'Successfully Saved changes to User', $user->get('name') );
				$this->setRedirect( 'index.php?option=com_users&view=user&task=edit&cid[]='. $user->get('id'), $msg );
				break;
				
				case 'save':
				default:
				$msg = JText::sprintf( 'Successfully Saved User', $user->get('name') );
				
				// ifoundries modified
				if($user->get('gid') == 24) {
					$this->setRedirect( 'index.php?option=com_users', $msg );
					} else {
					$this->setRedirect( 'index.php', $msg );
				}
				break;
			}
		}
		
		/**
			* Removes the record(s) from the database
		*/
		function remove()
		{
			// Check for request forgeries
			JRequest::checkToken() or jexit( 'Invalid Token' );
			
			$db 			=& JFactory::getDBO();
			$currentUser 	=& JFactory::getUser();
			$acl			=& JFactory::getACL();
			$cid 			= JRequest::getVar( 'cid', array(), '', 'array' );
			
			JArrayHelper::toInteger( $cid );
			
			if (count( $cid ) < 1) {
				JError::raiseError(500, JText::_( 'Select a User to delete', true ) );
			}
			
			foreach ($cid as $id)
			{
				// check for a super admin ... can't delete them
				$objectID 	= $acl->get_object_id( 'users', $id, 'ARO' );
				$groups 	= $acl->get_object_groups( $objectID, 'ARO' );
				$this_group = strtolower( $acl->get_group_name( $groups[0], 'ARO' ) );
				
				$success = false;
				if ( $this_group == 'super administrator' )
				{
					$msg = JText::_( 'You cannot delete a Super Administrator' );
				}
				else if ( $id == $currentUser->get( 'id' ) )
				{
					$msg = JText::_( 'You cannot delete Yourself!' );
				}
				else if ( ( $this_group == 'administrator' ) && ( $currentUser->get( 'gid' ) == 24 ) )
				{
					$msg = JText::_( 'WARNDELETE' );
				}
				else
				{
					$user =& JUser::getInstance((int)$id);
					$count = 2;
					
					if ( $user->get( 'gid' ) == 25 )
					{
						// count number of active super admins
						$query = 'SELECT COUNT( id )'
						. ' FROM #__users'
						. ' WHERE gid = 25'
						. ' AND block = 0'
						;
						$db->setQuery( $query );
						$count = $db->loadResult();
					}
					
					if ( $count <= 1 && $user->get( 'gid' ) == 25 )
					{
						// cannot delete Super Admin where it is the only one that exists
						$msg = "You cannot delete this Super Administrator as it is the only active Super Administrator for your site";
					}
					else
					{
						JPluginHelper::importPlugin('atelesis','logs');
						$dispatcher 					=& JDispatcher::getInstance();
						$log->section 				= 'CUSTOMER';
			
						$before_update 				= json_encode($user);
						$after_update 				= json_encode(array());
			
						$log->action_type 		= 'DELETE'; 
						$log->action_remarks 	= 'Delete Customer : ' . $user->username;
			
						$log->action_by 			= $currentUser->id;  
						$log->id							=	''; // dont put id since it is alreadyd gone
			
						// Fire the onAfterStoreUser trigger
						$dispatcher->trigger('onAfterAction',  array($log, $before_update, $after_update) );
						
						// delete user
						$user->delete();
						$msg = '';
						
						JRequest::setVar( 'task', 'remove' );
						JRequest::setVar( 'cid', $id );

						// delete user acounts active sessions
						$this->logout();
					}
				}
			}
			
			$this->setRedirect( 'index.php?option=com_users', $msg);
		}
		
		/**
			* Cancels an edit operation
		*/
		function cancel( )
		{
			$user 	=& JFactory::getUser();
			// ifoundries modified
			if($user->get('gid') == 25) {
				$this->setRedirect( 'index.php?option=com_users');
				} else {
				$this->setRedirect( 'index.php'); // go to dashboard
			}
			
		}
		
		/**
			* Disables the user account
		*/
		function block( )
		{
			// Check for request forgeries
			JRequest::checkToken() or jexit( 'Invalid Token' );
			
			$db 			=& JFactory::getDBO();
			$acl			=& JFactory::getACL();
			$currentUser 	=& JFactory::getUser();
			
			$cid 	= JRequest::getVar( 'cid', array(), '', 'array' );
			$block  = $this->getTask() == 'block' ? 1 : 0;
			
			JArrayHelper::toInteger( $cid );
			
			if (count( $cid ) < 1) {
				JError::raiseError(500, JText::_( 'Select a User to '.$this->getTask(), true ) );
			}
			foreach ($cid as $id)
			{
				// check for a super admin ... can't delete them
				$objectID 	= $acl->get_object_id( 'users', $id, 'ARO' );
				$groups 	= $acl->get_object_groups( $objectID, 'ARO' );
				$this_group = strtolower( $acl->get_group_name( $groups[0], 'ARO' ) );
				
				
				$msg = '';
				$success = false;
				if ( $this_group == 'super administrator' )
				{
					$msg = JText::_( 'You cannot block a Super Administrator' );
				}
				else if ( $id == $currentUser->get( 'id' ) )
				{
					$msg = JText::_( 'You cannot block Yourself!' );
				}
				else if ( ( $this_group == 'administrator' ) && ( $currentUser->get( 'gid' ) == 24 ) )
				{
					$msg = JText::_( 'WARNBLOCK' );
					
				}
				else
				{
					$user =& JUser::getInstance((int)$id);
					$count = 2;
					
					if ( $user->get( 'gid' ) == 25 )
					{
						// count number of active super admins
						$query = 'SELECT COUNT( id )'
						. ' FROM #__users'
						. ' WHERE gid = 25'
						. ' AND block = 0'
						;
						$db->setQuery( $query );
						$count = $db->loadResult();
					}
					
					if ( $count <= 1 && $user->get( 'gid' ) == 25 )
					{
						// cannot delete Super Admin where it is the only one that exists
						$msg = "You cannot block this Super Administrator as it is the only active Super Administrator for your site";
					}
					else
					{
						
						$user =& JUser::getInstance((int)$id);
						$user->block = $block;
						$user->save();
						
						if($block)
						{
							
							JRequest::setVar( 'task', 'block' );
							JRequest::setVar( 'cid', array($id) );
							
							// delete user acounts active sessions
							$this->logout();
						}
					}
				}
			}
			
			$this->setRedirect( 'index.php?option=com_users', $msg);
		}
		
		/**
			* Force log out a user
		*/
		function logout( )
		{
			// Check for request forgeries
			JRequest::checkToken() or jexit( 'Invalid Token' );
			
			global $mainframe;
			
			$db		=& JFactory::getDBO();
			$task 	= $this->getTask();
			$cids 	= JRequest::getVar( 'cid', array(), '', 'array' );
			$client = JRequest::getVar( 'client', 0, '', 'int' );
			$id 	= JRequest::getVar( 'id', 0, '', 'int' );
			
			JArrayHelper::toInteger($cids);
			
			if ( count( $cids ) < 1 ) {
				$this->setRedirect( 'index.php?option=com_users', JText::_( 'User Deleted' ) );
				return false;
			}

			foreach($cids as $cid)
			{
				$options = array();
				
				if ($task == 'logout' || $task == 'block') {
					$options['clientid'][] = 0; //site
					$options['clientid'][] = 1; //administrator
					} else if ($task == 'flogout') {
					$options['clientid'][] = $client;
				}
				
				$mainframe->logout((int)$cid, $options);
			}
			
			
			$msg = JText::_( 'User Session Ended' );
			switch ( $task )
			{
				case 'flogout':
				$this->setRedirect( 'index.php', $msg );
				break;
				
				case 'remove':
				case 'block':
				return;
				break;
				
				default:
				$this->setRedirect( 'index.php?option=com_users', $msg );
				break;
			}
		}
		
		function contact()
		{
			$contact_id = JRequest::getVar( 'contact_id', '', 'post', 'int' );
			$this->setRedirect( 'index.php?option=com_contact&task=edit&cid[]='. $contact_id );
		}
		
		function import_customer() {
			
			JRequest::checkToken() or die( 'Invalid Token' );
			
			jimport('joomla.filesystem.file');
			
			$filepathfromroot = 'atelftp/customer.csv';
			$urltorun = JURI::root().'customerupload.php';
			
			if(file_exists(JPATH_SITE.'/'.$filepathfromroot)) {
				
				$ch = curl_init();
				curl_setopt( $ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows; U; Windows NT 5.1; rv:1.7.3) Gecko/20041001 Firefox/0.10.1" );
				curl_setopt( $ch, CURLOPT_URL, $urltorun );
				curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true); 
				curl_setopt( $ch, CURLOPT_POST, 1);
				curl_setopt( $ch, CURLOPT_POSTFIELDS, $post); 	
				//curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, true);
				curl_setopt( $ch, CURLOPT_CONNECTTIMEOUT, 5);
				
				$content = curl_exec( $ch );

				$msg = JText::_( 'Import customer.csv has been successfull ! ' );
				} else {
				$msg = JText::_( 'Error : Import customer.csv has been failed !' );
			}
			
			$link = 'index.php?option=com_users&task=view';
			
			$this->setRedirect($link, $msg);
			
		}
		
		function sendAcctRequest() {
			
			// Check for request forgeries
			JRequest::checkToken() or jexit( 'Invalid Token' );
			
			$db 					=& JFactory::getDBO();
			$currentUser 	=& JFactory::getUser();
			//$acl					=& JFactory::getACL();
			
			$model 				=& $this->getModel('Mail');
			
			if($model->sendMail()) {
				$msg = 'SUCCESS : Your Request has been sent to Admin';
			} else {
				$msg = 'ERROR : Your Request has not been sent to Admin';
			}
			
			$this->setRedirect( 'index.php?option=com_users&view=user&layout=form_acct_request', $msg);
		}
		
	}
