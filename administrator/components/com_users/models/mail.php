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


class UsersModelMail extends JModel
{
	function __construct()
	{
		global $mainframe;

		parent::__construct();

		
	}
	
	function sendMail() {
		
		global $mainframe;

		$mail 			=&	JFactory::getMailer();
		$db 			= 	JFactory::getDBO();	
		$user			=		JFactory::getUser();
		
		$post			=		JRequest::get('post');
		
		//get all super administrator
		$query = 'SELECT name, email, sendEmail' .
				' FROM #__users' .
				' WHERE LOWER( usertype ) = "super administrator"';
			$db->setQuery( $query );
			$super_administrator = $db->loadObjectList();
		
		// get superadministrators id
		$recipients = array();
		$bcc_recipients = array();
		
		foreach ( $super_administrator as $r )
		{
			if ($r->sendEmail)
			{
				array_push($bcc_recipients, $r->email);
			}
		}
		
		$body			=	'<img src="cid:logo_id" alt="logo" /><br />';
				
		// email to submitted user
		array_push($recipients,$row->email);
				
		$subject 		=	$mainframe->getCfg('sitename').' - User Account Request';
				
		$body	.= '<div style="margin:10px 0;">Account Request by '.$user->name.' ( '.$user->username.' ) :</div>';
		$body	.= '<table cellpadding=1 cellspacing=1 border=1 style="padding:10px 0;">';
		$body	.= '<tr><td>First Name</td><td>'.$post['first_name'].'</td></tr>';
		$body	.= '<tr><td>Last Name</td><td>'.$post['last_name'].'</td></tr>';
		$body	.= '<tr><td>Email Address</td><td>'.$post['email'].'</td></tr>';
		$body	.= '<tr><td>Job Title</td><td>'.$post['job_title'].'</td></tr>';
		$body	.= '<tr><td>Company Name</td><td>'.$post['company_name'].'</td></tr>';
		$body	.= '<tr><td>Website URL</td><td>'.$post['website'].'</td></tr>';
		$body	.= '<tr><td>Address</td><td>'.nl2br($post['address']).'</td></tr>';
		$body	.= '<tr><td>City</td><td>'.$post['city'].'</td></tr>';
		$body	.= '<tr><td>State</td><td>'.$post['state'].'</td></tr>';
		$body	.= '<tr><td>Postal Code</td><td>'.$post['postalcode'].'</td></tr>';
		$body	.= '<tr><td>Country</td><td>'.$post['country'].'</td></tr>';
		$body	.= '<tr><td>Phone</td><td>'.$post['phone'].'</td></tr>';
		$body	.= '</table>';
		
		$body	.= '<div style="margin:10px 0;">Regards,</div>';
		$body	.= '<div style="margin:10px 0;">Allied Telesis Asia Pacific</div>';
		
		$mail->IsHTML(true);
		$mail->setSender( array( 'RMA-AsiaPacific@alliedtelesis.com.sg', 'RMA Admin') );
		$mail->setSubject($subject);
	  $mail->setBody($body);
		$mail->AddEmbeddedImage( JPATH_SITE.DS.'templates'.DS.'rhuk_milkyway'.DS.'images'.DS.'ATelesis_2color_web.png', 'logo_id', 'ATelesis_2color_web.png', 'base64', 'image/png' );
		//$mail->addCC($cc);
    $mail->addRecipient($recipients);
		//$mail->addRecipient(array('ajs6683@yahoo.com'));
		/*if(!empty($bcc_recipients)) {
			$mail->addBCC($bcc_recipients);
		}
		*/
    return $mail->Send();
	
	}
}