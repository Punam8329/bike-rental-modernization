<?php include 'resources/views/layouts/header.php'; ?>

<div class="container mt-5">

    <div class="card shadow-lg p-5">

        <h2 class="mb-4">

            Add New Bike

        </h2>

        <form method="POST" action="?page=save-bike" enctype="multipart/form-data">

            <div class="mb-3">

                <label>Name</label>

                <input type="text"
                       name="name"
                       class="form-control">

            </div>

            <div class="mb-3">

                <label>Price</label>

                <input type="number"
                       name="price"
                       class="form-control">

            </div>

            <div class="mb-3">

                <label>Image URL</label>

                <input type="file"
                       name="image"
                       class="form-control">

            </div>

            <div class="mb-3">

                <label>Description</label>

                <textarea name="description"
                          class="form-control"></textarea>

            </div>

            <button class="btn btn-success">

                Save Bike

            </button>

        </form>

    </div>

</div>

<?php include 'resources/views/layouts/footer.php'; ?>