<?php

require_once 'app/Repositories/BikeRepository.php';

class BikeController
{
    public function index()
    {
        if(!isset($_SESSION['user']))
        {
            header("Location: ?page=login");

            exit;
        }
        $repository = new BikeRepository();

        $bikes = $repository->getAllBikes();

        require 'resources/views/bikes/index.php';
    }

    public function create()
    {
        
        if(!isset($_SESSION['user']))
        {
            header("Location: ?page=login");

            exit;
        }
        require 'resources/views/bikes/create.php';
    }

    public function store()
    {
        if(!isset($_SESSION['user']))
        {
            header("Location: ?page=login");

            exit;
        }

        $repository = new BikeRepository();

        $imageName =
        time() . '_' . $_FILES['image']['name'];

        $tmpName =
            $_FILES['image']['tmp_name'];

        move_uploaded_file(

            $tmpName,

            'public/uploads/' . $imageName
        );

        
        $repository->createBike([
            'name' => $_POST['name'],
            'price' => $_POST['price'],
            'image' => $imageName,
            'description' => $_POST['description']
        ]);

        $_SESSION['success'] =
            "Bike Added Successfully";

        header("Location: ?page=bikes");

        exit;
    }

    public function edit()
    {
        
        if(!isset($_SESSION['user']))
        {
            header("Location: ?page=login");

            exit;
        }
        $repository = new BikeRepository();

        $bike =
            $repository->getBikeById($_GET['id']);

        require 'resources/views/bikes/edit.php';
    }

    public function update()
    {
        if(!isset($_SESSION['user']))
        {
            header("Location: ?page=login");

            exit;
        }

        $repository = new BikeRepository();

        $bike =
            $repository->getBikeById($_GET['id']);

        // Default old image

        $imageName = $bike['image'];

        // Check if new image uploaded

        if(
            isset($_FILES['image']) &&
            $_FILES['image']['name'] != ''
        )
        {
            // Generate new image name

            $imageName =
                time() . '_' .
                $_FILES['image']['name'];

            $tmpName =
                $_FILES['image']['tmp_name'];

            // Upload new image

            move_uploaded_file(

                $tmpName,

                'public/uploads/' . $imageName
            );

            // Delete old image

            $oldImagePath =
                'public/uploads/' .
                $bike['image'];

            if(file_exists($oldImagePath))
            {
                unlink($oldImagePath);
            }
        }

        // Update bike

        $repository->updateBike([

            'name' => $_POST['name'],

            'price' => $_POST['price'],

            'image' => $imageName,

            'description' => $_POST['description']

        ], $_GET['id']);

        $_SESSION['success'] =
            "Bike Updated Successfully";

        header("Location: ?page=bikes");

        exit;
    }


    public function delete()
    {
        if(!isset($_SESSION['user']))
        {
            header("Location: ?page=login");

            exit;
        }
        $repository = new BikeRepository();

        $repository->deleteBike($_GET['id']);

        header("Location: ?page=bikes");

        exit;
    }
}