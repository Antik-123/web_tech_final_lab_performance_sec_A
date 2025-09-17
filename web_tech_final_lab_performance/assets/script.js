function validateForm() {
    let inputs = document.querySelectorAll("input[type=text], input[type=password]");
    for (let input of inputs) {
        if (input.value.trim() === "") {
            alert(input.placeholder + " cannot be empty");
            return false;
        }
    }
    return true;
}

let searchInput = document.getElementById("search");
if (searchInput) {
    searchInput.addEventListener("keyup", function() {
        let query = this.value;
        let xhr = new XMLHttpRequest();
        xhr.open("GET", "controllers/Controller.php?action=search_employer&q=" + query, true);
        xhr.onload = function() {
            document.getElementById("results").innerHTML = xhr.responseText;
        };
        xhr.send();
    });
}
