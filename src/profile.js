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
    // Submit directly after confirmation so we do not open the dialog again.
    form.submit();
});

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
    if (savedPhoto && /^data:image\/(jpeg|png);base64,/i.test(savedPhoto)) {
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
    // FileReader converts the selected file into a data URL for this browser.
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
