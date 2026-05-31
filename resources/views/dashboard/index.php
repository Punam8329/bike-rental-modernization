<?php include 'resources/views/layouts/header.php'; ?>

<div class="container mt-5">

    <div class="text-center mb-5">

        <h1 class="fw-bold">

            Admin Dashboard

        </h1>

        <p class="text-muted">

            Modernized Bike Rental Management System

        </p>

    </div>

    <div class="row">

        <div class="col-md-6">

            <div class="card shadow-lg border-0 bg-primary text-white p-4 mb-4">

                <h2>

                    <?= $bikeCount; ?>

                </h2>

                <p class="mb-0">

                    Total Bikes

                </p>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card shadow-lg border-0 bg-success text-white p-4 mb-4">

                <h2>

                    <?= $bookingCount; ?>

                </h2>

                <p class="mb-0">

                    Total Bookings

                </p>

            </div>

        </div>

    </div>

    <div class="row mt-4">

        <div class="col-md-4">

            <a href="?page=bikes"
               class="btn btn-dark w-100 p-3">

                Manage Bikes

            </a>

        </div>

        <div class="col-md-4">

            <a href="?page=bookings"
               class="btn btn-primary w-100 p-3">

                View Bookings

            </a>

        </div>

        <div class="col-md-4">

            <a href="?page=book"
               class="btn btn-success w-100 p-3">

                New Booking

            </a>

        </div>

    </div>

</div>

<?php include 'resources/views/layouts/footer.php'; ?>