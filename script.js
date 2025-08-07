function submitLanguage() {
    const selectedLang = document.getElementById('language').value;
    window.location.href = `language_selected.php?lang=${encodeURIComponent(selectedLang)}`;
}

function personalInformation() {
    window.location.href = "personalinformation.html"; 
}

document.getElementById("infoForm").addEventListener("submit", function (e) {
  e.preventDefault();
  alert("Form submitted! You can now go to the next screen.");
});
