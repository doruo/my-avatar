/**
 *
 * @param {Event} event
 */
async function deleteAccount(event){
    //event.preventDefault()
    const headers = new Headers();
    headers.append("Content-Type", "application/json");

    if (confirm("Supprimer le compte")) {

        const element = event.target;
        let login = element.dataset.loginUser;

        const url = Routing.generate('user_delete', {"login": login});
        const response = await fetch(url, {method: "DELETE", headers: headers});
        console.log(url)

        const deletedLoggedInUser = response.status === 230;
        const success = deletedLoggedInUser || response.status === 200;



        if (success) {
            console.log("User deleted.");
            if (deletedLoggedInUser)
                location.href = '/my_avatar/public/';
            else {
                location.href = '/my_avatar/public/gestionUtilisateurs';
            }
        } else {
            console.log("Error : User not deleted.");
        }
    }
}

const buttons = document.getElementsByClassName("deleteAccount");

for (const button of buttons) {
    button.addEventListener("click", deleteAccount);
}
