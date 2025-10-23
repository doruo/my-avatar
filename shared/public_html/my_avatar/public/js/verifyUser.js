const textFieldLogin= document.getElementById("utilisateur_login");
const textFieldEmail= document.getElementById("utilisateur_adresseEmail");

async function verifyLogin(){
    console.log("TEST LOGIN");
    // Extract login
    const login = textFieldLogin.value;
    const url = Routing.generate('isfree_login', {"login" : login});

    const response = await requestVerify(url);
    console.log(response.json())
}

async function verifyEmail(){
    console.log("TEST EMAIL");
    // Extract email
    const email = textFieldEmail.value;
    const url = Routing.generate('isfree_email', {"adresseEmail" : email});

    const response = await requestVerify(url);
    console.log(response.json())
}

async function requestVerify(url){
    const headers = new Headers();
    headers.append("Content-Type", "application/json");
    return fetch(url, {method: "GET", headers: headers});
}

textFieldLogin.addEventListener("change", verifyLogin);
textFieldEmail.addEventListener("change", verifyEmail);
