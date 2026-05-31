<?php

require_once 'app/Helpers/database.php';

class BookingRepository
{
    private $pdo;

    public function __construct()
    {
        global $pdo;

        $this->pdo = $pdo;
    }

    public function createBooking($data)
    {
        $query = $this->pdo->prepare(

            "INSERT INTO bookings
            (
                name,
                email,
                bike_name,
                rental_date,
                rental_duration,
                notes
            )

            VALUES
            (
                :name,
                :email,
                :bike_name,
                :rental_date,
                :rental_duration,
                :notes
            )"
        );

        return $query->execute([

            'name' => $data['name'],
            'email' => $data['email'],
            'bike_name' => $data['bike_name'],
            'rental_date' => $data['rental_date'],
            'rental_duration' => $data['rental_duration'],
            'notes' => $data['notes']
        ]);
    }

    public function getAllBookings()
    {
        $query = $this->pdo->query(

            "SELECT * FROM bookings
             ORDER BY id DESC"
        );

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteBooking($id)
    {
        $query = $this->pdo->prepare(

            "DELETE FROM bookings
            WHERE id = :id"
        );

        return $query->execute([

            'id' => $id
        ]);
    }
}