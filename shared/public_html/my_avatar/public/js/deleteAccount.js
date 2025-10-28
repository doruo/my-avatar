/**
 *
 * @param {Event} event
 */
async function deleteAccount(event){
    //event.preventDefault()
    const headers = new Headers();
    headers.append("Content-Type", "application/json");

    // if yes, then request to log out then to delete the user
    if (confirm("Voulez-vous vraiment supprimer votre compte ?")) {

        const element = event.target;
        let login = element.dataset.loginUser;

        const url = Routing.generate('user_delete', {"login": login});
        const response = await fetch(url, {method: "DELETE", headers: headers});

        const success = response.status === 200;

        if (success) {
            location.reload()
            console.log("User deleted.");
        } else {
            console.log("Error : User not deleted.");
        }
    }
}

const buttons = document.getElementsByClassName("deleteAccount");

for (const button of buttons) {
    button.addEventListener("click", deleteAccount);
}
