const radioPublic = document.getElementById("radio-public");
const radioPrivate = document.getElementById("radio-private");

/**
 * @param {Event} event
 */
async function updatePicturePrivacy(event, isMasked){
    if (confirm("Voulez-vous vraiment modifier la visibilité de votre image ?")) {
        const headers = new Headers();
        headers.append("Content-Type", "application/json");
        try {
            const url = Routing.generate('post_self_picture_privacy', {"ismasked": isMasked});
            const response = await fetch(url, {method: "POST", headers: headers});
        } catch (e){
            console.error(e);
        }
    }
}

radioPublic.addEventListener("click", (event) => { updatePicturePrivacy(event,"0");  });
radioPrivate.addEventListener("click", (event) => { updatePicturePrivacy(event,"1");  });

