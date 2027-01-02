// Keep the saved details for editing or cancelling.
const profile = {
    fullName: document.getElementById('displayName').textContent,
    address: document.getElementById('displayAddress').textContent,
    phone: document.getElementById('displayPhone').textContent
};
const profileView = document.getElementById("profileView");
const profileEdit = document.getElementById("profileEdit");
const heading = document.getElementById("profileHeading");
const form = document.getElementById("profileForm");
const fullName = document.getElementById("fullName");
const address = document.getElementById("address");
const phone = document.getElementById("phone");
const confirmChanges = document.getElementById("confirmChanges");
const message = document.getElementById("profileMessage");

// Return to My Profile
function showProfile() {
    profileEdit.hidden = true;
    profileView.hidden = false;
    heading.textContent = "My Profile";
    document.getElementById("updateInfo").focus();
}

// Fill the form with the saved details.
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

// Cancel without saving.
document.getElementById("cancelEdit").addEventListener("click", showProfile);

// Confirm before saving.
form.addEventListener("submit", function (event) {
    event.preventDefault();
    if (!fullName.value.trim() || !address.value.trim() || !phone.value.trim()) {
        message.textContent = "Please fill in all required fields.";
        return;
    }
    message.textContent = "";
    // Check the phone number before asking to save.
    const number = phone.value.trim();
    const digits = number.replace(/[^0-9]/g, '');
    if (!/^[+]?[0-9 ()-]+$/.test(number) || digits.length < 7) {
        message.textContent = "Enter a valid phone number with at least seven digits.";
        phone.focus();
        return;
    }
    confirmChanges.showModal();
});

// Go back to editing.
document.getElementById("cancelConfirm").addEventListener("click", function () {
    confirmChanges.close();
});

// Save the confirmed changes.
document.getElementById("yesSave").addEventListener("click", function () {
    // Submit without asking twice.
    form.submit();
});

// This browser saves the photo. MySQL saves contact details.
const photoKey = 'myKomunitiPhoto:' + document.getElementById('memberId').textContent.trim();
const photoInput = document.getElementById('photoInput');
const photo = document.getElementById('profilePhoto');
const placeholder = document.getElementById('photoPlaceholder');
const removePhoto = document.getElementById('removePhoto');
function showPhoto() {
    let savedPhoto;
    try {
        savedPhoto = localStorage.getItem(photoKey);
    } catch {
        message.textContent = 'Photo storage is unavailable in this browser.';
        return;
    }
    // Show a placeholder if the photo is missing or invalid.
    const imagePrefix = /^data:image\/(jpeg|png);base64,/i;
    const hasPhoto = imagePrefix.test(savedPhoto || "");
    if (hasPhoto) {
        photo.src = savedPhoto;
    } else {
        photo.removeAttribute('src');
    }
    photo.hidden = !hasPhoto;
    placeholder.hidden = hasPhoto;
    removePhoto.hidden = !hasPhoto;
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
    // Read the photo as a data URL.
    const reader = new FileReader();
    reader.onload = function () {
        checkPhoto(reader.result);
    };
    reader.onerror = function () {
        message.textContent = 'Unable to read the picture.';
    };
    reader.readAsDataURL(file);
});

function checkPhoto(dataUrl) {
    const image = new Image();
    image.onerror = function () {
        message.textContent = 'Invalid image file.';
    };
    image.onload = function () {
        try {
            localStorage.setItem(photoKey, dataUrl);
            showPhoto();
            message.textContent = 'Profile picture updated.';
        } catch {
            message.textContent = 'Unable to save the picture. Browser storage may be full.';
        }
    };
    image.src = dataUrl;
}

removePhoto.addEventListener('click', function () {
    if (confirm('Remove your profile picture?')) {
        localStorage.removeItem(photoKey);
        showPhoto();
        message.textContent = 'Profile picture removed.';
    }
});
showPhoto();
