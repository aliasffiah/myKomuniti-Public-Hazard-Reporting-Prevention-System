// Profile information (local browser demo)
let profile = { fullName: "", address: "", phone: "" };
const savedProfile = localStorage.getItem("myKomunitiProfile");
if (savedProfile) {
    try {
        profile = JSON.parse(savedProfile) || profile;
    } catch (error) {
        console.log("Unable to read saved profile.");
    }
}

const profileView = document.getElementById("profileView");
const profileEdit = document.getElementById("profileEdit");
const heading = document.getElementById("profileHeading");
const form = document.getElementById("profileForm");
const fullName = document.getElementById("fullName");
const address = document.getElementById("address");
const phone = document.getElementById("phone");
const confirmChanges = document.getElementById("confirmChanges");
const message = document.getElementById("profileMessage");

// Display saved information
function displayProfile() {
    document.getElementById("displayName").textContent = profile.fullName || "Name Card";
    document.getElementById("displayAddress").textContent = profile.address || "Not provided";
    document.getElementById("displayPhone").textContent = profile.phone || "Not provided";
}

// Return to My Profile
function showProfile() {
    profileEdit.hidden = true;
    profileView.hidden = false;
    heading.textContent = "My Profile";
    document.getElementById("updateInfo").focus();
}

// Open the edit form with the current information
document.getElementById("updateInfo").addEventListener("click", function () {
    fullName.value = profile.fullName || "";
    address.value = profile.address || "";
    phone.value = profile.phone || "";
    message.textContent = "";
    profileView.hidden = true;
    profileEdit.hidden = false;
    heading.textContent = "Update Information";
    fullName.focus();
});

// Cancel editing without saving
document.getElementById("cancelEdit").addEventListener("click", showProfile);

// Ask for confirmation before saving
form.addEventListener("submit", function (event) {
    event.preventDefault();
    if (!fullName.value.trim() || !address.value.trim() || !phone.value.trim()) {
        message.textContent = "Please fill in all required fields.";
        return;
    }
    message.textContent = "";
    confirmChanges.showModal();
});

// Close the pop-up and continue editing
document.getElementById("cancelConfirm").addEventListener("click", function () {
    confirmChanges.close();
});

// Save only after the user confirms
document.getElementById("yesSave").addEventListener("click", function () {
    const updatedProfile = {
        fullName: fullName.value.trim(),
        address: address.value.trim(),
        phone: phone.value.trim()
    };

    try {
        localStorage.setItem("myKomunitiProfile", JSON.stringify(updatedProfile));
    } catch (error) {
        confirmChanges.close();
        message.textContent = "Unable to save your information in this browser.";
        return;
    }

    profile = updatedProfile;
    confirmChanges.close();
    displayProfile();
    showProfile();
    message.textContent = "Your information has been updated successfully.";
});

displayProfile();
