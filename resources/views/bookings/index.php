<?php include 'resources/views/layouts/header.php'; ?>

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="mb-4">

            Booking List

        </h2>

        <?php if(isset($_SESSION['success'])): ?> <div class="alert alert-success"> <?= $_SESSION['success']; ?> </div> <?php unset($_SESSION['success']); endif; ?>

        <table class="table table-bordered">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Bike</th>
                    <th>Date</th>
                    <th>Duration</th>
                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

                <?php foreach($bookings as $booking): ?>

                    <tr>

                        <td><?= $booking['id']; ?></td>

                        <td><?= $booking['name']; ?></td>

                        <td><?= $booking['email']; ?></td>

                        <td><?= $booking['bike_name']; ?></td>

                        <td><?= $booking['rental_date']; ?></td>

                        <td><?= $booking['rental_duration']; ?></td>

                        <td><a href="?page=delete-booking&id=<?= $booking['id']; ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete booking?')">

                            Delete
                        </a>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

<?php include 'resources/views/layouts/footer.php'; ?>