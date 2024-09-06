document.addEventListener('DOMContentLoaded', function() {
    // Initialize intlTelInput for #telephone and #phone
    const initIntlTelInput = (selector) => {
        const input = document.querySelector(selector);
        if (input) {
            input.value = "+33";
            const iti = window.intlTelInput(input, {
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
                initialCountry: "fr",
                separateDialCode: false,
                autoPlaceholder: "aggressive",
                nationalMode: false,
                formatOnDisplay: true,
                preferredCountries: ['us', 'gb', 'fr', 'de', 'es'],
            });

            input.addEventListener('countrychange', function() {
                const fullNumber = iti.getNumber(intlTelInputUtils.numberFormat.E164);
                document.getElementById("numero").value = fullNumber;
            });

            const initialFullNumber = iti.getNumber(intlTelInputUtils.numberFormat.E164);
            document.getElementById("numero").value = initialFullNumber;
        }
    };

    initIntlTelInput("#telephone");
    initIntlTelInput("#phone");
});

// Initialisez le plugin sur votre champ de téléphone avec les options nécessaires
var input = document.querySelector("#telephone");
input.value = "+33";
var iti = window.intlTelInput(input, {
    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
    initialCountry: "fr",  // Sélection automatique du pays basée sur l'IP
    separateDialCode: false,  // Ne pas afficher le code pays séparément
    autoPlaceholder: "aggressive",  // Remplacement automatique du placeholder
    nationalMode: false,  // Toujours afficher le code pays
    formatOnDisplay: true,  // Formatage du numéro lors de l'affichage
    preferredCountries: ['us', 'gb', 'fr', 'de', 'es'],  // Pays préférés en haut de la liste
});

// Écoutez l'événement 'countrychange' pour mettre à jour le champ visible avec le numéro de téléphone complet
input.addEventListener('countrychange', function(e) {
    var fullNumber = iti.getNumber(intlTelInputUtils.numberFormat.E164); // Obtenez le numéro de téléphone complet au format E.164
    document.getElementById("numero").value = fullNumber; // Mettez à jour la valeur du champ visible (numéro de téléphone)
});

// Au chargement initial de la page, assurez-vous de pré-remplir le numéro de téléphone complet s'il est déjà sélectionné
var initialFullNumber = iti.getNumber(intlTelInputUtils.numberFormat.E164);
document.getElementById("numero").value = initialFullNumber;


// Initialisez le plugin sur votre champ de téléphone avec les options nécessaires
var input = document.querySelector("#phone");
input.value = "+33";
var iti = window.intlTelInput(input, {
    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
    initialCountry: "fr",  // Sélection automatique du pays basée sur l'IP
    separateDialCode: false,  // Ne pas afficher le code pays séparément
    autoPlaceholder: "aggressive",  // Remplacement automatique du placeholder
    nationalMode: false,  // Toujours afficher le code pays
    formatOnDisplay: true,  // Formatage du numéro lors de l'affichage
    preferredCountries: ['us', 'gb', 'fr', 'de', 'es'],  // Pays préférés en haut de la liste
});

// Écoutez l'événement 'countrychange' pour mettre à jour le champ visible avec le numéro de téléphone complet
input.addEventListener('countrychange', function(e) {
    var fullNumber = iti.getNumber(intlTelInputUtils.numberFormat.E164); // Obtenez le numéro de téléphone complet au format E.164
    document.getElementById("numero").value = fullNumber; // Mettez à jour la valeur du champ visible (numéro de téléphone)
});

// Au chargement initial de la page, assurez-vous de pré-remplir le numéro de téléphone complet s'il est déjà sélectionné
var initialFullNumber = iti.getNumber(intlTelInputUtils.numberFormat.E164);
document.getElementById("numero").value = initialFullNumber;



function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = input.nextElementSibling;

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    }
}

function toggle() {
    if (state) {
        password.setAttribute("type", "password");
        state = false;
    } else {
        password.setAttribute("type", "text");
        state = true;
    }
}

function myFunction(show) {
    show.classList.toggle("fa-eye-slash");
}

function checkStrength(password) {
    let strength = 0;

    // If password contains both lower and uppercase characters
    if (password.match(/([a-z].*[A-Z])|([A-Z].*[a-z])/)) {
        strength += 1;
        lowUpperCase.classList.remove('fa-circle');
        lowUpperCase.classList.add('fa-check');
    } else {
        lowUpperCase.classList.add('fa-circle');
        lowUpperCase.classList.remove('fa-check');
    }

    // If it has numbers
    if (password.match(/[0-9]/)) {
        strength += 1;
        number.classList.remove('fa-circle');
        number.classList.add('fa-check');
    } else {
        number.classList.add('fa-circle');
        number.classList.remove('fa-check');
    }

    // If it has one special character
    if (password.match(/[!,%,&,@,#,$,^,*,?,_,~]/)) {
        strength += 1;
        specialChar.classList.remove('fa-circle');
        specialChar.classList.add('fa-check');
    } else {
        specialChar.classList.add('fa-circle');
        specialChar.classList.remove('fa-check');
    }

    // If password is greater than 7 characters
    if (password.length > 7) {
        strength += 1;
        eightChar.classList.remove('fa-circle');
        eightChar.classList.add('fa-check');
    } else {
        eightChar.classList.add('fa-circle');
        eightChar.classList.remove('fa-check');
    }

    // Update the strength bar
    updateStrengthBar(strength);
}

function updateStrengthBar(strength) {
    passwordStrength.classList.remove('progress-bar-danger', 'progress-bar-warning', 'progress-bar-success');

    if (strength < 2) {
        passwordStrength.classList.add('progress-bar-danger');
        passwordStrength.style.width = '10%';
    } else if (strength === 3) {
        passwordStrength.classList.add('progress-bar-warning');
        passwordStrength.style.width = '60%';
    } else if (strength === 4) {
        passwordStrength.classList.add('progress-bar-success');
        passwordStrength.style.width = '100%';
    }
}

