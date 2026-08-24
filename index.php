<?php

$pageTitle = "Home";
$showSplash = true;

include "includes/header.php";

?>

<section class="hero">

    <img
        src="assets/images/vario.jpg"
        alt="Motorcycle"
    >

    <div class="hero-overlay"></div>

    <div class="hero-content">

        <span class="eyebrow">
            PREMIUM MOTORCYCLE RENTAL
        </span>

        <h1>
            Explore Indonesia<br>
            on Two Wheels.
        </h1>

        <p>
            Rent a motorcycle easily and
            discover your next adventure.
        </p>

        <a
            href="search.php"
            class="btn btn-primary"
        >
            Browse Fleet →
        </a>

    </div>

</section>


<section class="section">

    <div class="section-heading">

        <div>

            <span class="eyebrow blue">
                OUR FLEET
            </span>

            <h2>
                Featured Motorcycles
            </h2>

        </div>

        <a
            href="search.php"
            class="view-all"
        >
            View All →
        </a>

    </div>


    <div class="category-row">

        <button class="chip active">
            All
        </button>

        <button class="chip">
            Scooter
        </button>

        <button class="chip">
            Sport
        </button>

        <button class="chip">
            Cruiser
        </button>

        <button class="chip">
            Electric
        </button>

    </div>


    <div class="bike-grid">

        <article class="bike-card">

            <img
                src="assets/images/vario.jpg"
                alt="Honda Vario"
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


        <article class="bike-card">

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

    </div>

</section>


<section class="promo">

    <div>

        <span class="eyebrow">
            SPECIAL OFFER
        </span>

        <h2>
            First Ride? Get 20% Off
        </h2>

        <p>
            Use code <b>NEWBY20</b>
            on your first booking.
        </p>

    </div>

    <a
        href="search.php"
        class="btn btn-light"
    >
        Claim Discount
    </a>

</section>


<section class="section">

    <div class="section-heading">

        <div>

            <span class="eyebrow blue">
                POPULAR
            </span>

            <h2>
                Popular in Kuta & Seminyak
            </h2>

        </div>

    </div>


    <div class="mini-list">

        <div class="mini-bike">

            <img
                src="assets/images/beat.jpg"
                alt="Honda Beat"
            >

            <div>

                <b>
                    Honda Beat
                </b>

                <p>
                    4.7 ★ · Seminyak
                </p>

            </div>

            <strong>
                Rp 120k
            </strong>

        </div>


        <div class="mini-bike">

            <img
                src="assets/images/aerox.jpg"
                alt="Yamaha Aerox"
            >

            <div>

                <b>
                    Yamaha Aerox
                </b>

                <p>
                    4.9 ★ · Kuta
                </p>

            </div>

            <strong>
                Rp 160k
            </strong>

        </div>

    </div>

</section>


<?php

include "includes/footer.php";

?>