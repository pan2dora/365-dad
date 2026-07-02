// ==========================
// Navigation
// ==========================
const hamburger = document.querySelector(".hamburger");
const navLinks = document.querySelector(".nav-links");

if(hamburger){hamburger.addEventListener("click", () => {
    navLinks.classList.toggle("active");
});
}

// ==========================
// Donation Modal (WooCommerce Plugin)
// ==========================


// ==========================
// Contact Form (disabled or future use)
// ==========================

document.addEventListener("DOMContentLoaded", () => {
    const contactForm = document.getElementById("contactForm");
    const formMessage = document.getElementById("formMessage");
    if (!contactForm) return;

    contactForm.addEventListener("submit", async (e) => {
        e.preventDefault();

        const firstname = contactForm.firstname?.value.trim();
        const lastname = contactForm.lastname?.value.trim();
        const email = contactForm.email?.value.trim();
        const message = contactForm.message?.value.trim();
        const fileInput = contactForm.querySelector('input[type="file"]');
        const file = fileInput?.files[0];

        if (!firstname || !lastname || !email || !message) {
            alert("Please fill out all required fields.");
            return;
        }

        const submitBtn = contactForm.querySelector('input[type="submit"]');
        const originalBtnValue = submitBtn.value;
        submitBtn.disabled = true;
        submitBtn.value = "Sending...";

        try {
            const formData = new FormData();
            formData.append("firstname", firstname);
            formData.append("lastname", lastname);
            formData.append("email", email);
            formData.append("message", message);
            if (file) formData.append("file", file);

          

            alert("Your message would be sent here in production. Contact form temporarily offline.");

            contactForm.reset();
        } catch (err) {
            console.error("Error submitting contact form:", err);
            alert("Something went wrong while sending your message. Please try again later.");
        } finally {
            submitBtn.disabled = false;
            submitBtn.value = originalBtnValue || "Send Message";
        }
    });
});

// ==========================
// Support Intake Modal
// ==========================
document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("intakeModal");
    const openBtn = document.getElementById("openModalBtn");
    const closeBtn = document.getElementById("closeModalBtn");

    if (!modal || !openBtn || !closeBtn) return;

    openBtn.addEventListener("click", () => (modal.style.display = "flex"));
    closeBtn.addEventListener("click", () => (modal.style.display = "none"));

    window.addEventListener("click", (e) => {
        if (e.target === modal) modal.style.display = "none";
    });
});

// ==========================
// Donation Status Modal (Success / Cancel)
// ==========================
// document.addEventListener("DOMContentLoaded", () => {
//     const urlParams = new URLSearchParams(window.location.search);
//     const status = urlParams.get("status");
//     const donateModal = document.getElementById("donateModal");

//     if (!donateModal) return;

//     if (status === "success") {
//         donateModal.style.display = "block";
//         const modalContent = donateModal.querySelector(".modal-content");
//         modalContent.innerHTML = `
//             <div style="text-align:center; padding:2rem;">
//                 <h2>🎉 Thank You for Your Donation!</h2>
//                 <p>Your support helps empower fathers every day.</p>
//                 <button class="btn-reuse close-thankyou">Close</button>
//             </div>
//         `;
//         modalContent.querySelector(".close-thankyou").addEventListener("click", () => {
//             donateModal.style.display = "none";
//             window.history.replaceState({}, document.title, window.location.pathname);
//         });
//     }

//     if (status === "cancel") {
//         donateModal.style.display = "block";
//         const modalContent = donateModal.querySelector(".modal-content");
//         modalContent.innerHTML = `
//             <div style="text-align:center; padding:2rem;">
//                 <h2>❌ Donation Canceled</h2>
//                 <p>No charge was made. You can close this window or try again.</p>
//                 <button class="btn-reuse close-thankyou">Close</button>
//             </div>
//         `;
//         modalContent.querySelector(".close-thankyou").addEventListener("click", () => {
//             donateModal.style.display = "none";
//             window.history.replaceState({}, document.title, window.location.pathname);
//         });
//     }
// });

// ==========================
// Scroll-based Animations
// ==========================
document.addEventListener("DOMContentLoaded", () => {
    const animatedElements = document.querySelectorAll(
        ".title-center, .hero-services, .testimonial, .card, #impact"
    );

    animatedElements.forEach((el) => el.classList.add("fade-in-down"));

    const observer = new IntersectionObserver(
        (entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("show");
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.2 }
    );

    animatedElements.forEach((el) => observer.observe(el));
});
