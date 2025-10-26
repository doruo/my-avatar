const textFieldLogin = document.getElementById("utilisateur_login");
const textFieldEmail = document.getElementById("utilisateur_adresseEmail");

async function jsonRequest(url) {
    console.log("DEBUG: REQUEST - url: " + url);
    const headers = new Headers();
    headers.append("Content-Type", "application/json");
    const response = await fetch(url, { method: "GET", headers: headers });
    return response.json();
}

async function verifyLogin() {
    console.log("VERIFY LOGIN");
    const login = textFieldLogin.value;
    const url = Routing.generate('avaiable', { "login": login });

    const json = await jsonRequest(url);
    console.log("REQUEST LOGIN: " + json);
    appendLoginMsg(await json.avaiable);
    updateSendButtonState(await json.avaiable);
}

async function verifyEmail() {
    console.log("VERIFY MAIL");
    const email = textFieldEmail.value;
    const url = Routing.generate('avaiable', { "adresseEmail": email });
    
    const json = await jsonRequest(url);
    console.log("REQUEST EMAIL: " + await json);
    appendEmailMsg(await json.avaiable);
    updateSendButtonState(await json.avaiable);
}

async function appendLoginMsg(avaiable) {
    console.log("APPEND LOGIN - avaiable: " + avaiable);
    const oldMsg = document.getElementById("login-avaiable");
    if (oldMsg !== null) oldMsg.remove();
    
    let msg = document.createElement('p');
    msg.id = 'login-avaiable';
    if (avaiable === 0) msg.textContent="Ce login est libre.";
    else msg.textContent="Ce login est déjà pris !";
    
    const divLogin = document.getElementById("section-inscription-login");
    divLogin.appendChild(msg);
}

async function appendEmailMsg(avaiable) {
    console.log("APPEND MAIL - avaiable: " + avaiable);
    const oldMsg = document.getElementById("email-avaiable");
    if (oldMsg !== null) oldMsg.remove();

    let msg = document.createElement('p');
    msg.id = 'email-avaiable';
    if (avaiable === 0) msg.textContent="Cette adresse mail est libre.";
    else msg.textContent="Cette adresse mail est déjà prise !";

    const divEmail = document.getElementById("section-inscription-email");
    divEmail.appendChild(msg);
}

async function updateSendButtonState(enable) {
    console.log("ENABLE: " + enable);
    const buttonSend = document.getElementById("section-inscription-send");
    if (enable === 0) buttonSend.setAttribute("disabled","");
    else buttonSend.removeAttribute("disabled","");
    
}

textFieldLogin.addEventListener("change", verifyLogin);
textFieldEmail.addEventListener("change", verifyEmail);
