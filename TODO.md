# TODO: Implémenter la fonctionnalité "Problème" pour afficher les problèmes signalés sur une autre page

- [ ] Créer un nouveau div `id="problemsPage"` avec `style="display: none;"` après `evenementsPage`
- [ ] Déplacer la section des problèmes (de `<!-- PROBLÈMES SIGNALÉS -->` à `</section>`) de `dashboardPage` vers `problemsPage`
- [ ] Ajouter une section hero à `problemsPage` pour la cohérence (titre "Gestion des Problèmes" et sous-titre descriptif)
- [ ] Modifier la fonction `showProblems()` pour masquer `dashboardPage` et `evenementsPage`, afficher `problemsPage`, mettre à jour le titre et le sous-titre, et activer le lien sidebar
- [ ] Tester la navigation pour s'assurer que la page des problèmes s'affiche correctement
- [ ] Vérifier s'il y a d'autres fonctions ou références à mettre à jour
