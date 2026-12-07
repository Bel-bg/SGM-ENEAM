export function enregistrerImportMemoire(Alpine) {
    Alpine.data('memoireImport', () => ({
        source: '',
        selectionActive: false,
        nombreSelectionne: 0,
        filiere: '',
        annee: '',
        enCours: false,
        progressionVisible: false,
        total: 0,
        traites: 0,
        ajoutes: 0,
        nombreErreurs: 0,
        erreurs: [],
        message: '',
        selectionner(source) {
            const autreSource = source === 'fichiers' ? 'dossier' : 'fichiers';
            this.$refs[autreSource].value = '';
            this.source = source;
            const fichiers = Array.from(this.$refs[source].files || []);
            this.selectionActive = fichiers.length > 0;
            this.nombreSelectionne = fichiers.filter((fichier) => fichier.name.toLowerCase().endsWith('.pdf')).length;
            this.progressionVisible = false;
            this.erreurs = [];
            this.nombreErreurs = 0;
            this.message = '';
        },
        ajouterErreur(message) {
            this.nombreErreurs += 1;
            if (this.erreurs.length < 20) this.erreurs.push(message);
        },
        async envoyer() {
            const champ = this.source ? this.$refs[this.source] : null;
            const selection = champ ? Array.from(champ.files || []) : [];
            if (this.enCours || selection.length === 0) return;

            const pdfs = selection.filter((fichier) => fichier.name.toLowerCase().endsWith('.pdf'));
            const tropVolumineux = pdfs.filter((fichier) => fichier.size > 20 * 1024 * 1024);
            const aImporter = pdfs.filter((fichier) => fichier.size <= 20 * 1024 * 1024);

            this.enCours = true;
            this.progressionVisible = true;
            this.total = selection.length;
            this.traites = 0;
            this.ajoutes = 0;
            this.nombreErreurs = 0;
            this.erreurs = [];
            this.message = 'Préparation de l’import…';

            selection.filter((fichier) => !fichier.name.toLowerCase().endsWith('.pdf')).forEach((fichier) => {
                this.ajouterErreur(`${fichier.name} : fichier ignoré, seuls les PDF sont acceptés.`);
                this.traites += 1;
            });
            tropVolumineux.forEach((fichier) => {
                this.ajouterErreur(`${fichier.name} : le fichier dépasse la limite de 20 Mo.`);
                this.traites += 1;
            });

            let prochain = 0;
            const importerUnPdf = async () => {
                while (prochain < aImporter.length) {
                    const index = prochain;
                    prochain += 1;
                    const fichier = aImporter[index];
                    const donnees = new FormData();
                    donnees.append('_token', this.$refs.csrf.value);
                    donnees.append('fichier', fichier);
                    donnees.append('filiere_id', this.filiere);
                    if (this.annee) donnees.append('annee_academique_id', this.annee);

                    try {
                        const reponse = await fetch(this.$refs.form.action, {
                            method: 'POST',
                            headers: {
                                Accept: 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: donnees,
                        });
                        const texte = await reponse.text();
                        let resultat = {};
                        if (texte !== '') {
                            try {
                                resultat = JSON.parse(texte);
                            } catch {
                                throw new Error(`Réponse invalide du serveur (HTTP ${reponse.status}).`);
                            }
                        }

                        if (!reponse.ok) {
                            const erreursValidation = Object.values(resultat.errors || {}).flat().join(' ');
                            throw new Error(erreursValidation || resultat.message || `Erreur HTTP ${reponse.status}.`);
                        }

                        this.ajoutes += 1;
                    } catch (erreur) {
                        const messageErreur = erreur instanceof Error ? erreur.message : 'Échec de l’envoi.';
                        this.ajouterErreur(`${fichier.name} : ${messageErreur}`);
                    } finally {
                        this.traites += 1;
                        this.message = `${this.traites} fichier(s) traité(s) sur ${this.total}.`;
                    }
                }
            };

            await Promise.all(Array.from({ length: Math.min(3, aImporter.length) }, () => importerUnPdf()));
            this.enCours = false;
            this.message = `${this.ajoutes} mémoire(s) ajoutés à la liste de préparation sur ${this.total} fichier(s) sélectionné(s).`;
            this.$refs.fichiers.value = '';
            this.$refs.dossier.value = '';
            this.source = '';
            this.selectionActive = false;
            this.nombreSelectionne = 0;
        },
    }));
}
