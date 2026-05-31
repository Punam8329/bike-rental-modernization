
<footer class="bg-dark text-white mt-5">

    <div class="container py-4">

        <div class="row">

            <div class="col-md-4">

                <h5>Bike Rental</h5>

                <p>
                    Premium bike rental service with affordable pricing.
                </p>

            </div>

            <div class="col-md-4">

                <h5>Quick Links</h5>

                <ul class="list-unstyled">

                    <li>
                        <a href="?page=home"
                           class="text-white text-decoration-none">

                           Home
                        </a>
                    </li>

                    <li>
                        <a href="?page=bikes"
                           class="text-white text-decoration-none">

                           Bikes
                        </a>
                    </li>

                </ul>

            </div>

            <div class="col-md-4">

                <h5>Contact</h5>

                <p>Email: info@bikerental.com</p>
                <p>Phone: +91 9876543210</p>

            </div>

        </div>

        <hr>

        <div class="text-center">

            © 2026 Bike Rental. All Rights Reserved.

        </div>

    </div>

</footer>

<script>

document
.getElementById('searchBike')

.addEventListener('keyup', function() {

    let value =
        this.value.toLowerCase();

    let cards =
        document.querySelectorAll('.bike-card');

    cards.forEach(card => {

        let text =
            card.innerText.toLowerCase();

        card.style.display =
            text.includes(value)
            ? 'block'
            : 'none';

    });

});

</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</body>
</html>

