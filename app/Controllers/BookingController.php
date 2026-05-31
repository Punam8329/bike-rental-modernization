<?php

require_once 'app/Repositories/BookingRepository.php';

class BookingController
{
    public function create()
    {
        require 'resources/views/bikes/book.php';
    }

    public function store() { 
        $repository = new BookingRepository(); 
        $repository->createBooking([ 
            'name' => $_POST['name'], 
            'email' => $_POST['email'], 
            'bike_name' => $_POST['bike_name'], 
            'rental_date' => $_POST['rental_date'], 
            'rental_duration' => $_POST['rental_duration'], 
            'notes' => $_POST['notes'] 
        ]); 

        $_SESSION['success'] = "Booking Saved Successfully"; 
        header("Location: ?page=bookings"); 
        
        exit; 
    }

    public function index()
    {
        $repository = new BookingRepository();

        $bookings =
            $repository->getAllBookings();

        require 'resources/views/bookings/index.php';
    }

    public function delete()
    {
        $repository = new BookingRepository();

        $repository->deleteBooking($_GET['id']);

        header("Location: ?page=bookings");

        exit;
    }
}