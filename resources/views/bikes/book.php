
<?php include 'resources/views/layouts/header.php'; ?>



<div class="container mt-5 mb-5">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card shadow-lg border-0 rounded-4">

                <div class="card-body p-5">

                    <div class="text-center mb-4">

                        <h2 class="fw-bold">

                            <i class="fa-solid fa-bicycle"></i>
                            Book Your Bike

                        </h2>

                        <p class="text-muted">

                            Fast and secure bike booking experience

                        </p>

                    </div>

                    <form method="POST" action="?page=save-booking">

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Full Name
                                </label>

                                <input type="text" name="name"
                                       class="form-control form-control-lg"
                                       placeholder="Enter your name">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Email Address
                                </label>

                                <input type="email" name="email"
                                       class="form-control form-control-lg"
                                       placeholder="Enter your email">

                            </div>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Select Bike
                            </label>

                            <select class="form-select form-select-lg" name="bike_name">

                                <option>Select Bike</option>

                                <option>Mountain Bike</option>

                                <option>Road Bike</option>

                                <option>Electric Bike</option>

                            </select>

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Rental Date
                                </label>

                                <input type="date" name="rental_date"
                                       class="form-control form-control-lg">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Rental Duration
                                </label>

                                <select class="form-select form-select-lg" name="rental_duration">

                                    <option>1 Day</option>
                                    <option>2 Days</option>
                                    <option>3 Days</option>
                                    <option>1 Week</option>

                                </select>

                            </div>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Additional Notes
                            </label>

                            <textarea class="form-control" name="notes"
                                      rows="4"
                                      placeholder="Any special requirements..."></textarea>

                        </div>

                        <button class="btn btn-primary btn-lg w-100">

                            <i class="fa-solid fa-check"></i>
                            Confirm Booking

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include 'resources/views/layouts/footer.php'; ?>

