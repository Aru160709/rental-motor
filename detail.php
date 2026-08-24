<?php

$id = $_GET['id'] ?? 'vario';

$bikes = [

    "vario" => [
        "name" => "Honda Vario 160",
        "description" => "160cc · Automatic · Liquid Cooled",
        "price" => "150k",
        "rating" => "4.8",
        "image" => "assets/images/vario.jpg"
    ],

    "nmax" => [
        "name" => "Yamaha NMAX",
        "description" => "155cc · Maxi-Scooter · ABS",
        "price" => "200k",
        "rating" => "4.9",
        "image" => "assets/images/nmax.jpg"
    ],

    "pcx" => [
        "name" => "Honda PCX 160",
        "description" => "160cc · Premium Scooter",
        "price" => "180k",
        "rating" => "4.9",
        "image" => "assets/images/pcx.jpg"
    ]

];

$bike = $bikes[$id] ?? $bikes['vario'];

$pageTitle = $bike['name'];

include "includes/header.php";

?>


<section class="detail">

    <a
        href="search.php"
        class="back"
    >
        ← Back to Search
    </a>


    <div class="detail-image">

        <img
            src="<?= $bike['image'] ?>"
            alt="<?= $bike['name'] ?>"
        >

    </div>


    <div class="detail-content">

        <div class="title-line">

            <div>

                <span class="eyebrow blue">
                    PREMIUM SCOOTER
                </span>

                <h1>
                    <?= $bike['name'] ?>
                </h1>

                <p>
                    <?= $bike['description'] ?>
                </p>

            </div>

            <span class="rating big">
                ★ <?= $bike['rating'] ?>
            </span>

        </div>


        <p class="description">

            Comfortable, reliable and perfect
            for exploring Bali.

            This motorcycle is regularly maintained
            and ready for your journey.

        </p>


        <div class="spec-grid">

            <div>
                <b>160cc</b>
                <span>Engine</span>
            </div>

            <div>
                <b>Automatic</b>
                <span>Transmission</span>
            </div>

            <div>
                <b>ABS</b>
                <span>Safety</span>
            </div>

        </div>


        <div class="availability">

            <h3>
                Availability
            </h3>

            <p>
                Choose your rental dates
            </p>


            <div class="date-row">

                <label>
                    Start

                    <input
                        type="date"
                        id="startDate"
                    >

                </label>


                <label>
                    End

                    <input
                        type="date"
                        id="endDate"
                    >

                </label>

            </div>

        </div>


        <div class="sticky-rent">

            <div>

                <small>
                    Starting from
                </small>

                <strong>
                    Rp <?= $bike['price'] ?>

                    <small>
                        /day
                    </small>
                </strong>

            </div>


            <a
                href="booking.php?id=<?= $id ?>"
                class="btn btn-primary"
            >
                Book Now →
            </a>

        </div>

    </div>

</section>


<?php

include "includes/footer.php";

?>