const parameters = new URLSearchParams(window.location.search);

if (parameters.get("status") === "succes") {
    document.getElementById("formulier-succes")
        .classList.remove("d-none");
}