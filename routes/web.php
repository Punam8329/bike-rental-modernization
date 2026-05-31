<?php

require_once 'app/Controllers/HomeController.php';
require_once 'app/Controllers/BikeController.php';
require_once 'app/Controllers/DashboardController.php';
require_once 'app/Controllers/AuthController.php';

$page = $_GET['page'] ?? 'home';

switch ($page) {

    case 'home':
        $controller = new HomeController();     
        $controller->index();
        break;

    case 'bikes':
        $controller = new BikeController()   ;    
        $controller->index();
        break;

    case 'book':
        require 'resources/views/bikes/book.php';
        break;

    case 'dashboard':
        $controller = new DashboardController();
        $controller->index();
        break;

    case 'save-booking': 
        $controller = new BookingController(); 
        $controller->store(); 
        break; 
        
    case 'bookings': 
        $controller = new BookingController(); 
        $controller->index(); 
        break;
        
    case 'delete-booking':
        $controller = new BookingController()   ;     
        $controller->delete();
        break;

    case 'create-bike':
        $controller = new BikeController();
        $controller->create();
        break;

    case 'save-bike':
        $controller = new BikeController();
        $controller->store();
        break;

    case 'edit-bike':
        $controller = new BikeController();
        $controller->edit();
        break;

    case 'update-bike':
        $controller = new BikeController();
        $controller->update();
        break;

    case 'delete-bike':
        $controller = new BikeController();
        $controller->delete();
        break;

    case 'login':
        $controller = new AuthController();
        $controller->loginPage();
        break;

    case 'authenticate':
        $controller = new AuthController();
        $controller->login();
        break;

    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;

    default:
        echo "404 Page Not Found";

        // if($page == 'home' && isset($_SESSION['user']))
        // {
        //     header("Location: ?page=dashboard");

        //     exit;
        // }
        break;
        
}