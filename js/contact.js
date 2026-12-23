const formulier = document.getElementById("contactformulier");
const succesMelding = document.getElementById("formulier-succes");
const foutMelding = document.getElementById("formulier-fout");

formulier.addEventListener("submit", async function (event) {
    event.preventDefault();

    // Verberg eerdere meldingen
    succesMelding.classList.add("d-none");
    foutMelding.classList.add("d-none");

    // Verzamel de formuliergegevens
    const formulierData = new FormData(formulier);

    // Voorkom dubbel verzenden
    const verzendKnop = formulier.querySelector('button[type="submit"]');
    verzendKnop.disabled = true;

    try {
        const response = await fetch(formulier.action, {
            method: "POST",
            body: formulierData
        });

        if (!response.ok) {
            throw new Error("Verzenden mislukt");
        }

        // Toon succesmelding
        succesMelding.classList.remove("d-none");

        // Maak het formulier leeg
        formulier.reset();

    } catch (error) {
        // Toon foutmelding
        foutMelding.classList.remove("d-none");

    } finally {
        // Maak de verzendknop opnieuw beschikbaar
        verzendKnop.disabled = false;
    }
});