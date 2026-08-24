<?php

$id = $_GET['id'] ?? 'vario';

$bikes = [
    "vario" => ["name" => "Honda Vario 160", "sub" => "Premium Scooter · Seminyak Hub", "price" => 150000],
    "nmax"  => ["name" => "Yamaha NMAX",      "sub" => "Maxi-Scooter · Seminyak Hub",    "price" => 200000],
    "pcx"   => ["name" => "Honda PCX 160",    "sub" => "Premium Scooter · Seminyak Hub", "price" => 180000],
];

$bike = $bikes[$id] ?? $bikes['vario'];

$rentalDays = 2;
$rentalTotal = $bike['price'] * $rentalDays;
$promoDiscount = round($rentalTotal * 0.2);
$grandTotal = $rentalTotal - $promoDiscount;

$pageTitle = "Booking Details";

include "includes/header.php";

?>

<section class="page-head small-head">

    <a
        href="detail.php?id=<?= $id ?>"
        class="back"
    >
        ← Motorcycle Detail
    </a>

    <span class="eyebrow blue">
        STEP 1 OF 2
    </span>

    <h1>
        Booking Details
    </h1>

</section>


<section class="booking-card">

    <div class="summary-bike">

        <div class="thumb">
            🏍️
        </div>

        <div>

            <b>
                <?= $bike['name'] ?>
            </b>

            <p>
                <?= $bike['sub'] ?>
            </p>

        </div>

    </div>


    <h3>
        Rental Logistics
    </h3>


    <label>

        Pickup Location

        <select>

            <option>
                Seminyak Hub
            </option>

            <option>
                Kuta Beach
            </option>

            <option>
                Ngurah Rai Airport
            </option>

        </select>

    </label>


    <label>

        Return Location

        <select>

            <option>
                Seminyak Hub
            </option>

            <option>
                Kuta Beach
            </option>

        </select>

    </label>


    <div class="date-row">

        <label>
            Start
            <input type="date">
        </label>

        <label>
            End
            <input type="date">
        </label>

    </div>


    <h3>
        Enhance Your Trip
    </h3>


    <div class="option selected">

        <span>🪖</span>

        <div>

            <b>
                Helmet
            </b>

            <small>
                Sanitized & Safe
            </small>

        </div>

        <strong>
            Free ✓
        </strong>

    </div>


    <div class="option">

        <span>🛡️</span>

        <div>

            <b>
                Comprehensive Insurance
            </b>

            <small>
                Full accident coverage
            </small>

        </div>

        <strong>
            +Rp 50k
        </strong>

    </div>


    <h3>
        Offers
    </h3>


    <div class="promo-input">

        <input
            type="text"
            id="promo"
            placeholder="Promo Code"
        >

        <button onclick="applyPromo()">
            Apply
        </button>

    </div>


    <div
        id="promoMsg"
        class="success-msg"
    ></div>


    <div class="payment-summary">

        <h3>
            Payment Summary
        </h3>

        <p>
            Rental (<?= $rentalDays ?> days)

            <b>
                Rp <?= number_format($rentalTotal, 0, ',', '.') ?>
            </b>
        </p>

        <p>
            Insurance

            <b>
                Rp 0
            </b>
        </p>

        <p>
            Promo Discount (20%)

            <b>
                -Rp <?= number_format($promoDiscount, 0, ',', '.') ?>
            </b>
        </p>

        <hr>

        <p class="total">

            Total Price

            <b>
                Rp <?= number_format($grandTotal, 0, ',', '.') ?>
            </b>

        </p>

    </div>


    <a
        href="payment.php?id=<?= $id ?>"
        class="btn btn-primary full"
    >
        Continue to Payment →
    </a>

</section>


<?php

include "includes/footer.php";

?>