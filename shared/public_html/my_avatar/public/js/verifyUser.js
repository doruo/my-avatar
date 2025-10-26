const textFieldLogin = document.getElementById("utilisateur_login");
const textFieldEmail = document.getElementById("utilisateur_adresseEmail");

async function jsonRequest(url) {
    const headers = new Headers();
    headers.append("Content-Type", "application/json");
    const response = await fetch(url, { method: "GET", headers: headers });
    return await response.json();
}

async function verifyLogin() {
    const login = textFieldLogin.value;
    const url = Routing.generate('isfree_login', { "login": login });

    const json = await jsonRequest(url);
    if (json.free !== 1) appendLoginAlreadyTaken();
    else updateSendButtonState(json.free);
}

async function verifyEmail() {
    const email = textFieldEmail.value;
    const url = Routing.generate('isfree_email', { "adresseEmail": email });
    
    const json = await jsonRequest(url);
    if (json.free !== 1) appendEmailAlreadyTaken();
    else updateSendButtonState(json.free);
}

function appendLoginAlreadyTaken() {
    const divLogin = document.getElementById("section-inscription-login");
    let msg = document.createElement('p');
    divLogin.appendChild
}

function appendEmailAlreadyTaken() {
    const divEmail = document.getElementById("section-inscription-email");
}

function updateSendButtonState(enable) {
    const buttonSend = document.getElementById("section-inscription-send");
    buttonSend.disable = !enable
}

textFieldLogin.addEventListener("change", verifyLogin);
textFieldEmail.addEventListener("change", verifyEmail);
