function validateForm() {

    let type = document.getElementById("item_type").value;
    let name = document.getElementById("item_name").value;
    let date = document.getElementById("item_date").value;
    let contact = document.getElementById("contact").value;
    let email = document.getElementById("email").value;

    if (type === "") {
        alert("Please select item type");
        return false;
    }

    if (name.trim() === "") {
        alert("Item name is required");
        return false;
    }

    if (date === "") {
        alert("Please select date");
        return false;
    }

    if (contact.length !== 10) {
        alert("Contact number must be 10 digits");
        return false;
    }

    if (!email.includes("@")) {
        alert("Enter a valid email");
        return false;
    }

    return confirm("Do you want to submit this item?");
}