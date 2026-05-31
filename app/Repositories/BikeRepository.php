<?php

require_once 'app/Helpers/database.php';

class BikeRepository
{
    private $pdo;

    public function __construct()
    {
        global $pdo;

        $this->pdo = $pdo;
    }

    public function getAllBikes()
    {
        $query = $this->pdo->query(

            "SELECT * FROM bikes
             ORDER BY id DESC"
        );

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createBike($data)
    {
        $query = $this->pdo->prepare(

            "INSERT INTO bikes
            (
                name,
                price,
                image,
                description
            )

            VALUES
            (
                :name,
                :price,
                :image,
                :description
            )"
        );

        return $query->execute([

            'name' => $data['name'],
            'price' => $data['price'],
            'image' => $data['image'],
            'description' => $data['description']
        ]);
    }

    public function getBikeById($id)
    {
        $query = $this->pdo->prepare(

            "SELECT * FROM bikes
             WHERE id = :id"
        );

        $query->execute([

            'id' => $id
        ]);

        return $query->fetch(PDO::FETCH_ASSOC);
    }

    public function updateBike($data, $id)
    {
        $query = $this->pdo->prepare(

            "UPDATE bikes

             SET

             name = :name,
             price = :price,
             image = :image,
             description = :description

             WHERE id = :id"
        );

        return $query->execute([

            'name' => $data['name'],
            'price' => $data['price'],
            'image' => $data['image'],
            'description' => $data['description'],
            'id' => $id
        ]);
    }

    public function deleteBike($id)
    {
        $query = $this->pdo->prepare(

            "DELETE FROM bikes
             WHERE id = :id"
        );

        return $query->execute([

            'id' => $id
        ]);
    }
}