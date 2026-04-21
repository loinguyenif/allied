<?php
/**
 * @version Ê 1.5.3 July 9, 2011
 * @author Ê ÊRocketTheme http://www.rockettheme.com
 * @copyright Copyright (C) 2007 - 2011 RocketTheme, LLC
 * @license Ê http://www.gnu.org/licenses/gpl-2.0.html GNU/GPLv2 only
 */
// no direct access
defined('_JEXEC') or die('Restricted index access');

class RTCacheClean {
	
	function clean($ids = array())
	{
		$conf = JFactory::getConfig();
		$site_path = JPATH_SITE.DS.'cache';
		$admin_path = JPATH_ADMINISTRATOR.DS.'cache';

		// setup options with site cachebase
		$options = array(
			'defaultgroup'	=> '',
			'storage' 		=> $conf->get('cache_handler', 'file'),
			'caching'		=> true,
			'cachebase'		=> $conf->get('cache_path', $site_path)
		);

		jimport('joomla.filesystem.folder');
		jimport('joomla.filesystem.file');
		jimport('joomla.cache.cache');


		// clear out site caches
		$cache = JCache::getInstance('', $options);
		$site_caches = JFolder::folders($site_path);
		foreach ($site_caches as $key=>$group) {
			$cache->clean($group);
		}

		// clear out admin caches
		$options['cachebase'] = $admin_path;
		$cache = JCache::getInstance('', $options);
		$admin_caches = JFolder::folders($admin_path);
		foreach ($admin_caches as $key=>$group) {
			$cache->clean($group);
		}

	}

	function getCount() {
		
		$conf = JFactory::getConfig();
		$count = 0;
		
		$site_path = JPATH_SITE.DS.'cache';
		$admin_path = JPATH_ADMINISTRATOR.DS.'cache';

		// setup options with site cachebase
		$options = array(
			'defaultgroup'	=> '',
			'storage' 		=> $conf->get('cache_handler', 'file'),
			'caching'		=> true,
			'cachebase'		=> $conf->get('cache_path', $site_path)
		);

		jimport('joomla.filesystem.folder');
		jimport('joomla.filesystem.file');
		jimport('joomla.cache.cache');


		// clear out site caches
		$cache = JCache::getInstance('', $options);
		$site_caches = JFolder::folders($site_path);
		
		$count = sizeof($site_caches);

		// clear out admin caches
		$options['cachebase'] = $admin_path;
		$cache = JCache::getInstance('', $options);
		$admin_caches = JFolder::folders($admin_path);
		
		$count += sizeof($admin_caches);

		return($count);
	}
	
}