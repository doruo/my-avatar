const textFieldLogin= document.getElementById("CHANGE");
const textFieldEmail= document.getElementById("CHANGE");

async function verifyLogin(){
    // Extract login
    let element = document.getElementById('utilisateur_login');
    const login = element.value;
    const url = Routing.generate('isfree_login', {"login" : login});

    const response = requestVerify(url);
    console.log(response)
}

async function verifyEmail(){
    // Extract email
    let element = document.getElementById('utilisateur_adresseEmail');
    const email = element.value;
    const url = Routing.generate('isfree_email', {"adresseEmail" : email});

    const response = requestVerify(url);
    console.log(response)
}

async function requestVerify(url){
    const headers = new Headers();
    headers.append("Content-Type", "application/json");
    return await fetch(url, {method: "GET", headers: headers});
}

textFieldLogin.addEventListener("change", verifyLogin);
textFieldEmail.addEventListener("change", verifyEmail);
