<?php 

if( !session_id() )
{
    session_start();
}

// Muat Composer Autoloader
require_once __DIR__ . '/../vendor/autoload.php';

// Muat konfigurasi
require_once 'config/config.php';
require_once 'config/flasher.php';


// Muat Core
require_once 'core/App.php';
require_once 'core/controller.php';
require_once 'core/Database.php';

?>