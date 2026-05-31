<?php include 'resources/views/layouts/header.php'; ?>

<div class="container mt-5">

    <h2 class="mb-4">
        Available Bikes
    </h2>

    <input type="text"
           id="searchBike"
           class="form-control mb-4"
           placeholder="Search Bikes">

    <a href="?page=create-bike"
        class="btn btn-success mb-4">

        Add Bike
        </a>

    <div class="row">

        <?php foreach($bikes as $bike): ?>

            <div class="col-md-4 bike-card">

                <div class="card mb-4 shadow">

                    <img 
                        src="<?= !empty($bike['image']) ? 'public/uploads/' . $bike['image'] : 'https://via.placeholder.com/400x300'; ?>"
                         class="card-img-top"
                         height="250"
                         style="object-fit: cover;">

                    <div class="card-body">

                        <h5>
                            <?= $bike['name']; ?>
                        </h5>

                        <p>
                            ₹<?= $bike['price']; ?> / day
                        </p>

                        <!-- <button class="btn btn-primary">
                            Rent Now
                        </button> -->

                        <a href="?page=book"
                        class="btn btn-primary">

                        Rent Now
                        </a>

                        <div class="d-flex gap-2">

                            <a href="?page=edit-bike&id=<?= $bike['id']; ?>"
                            class="btn btn-warning">

                            Edit
                            </a>

                            <a href="?page=delete-bike&id=<?= $bike['id']; ?>"
                                class="btn btn-danger"
                                onclick="return confirm('Delete bike?')">

                                Delete
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>

<script>

document.getElementById('searchBike')
.addEventListener('keyup', function() {

    let value = this.value.toLowerCase();

    let cards = document.querySelectorAll('.bike-card');

    cards.forEach(card => {

        let text = card.innerText.toLowerCase();

        card.style.display =
            text.includes(value)
            ? 'block'
            : 'none';

    });

});

</script>

<?php include 'resources/views/layouts/footer.php'; ?>