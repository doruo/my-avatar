const textFieldLogin = document.getElementById("utilisateur_login");
const textFieldEmail = document.getElementById("utilisateur_adresseEmail");

async function request(url) {
    const headers = new Headers();
    headers.append("Content-Type", "application/json");
    const response = await fetch(url, { method: "GET", headers: headers });
    return response.json();
}

async function verifyLogin() {
    const login = textFieldLogin.value;
    if (login === "") return;

    const url = Routing.generate('available_login', { "login": login });
    const response = await request(url);

    appendLoginMsg(response.available);
    updateSendButtonState(response.available);
}

async function verifyEmail() {
    const email = textFieldEmail.value;
    if (email === "") return;

    const url = Routing.generate('available_email', { "email": email });
    const response = await request(url);
    if (response.available === null) return;
    
    appendEmailMsg(response.available);
    updateSendButtonState(response.available);
}

async function appendLoginMsg(available) {
    const oldMsg = document.getElementById("login-available");
    if (oldMsg !== null) oldMsg.remove();
    
    let msg = document.createElement('p');
    msg.id = 'login-available';

    if (available === true) msg.textContent="Ce login est libre.";
    else msg.textContent="Ce login est déjà pris !";
    
    const divLogin = document.getElementById("section-inscription-login");
    divLogin.appendChild(msg);
}

async function appendEmailMsg(available) {
    const oldMsg = document.getElementById("email-available");
    if (oldMsg !== null) oldMsg.remove();

    let msg = document.createElement('p');
    msg.id = 'email-available';

    if (available === true) msg.textContent="Cette adresse mail est libre.";
    else msg.textContent="Cette adresse mail est déjà prise !";

    const divEmail = document.getElementById("section-inscription-email");
    divEmail.appendChild(msg);
}

async function updateSendButtonState(enable) {
    console.log("ENABLE: " + enable);
    const buttonSend = document.getElementById("utilisateur_inscription");
    if (enable === false) buttonSend.setAttribute("disabled","");
    else buttonSend.removeAttribute("disabled","");
}

textFieldLogin.addEventListener("change", verifyLogin);
textFieldEmail.addEventListener("change", verifyEmail);
