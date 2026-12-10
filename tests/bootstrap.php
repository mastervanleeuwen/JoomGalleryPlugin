<?php

require_once dirname(__DIR__) . '/vendor/autoload.php';
require_once __DIR__ . '/Stubs/joomla.php';

define('_JEXEC', 1);
define('JPATH_ADMINISTRATOR', sys_get_temp_dir() . '/jgp-test-site/administrator');
define('JPATH_BASE', sys_get_temp_dir() . '/jgp-test-site');
