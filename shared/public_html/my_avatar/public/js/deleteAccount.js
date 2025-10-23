async function deleteAccount(event){
    event.preventDefault()
    const headers = new Headers();
    headers.append("Content-Type", "application/json")

    // if yes, then request to log out then to delete the user
    if (confirm("Voulez-vous vraiment supprimer votre compte ?")) {

        // sending login to allow controller to delete user
        let element = document.getElementById('deleteAccount')
        let login = element.dataset.loginUser;
        console.log(login)

        const url = Routing.generate('user_delete', {"login" : login})
        const response = await fetch(url, {method: "DELETE", headers: headers})

        if (response.status === 200) {
            console.log("User deleted.")
            console.log("logout success")
            location.href = '/my_avatar/public/'

        } else {
            console.log(response.url);
            console.log("Error : User not deleted.")
        }
    }

}

const button = document.getElementById("deleteAccount");

button.addEventListener("click", deleteAccount);

