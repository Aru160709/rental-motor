<?php

$pageTitle = "Search Results";

include "includes/header.php";

?>

<section class="page-head">

    <span class="eyebrow blue">
        FIND YOUR RIDE
    </span>

    <h1>
        Search Results
    </h1>

    <p>
        Choose the perfect motorcycle for your trip.
    </p>

</section>


<section class="search-box">

    <div class="search-input">

        🔍

        <input
            type="text"
            id="bikeSearch"
            placeholder="Search for motorcycles..."
        >

    </div>

    <button class="filter-btn">
        ☷ Filters
    </button>

</section>


<div class="category-row padded">

    <button class="chip active">
        All
    </button>

    <button class="chip">
        Honda
    </button>

    <button class="chip">
        Yamaha
    </button>

    <button class="chip">
        Automatic
    </button>

</div>


<section class="section compact">

    <div
        class="bike-grid three"
        id="bikeGrid"
    >


        <article
            class="bike-card searchable"
            data-name="honda vario 160"
        >

            <img
                src="assets/images/vario.jpg"
                alt="Honda Vario 160"
            >

            <div class="bike-info">

                <div>

                    <h3>
                        Honda Vario 160
                    </h3>

                    <p>
                        160cc · Automatic · Liquid Cooled
                    </p>

                </div>

                <span class="rating">
                    ★ 4.8
                </span>

            </div>

            <div class="price-row">

                <strong>
                    Rp 150k
                    <small>/day</small>
                </strong>

                <a
                    href="detail.php?id=vario"
                    class="btn btn-small"
                >
                    Rent Now
                </a>

            </div>

        </article>


        <article
            class="bike-card searchable"
            data-name="yamaha nmax"
        >

            <img
                src="assets/images/nmax.jpg"
                alt="Yamaha NMAX"
            >

            <div class="bike-info">

                <div>

                    <h3>
                        Yamaha NMAX
                    </h3>

                    <p>
                        155cc · Maxi-Scooter · ABS
                    </p>

                </div>

                <span class="rating">
                    ★ 4.9
                </span>

            </div>

            <div class="price-row">

                <strong>
                    Rp 200k
                    <small>/day</small>
                </strong>

                <a
                    href="detail.php?id=nmax"
                    class="btn btn-small"
                >
                    Rent Now
                </a>

            </div>

        </article>


        <article
            class="bike-card searchable"
            data-name="honda pcx 160"
        >

            <img
                src="assets/images/pcx.jpg"
                alt="Honda PCX"
            >

            <div class="bike-info">

                <div>

                    <h3>
                        Honda PCX 160
                    </h3>

                    <p>
                        160cc · Premium Scooter
                    </p>

                </div>

                <span class="rating">
                    ★ 4.9
                </span>

            </div>

            <div class="price-row">

                <strong>
                    Rp 180k
                    <small>/day</small>
                </strong>

                <a
                    href="detail.php?id=pcx"
                    class="btn btn-small"
                >
                    Rent Now
                </a>

            </div>

        </article>


    </div>

</section>


<?php

include "includes/footer.php";

?>