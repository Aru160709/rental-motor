<?php

$pageTitle = "My Rentals";

include "includes/header.php";

?>

<section class="page-head">

    <span class="eyebrow blue">
        MY JOURNEY
    </span>

    <h1>
        My Rentals
    </h1>

    <p>
        Track your journeys and manage your fleet.
    </p>

</section>


<div class="category-row padded">

    <button class="chip active">
        Active
    </button>

    <button class="chip">
        Upcoming
    </button>

    <button class="chip">
        Completed
    </button>

</div>


<section class="section compact">

    <article class="rental-card">

        <div class="rental-image">

            <img
                src="assets/images/pcx.jpg"
                alt="Honda PCX"
            >

            <span>
                ACTIVE NOW
            </span>

        </div>


        <div class="rental-body">

            <h3>
                Honda PCX 160
            </h3>

            <p>
                Oct 12–14, 2024 · 3 Days
            </p>


            <div class="rental-meta">

                <span>

                    Rental ID

                    <br>

                    <b>
                        #MRT-8829
                    </b>

                </span>


                <span>

                    Total Paid

                    <br>

                    <b>
                        Rp 550,000
                    </b>

                </span>

            </div>


            <a
                href="#"
                class="btn btn-primary full"
            >
                Track Vehicle
            </a>

        </div>

    </article>

</section>


<?php

include "includes/footer.php";

?>