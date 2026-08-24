<?php

$id = $_GET['id'] ?? 'vario';

$bikes = [
    "vario" => ["name" => "Honda Vario 160", "sub" => "Premium Scooter"],
    "nmax"  => ["name" => "Yamaha NMAX",      "sub" => "Maxi-Scooter"],
    "pcx"   => ["name" => "Honda PCX 160",    "sub" => "Premium Scooter"],
];

$bike = $bikes[$id] ?? $bikes['vario'];

$pageTitle = "Payment Success";

include "includes/header.php";

?>

<section class="success-page">

    <div class="success-icon">
        ✓
    </div>


    <span class="eyebrow blue">
        PAYMENT SUCCESS
    </span>


    <h1>
        Booking Confirmed!
    </h1>


    <p>
        Your adventure is ready to begin.
        We've sent your booking details to your email.
    </p>


    <div class="receipt">

        <div>

            <span>
                BOOKING ID
            </span>

            <b>
                #MRT-90822
            </b>

        </div>


        <div>

            <span>
                STATUS
            </span>

            <b class="paid">
                ● Paid
            </b>

        </div>


        <hr>


        <p>
            <?= $bike['name'] ?>

            <small>
                <?= $bike['sub'] ?>
            </small>
        </p>


        <p>
            Pick-up Date

            <b>
                Oct 12, 2024
            </b>
        </p>


        <p>
            Return Date

            <b>
                Oct 14, 2024
            </b>
        </p>


        <p>
            Location

            <b>
                Seminyak Hub
            </b>
        </p>

    </div>


    <a
        href="#"
        class="btn btn-primary full"
    >
        ↓ Download Receipt
    </a>


    <a
        href="rentals.php"
        class="btn btn-secondary full"
    >
        ♧ View My Rentals
    </a>


    <a
        href="index.php"
        class="back center"
    >
        Back to Home
    </a>

</section>


<?php

include "includes/footer.php";

?>