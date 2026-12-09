document.addEventListener("DOMContentLoaded", function () {

    /* =================================
       MENU
    ================================= */

    
    if (menuBtn && menuDropdown) {

        menuBtn.addEventListener("mouseenter", function () {
            menuDropdown.style.display = "block";
        });

        menuDropdown.addEventListener("mouseleave", function () {
            menuDropdown.style.display = "none";
        });

    }


    /* =================================
       SEARCH BUTTON
    ================================= */

   
/* SEARCH BUTTON */

const searchInput = document.getElementById("searchInput");
const searchSubmit = document.getElementById("searchSubmit");
    if (searchBtn && searchContainer && searchInput) {

        searchBtn.addEventListener("click", function () {

            if (searchContainer.style.display === "flex") {
                searchContainer.style.display = "none";
            } else {
                searchContainer.style.display = "flex";
                searchInput.focus();
            }

        });

    }


    /* =================================
       PRODUCT SEARCH
    ================================= */

    if (searchSubmit && searchInput) {

        searchSubmit.addEventListener("click", function () {

            const searchValue = searchInput.value.trim().toLowerCase();

            if (searchValue === "") {
                alert("Please enter a product or sport.");
                return;
            }

            window.location.href =
                "/ProGear/pages/search.php?search=" +
                encodeURIComponent(searchValue);

        });

        searchInput.addEventListener("keypress", function (event) {

            if (event.key === "Enter") {
                event.preventDefault();
                searchSubmit.click();
            }

        });

    }


    /* =================================
       AJAX CONTACT FORM
    ================================= */

    const contactForm = document.getElementById("ajaxContactForm");
    const contactResponse = document.getElementById("contactResponse");

    if (contactForm && contactResponse) {

        contactForm.addEventListener("submit", async function (event) {

            event.preventDefault();

            const submitButton = contactForm.querySelector(
                'button[type="submit"]'
            );

            if (!submitButton) return;

            const originalText = submitButton.textContent;

            submitButton.disabled = true;
            submitButton.textContent = "Sending...";

            contactResponse.textContent = "";
            contactResponse.className = "";

            try {

                const response = await fetch(contactForm.action, {
                    method: "POST",
                    body: new FormData(contactForm),
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        "Accept": "application/json"
                    }
                });

                const data = await response.json();

                contactResponse.textContent = data.message ||
                    "Unexpected server response.";

                if (response.ok && data.success) {

                    contactResponse.className = "form-success";
                    contactForm.reset();

                } else {

                    contactResponse.className = "form-error";

                }

            } catch (error) {

                console.error("Contact AJAX error:", error);

                contactResponse.textContent =
                    "Unable to send your message. Please try again.";

                contactResponse.className = "form-error";

            } finally {

                submitButton.disabled = false;
                submitButton.textContent = originalText;

            }

        });

    }

});