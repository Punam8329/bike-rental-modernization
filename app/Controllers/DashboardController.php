<?php

require_once 'app/Helpers/database.php';

class DashboardController
{
    public function index()
    {
        global $pdo;

        // if(!isset($_SESSION['user']))
        // {
        //     header("Location: ?page=login");

        //     exit;
        // }

        $bikeCount = $pdo
            ->query("SELECT COUNT(*) FROM bikes")
            ->fetchColumn();

        $bookingCount = $pdo
            ->query("SELECT COUNT(*) FROM bookings")
            ->fetchColumn();

        require 'resources/views/dashboard/index.php';
    }
}