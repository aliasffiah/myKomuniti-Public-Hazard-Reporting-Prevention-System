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

// Profile photo is stored separately so editing other details will not remove it.
const photoInput = document.getElementById('photoInput');
const photo = document.getElementById('profilePhoto');
const placeholder = document.getElementById('photoPlaceholder');
const removePhoto = document.getElementById('removePhoto');
function showPhoto() {
    const savedPhoto = localStorage.getItem('myKomunitiPhoto');
    if (savedPhoto) {
        photo.src = savedPhoto;
        photo.hidden = false;
        placeholder.hidden = true;
        removePhoto.hidden = false;
    } else {
        photo.removeAttribute('src');
        photo.hidden = true;
        placeholder.hidden = false;
        removePhoto.hidden = true;
    }
}
document.getElementById('changePhoto').addEventListener('click', function () {
    photoInput.click();
});
photoInput.addEventListener('change', function () {
    const file = photoInput.files[0];
    photoInput.value = '';
    if (!file) return;
    if (file.type !== 'image/jpeg' && file.type !== 'image/png') {
        message.textContent = 'Please choose a JPG or PNG image.';
        return;
    }
    if (file.size > 2 * 1024 * 1024) {
        message.textContent = 'The image must be 2 MB or smaller.';
        return;
    }
    const reader = new FileReader();
    reader.onload = function () {
        const image = new Image();
        image.onload = function () {
            try {
                localStorage.setItem('myKomunitiPhoto', reader.result);
                showPhoto();
                message.textContent = 'Profile picture updated.';
            } catch (error) {
                message.textContent = 'Unable to save the picture. Browser storage may be full.';
            }
        };
        image.onerror = function () { message.textContent = 'Invalid image file.'; };
        image.src = reader.result;
    };
    reader.onerror = function () { message.textContent = 'Unable to read the picture.'; };
    reader.readAsDataURL(file);
});
removePhoto.addEventListener('click', function () {
    if (confirm('Remove your profile picture?')) {
        localStorage.removeItem('myKomunitiPhoto');
        showPhoto();
        message.textContent = 'Profile picture removed.';
    }
});
showPhoto();
