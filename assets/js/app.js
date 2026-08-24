document.addEventListener("DOMContentLoaded", function () {

    /*
    =========================
    CATEGORY CHIP
    =========================
    */

    const chips = document.querySelectorAll(".chip");

    chips.forEach(function (chip) {

        chip.addEventListener("click", function () {

            const parent = chip.parentElement;

            parent
                .querySelectorAll(".chip")
                .forEach(function (item) {

                    item.classList.remove("active");

                });

            chip.classList.add("active");

        });

    });


    /*
    =========================
    SEARCH MOTOR
    =========================
    */

    const searchInput =
        document.getElementById("bikeSearch");


    if (searchInput) {

        searchInput.addEventListener(
            "input",
            function () {

                const keyword =
                    searchInput.value.toLowerCase();

                const bikes =
                    document.querySelectorAll(".searchable");


                bikes.forEach(function (bike) {

                    const name =
                        bike.dataset.name;

                    if (name.includes(keyword)) {

                        bike.style.display = "";

                    } else {

                        bike.style.display = "none";

                    }

                });

            }
        );

    }


    /*
    =========================
    DATE DEFAULT
    =========================
    */

    const dates =
        document.querySelectorAll(
            'input[type="date"]'
        );


    dates.forEach(function (date) {

        if (!date.value) {

            date.value =
                new Date()
                    .toISOString()
                    .split("T")[0];

        }

    });

});


/*
=========================
PROMO CODE
=========================
*/

function applyPromo() {

    const input =
        document.getElementById("promo");

    const message =
        document.getElementById("promoMsg");


    if (!input || !message) {
        return;
    }


    const code =
        input.value
            .trim()
            .toUpperCase();


    if (code === "NEWBY20") {

        message.innerText =
            "✓ Promo NEWBY20 applied — 20% discount.";

    } else {

        message.innerText =
            "Promo code tidak ditemukan.";

    }

}


/*
=========================
LOGIN DEMO
=========================
*/

function fakeLogin(event) {

    event.preventDefault();

    alert(
        "Demo login berhasil. " +
        "Nanti bisa kita hubungkan dengan MySQL."
    );

    return false;

}