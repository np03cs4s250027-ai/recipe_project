function setupAutocomplete(inputId, url) {
    const input = document.getElementById(inputId);
    if (!input) return;

    const suggestionBox = document.createElement("div");
    suggestionBox.classList.add("suggestions");
    input.parentNode.appendChild(suggestionBox);

    input.addEventListener("keyup", function () {
        const value = this.value;
        if (value.length < 1) {
            suggestionBox.innerHTML = "";
            return;
        }

        fetch(url + "?term=" + value)
            .then(res => res.json())
            .then(data => {
                suggestionBox.innerHTML = "";
                data.forEach(item => {
                    const div = document.createElement("div");
                    div.textContent = item;
                    div.onclick = () => {
                        input.value = item;
                        suggestionBox.innerHTML = "";
                    };
                    suggestionBox.appendChild(div);
                });
            });
    });
}

document.addEventListener("DOMContentLoaded", function () {
    setupAutocomplete("ingredientInput", "ajax_ingredient.php");
    setupAutocomplete("titleInput", "ajax_title.php");
    setupAutocomplete("cuisineInput", "ajax_cuisine.php");
});
