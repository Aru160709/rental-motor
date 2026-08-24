<?php

$id = $_GET['id'] ?? 'vario';

$bikes = [
    "vario" => ["name" => "Honda Vario 160", "price" => 150000],
    "nmax"  => ["name" => "Yamaha NMAX",      "price" => 200000],
    "pcx"   => ["name" => "Honda PCX 160",    "price" => 180000],
];

$bike = $bikes[$id] ?? $bikes['vario'];

$rentalDays = 2;
$grandTotal = round($bike['price'] * $rentalDays * 0.8);

$pageTitle = "Payment Methods";

include "includes/header.php";

?>

<section class="page-head small-head">

    <a
        href="booking.php?id=<?= $id ?>"
        class="back"
    >
        ← Booking Details
    </a>

    <span class="eyebrow blue">
        STEP 2 OF 2
    </span>

    <h1>
        Payment Method
    </h1>

</section>


<section class="booking-card">

    <div class="amount">

        <small>
            Total Amount
        </small>

        <h2>
            Rp <?= number_format($grandTotal, 0, ',', '.') ?>
        </h2>

        <p>
            <?= $bike['name'] ?> · <?= $rentalDays ?> Days
        </p>

    </div>


    <h3>
        Choose Method
    </h3>


    <label class="payment-option">

        <input
            type="radio"
            name="payment"
            checked
        >

        <span>
            ▦
        </span>

        <div>

            <b>
                QRIS
            </b>

            <small>
                GoPay, OVO, Dana, LinkAja
            </small>

        </div>

    </label>


    <label class="payment-option">

        <input
            type="radio"
            name="payment"
        >

        <span>
            G
        </span>

        <div>

            <b>
                GoPay
            </b>

            <small>
                Instant payment with Gojek
            </small>

        </div>

    </label>


    <label class="payment-option">

        <input
            type="radio"
            name="payment"
        >

        <span>
            ▣
        </span>

        <div>

            <b>
                BCA Virtual Account
            </b>

            <small>
                Automatic verification
            </small>

        </div>

    </label>


    <label class="payment-option">

        <input
            type="radio"
            name="payment"
        >

        <span>
            🏦
        </span>

        <div>

            <b>
                Mandiri Transfer
            </b>

            <small>
                Manual verification
            </small>

        </div>

    </label>


    <label class="payment-option">

        <input
            type="radio"
            name="payment"
        >

        <span>
            💳
        </span>

        <div>

            <b>
                Credit Card
            </b>

            <small>
                Visa, Mastercard, JCB
            </small>

        </div>

    </label>


    <a
        href="success.php?id=<?= $id ?>"
        class="btn btn-primary full"
    >
        Pay Now →
    </a>

</section>


<?php

include "includes/footer.php";

?>