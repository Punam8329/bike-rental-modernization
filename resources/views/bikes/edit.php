<?php include 'resources/views/layouts/header.php'; ?>

<div class="container mt-5">

    <div class="card shadow-lg p-5">

        <h2 class="mb-4">

            Edit Bike

        </h2>

        <form method="POST"  enctype="multipart/form-data"
              action="?page=update-bike&id=<?= $bike['id']; ?>">

            <div class="mb-3">

                <label>Name</label>

                <input type="text"
                       name="name"
                       value="<?= $bike['name']; ?>"
                       class="form-control">

            </div>

            <div class="mb-3">

                <label>Price</label>

                <input type="number"
                       name="price"
                       value="<?= $bike['price']; ?>"
                       class="form-control">

            </div>

            <div class="mb-3">

                <label>Image URL</label>

                <input type="file"
                       name="image"
                       value="<?= $bike['image']; ?>"
                       class="form-control">

                <!-- <img src="public/uploads/<?= $bike['image']; ?>"
                     class="mt-3"
                     height="150"
                     style="object-fit: cover;"> -->

            </div>

            <div class="mb-3"> 
                <label class="form-label"> Current Image </label> <br> 
                <img src="<?= !empty($bike['image']) ? 'public/uploads/' . $bike['image'] : 'https://via.placeholder.com/400x300'; ?>" width="200" class="rounded shadow mb-3"> 
            
            </div>

            <div class="mb-3">

                <label>Description</label>

                <textarea name="description"
                          class="form-control"><?= $bike['description']; ?></textarea>

            </div>

            <button class="btn btn-primary">

                Update Bike

            </button>

        </form>

    </div>

</div>

<?php include 'resources/views/layouts/footer.php'; ?>