
document.addEventListener("DOMContentLoaded", function() {
    console.log("JS chargé ✅");
    const testBtn = document.getElementById("testButton");
    if (testBtn) {
        testBtn.addEventListener("click", function() {
            alert("Bouton cliqué !");
        });
    }
});


