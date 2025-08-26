document.addEventListener("DOMContentLoaded", function () {
    // Apply to all elements with "propeller-effect" class
    document.querySelectorAll(".propeller-effect").forEach(function (el) {
        new Propeller(el, {
            inertia: 0.99, // smooth spin
            speed: 0, // start speed
        });
    });
});
