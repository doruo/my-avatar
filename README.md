# My Avatar



## Getting started

To make it easy for you to get started with GitLab, here's a list of recommended next steps.

Already a pro? Just edit this README.md and make it your own. Want to make it easy? [Use the template at the bottom](#editing-this-readme)!

## Add your files

- [ ] [Create](https://docs.gitlab.com/ee/user/project/repository/web_editor.html#create-a-file) or [upload](https://docs.gitlab.com/ee/user/project/repository/web_editor.html#upload-a-file) files
- [ ] [Add files using the command line](https://docs.gitlab.com/topics/git/add_files/#add-files-to-a-git-repository) or push an existing Git repository with the following command:

```
cd existing_repo
git remote add origin https://gitlabinfo.iutmontp.univ-montp2.fr/ferhanih-hayem-bodiguely-benhalimam/my-avatar.git
git branch -M main
git push -uf origin main
```

## Integrate with your tools

- [ ] [Set up project integrations](https://gitlabinfo.iutmontp.univ-montp2.fr/ferhanih-hayem-bodiguely-benhalimam/my-avatar/-/settings/integrations)

## Collaborate with your team

- [ ] [Invite team members and collaborators](https://docs.gitlab.com/ee/user/project/members/)
- [ ] [Create a new merge request](https://docs.gitlab.com/ee/user/project/merge_requests/creating_merge_requests.html)
- [ ] [Automatically close issues from merge requests](https://docs.gitlab.com/ee/user/project/issues/managing_issues.html#closing-issues-automatically)
- [ ] [Enable merge request approvals](https://docs.gitlab.com/ee/user/project/merge_requests/approvals/)
- [ ] [Set auto-merge](https://docs.gitlab.com/user/project/merge_requests/auto_merge/)

## Test and Deploy

Use the built-in continuous integration in GitLab.

- [ ] [Get started with GitLab CI/CD](https://docs.gitlab.com/ee/ci/quick_start/)
- [ ] [Analyze your code for known vulnerabilities with Static Application Security Testing (SAST)](https://docs.gitlab.com/ee/user/application_security/sast/)
- [ ] [Deploy to Kubernetes, Amazon EC2, or Amazon ECS using Auto Deploy](https://docs.gitlab.com/ee/topics/autodevops/requirements.html)
- [ ] [Use pull-based deployments for improved Kubernetes management](https://docs.gitlab.com/ee/user/clusters/agent/)
- [ ] [Set up protected environments](https://docs.gitlab.com/ee/ci/environments/protected_environments.html)

***

# Editing this README

When you're ready to make this README your own, just edit this file and use the handy template below (or feel free to structure it however you want - this is just a starting point!). Thanks to [makeareadme.com](https://www.makeareadme.com/) for this template.

## Suggestions for a good README

Every project is different, so consider which of these sections apply to yours. The sections used in the template are suggestions for most open source projects. Also keep in mind that while a README can be too long and detailed, too long is better than too short. If you think your README is too long, consider utilizing another form of documentation rather than cutting out information.

## Name
Choose a self-explaining name for your project.

## Description
Let people know what your project can do specifically. Provide context and add a link to any reference visitors might be unfamiliar with. A list of Features or a Background subsection can also be added here. If there are alternatives to your project, this is a good place to list differentiating factors.

## Badges
On some READMEs, you may see small images that convey metadata, such as whether or not all the tests are passing for the project. You can use Shields to add some to your README. Many services also have instructions for adding a badge.

## Visuals
Depending on what you are making, it can be a good idea to include screenshots or even a video (you'll frequently see GIFs rather than actual videos). Tools like ttygif can help, but check out Asciinema for a more sophisticated method.

## Installation
Within a particular ecosystem, there may be a common way of installing things, such as using Yarn, NuGet, or Homebrew. However, consider the possibility that whoever is reading your README is a novice and would like more guidance. Listing specific steps helps remove ambiguity and gets people to using your project as quickly as possible. If it only runs in a specific context like a particular programming language version or operating system or has dependencies that have to be installed manually, also add a Requirements subsection.

## Usage
Use examples liberally, and show the expected output if you can. It's helpful to have inline the smallest example of usage that you can demonstrate, while providing links to more sophisticated examples if they are too long to reasonably include in the README.

## Support
Tell people where they can go to for help. It can be any combination of an issue tracker, a chat room, an email address, etc.

## Roadmap
If you have ideas for releases in the future, it is a good idea to list them in the README.

## Contributing
State if you are open to contributions and what your requirements are for accepting them.

For people who want to make changes to your project, it's helpful to have some documentation on how to get started. Perhaps there is a script that they should run or some environment variables that they need to set. Make these steps explicit. These instructions could also be useful to your future self.

You can also document commands to lint the code or run tests. These steps help to ensure high code quality and reduce the likelihood that the changes inadvertently break something. Having instructions for running tests is especially helpful if it requires external setup, such as starting a Selenium server for testing in a browser.

## Authors and acknowledgment
Show your appreciation to those who have contributed to the project.

## License
For open source projects, say how it is licensed.

## Project status
If you have run out of energy or time for your project, put a note at the top of the README saying that development has slowed down or stopped completely. Someone may choose to fork your project or volunteer to step in as a maintainer or owner, allowing your project to keep going. You can also make an explicit request for maintainers.

## Manuel d'utilisation

** Mode maintenance **
- Pour activer le mode maintenance, il faut changer la variable **MAINTENANCEE_MODE** à 1, pour désactiver il faudra la mettre à 0.

**Création d'un utilisateur depuis la console : **
- php bin/console create-user "login" "mdp" "mail" "role(user/admin)"

**Suppression d'un utilisateur depuis la console : **
- php bin/console delete-user "login"

**Comment fonctionne le site ?**

- On y accède en local depuis "localhost/my_avatar/public"
- En appuyant sur "Inscription", on arrive sur un formulaire qui te permet de créer un utilisateur en fournissant les informations indiquées (login, mdp, image et mail).
- En appuyant sur "Connexion", on arrive sur le formulaire de connexion qui permet à l'utilisateur de se connecter.

**Lorsqu'on est connecté =>**

**Pour tout les utilisateurs :** 

- En appuyant sur "profile", on arrive sur la page personnel de l'utilisateur, ou il peut modifier et supprimer l'image, mettre à jour et supprimer son compte, ainsi qu'une checkbox pour masquer ou non ta photo de profil.

**Pour administrateur :**

- En appuyant sur "page admin", on arrive sur la page de gestion des utilisateurs, ou l'on peut supprimer tout les utilisateurs (à part les adminitrateurs), en appuyant sur "supprimer" à coté de l'utilisateur.

## Les routes 

- 

## Investissement

- Hicham : supprimer utilisateur depuis page perso, commande supprimer utilisateur (DeleteUserCommand et plainPasswordDTO) et créer utilisateur (CreateUserCommand), mode maintenance (MaintenanceEventListener) => 25%
- Matteo : Gestion des images, modifier un utilisateur, inscription et connexion utilisateur, services et interface (utilisateur manager interface, utilisateur manager, picture service, picture service interface) => 25%
- Marc : connexion et inscription utilisateur, structure page perso (route, template etc), vérification en direct avec AJAX (login et mail), services et interfaces (utilisateur manager, message flash helper, AuthentificationEventListner)
 => 25%
- Yann : Setup docker et symphony, Page admin => 25%

##Précisions supplémentaires
- Le mode maintenance doit être tester en local.
- Lorsque le mode maintenance est activé en dev, il y a plusieurs requêtes GET qui sont envoyés en boucle, c'est normal à cause de la toolbar de symphony, le problème n'est pas présent lorsque l'on est sur prod.