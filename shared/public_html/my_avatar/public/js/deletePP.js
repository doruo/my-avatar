async function deletePP(event){
    event.preventDefault()
    const headers = new Headers();
    headers.append("Content-Type", "application/json")

    // if yes, then request to log out then to delete the user
    if (confirm("Supprimer votre Image de profil")) {

        // sending login to allow controller to delete user
        let element = document.getElementById('deletePP')

        const url = Routing.generate('user_delete_pp')
        const response = await fetch(url, {method: "DELETE", headers: headers})

        if (response.status === 200) {
            location.href = Routing.generate('user_page')

        } else {
            console.log(response.url);
            console.log("Error : User not deleted.")
        }
    }

}

const button_delete_PP = document.getElementById("deletePP");

button_delete_PP.addEventListener("click", deletePP);

