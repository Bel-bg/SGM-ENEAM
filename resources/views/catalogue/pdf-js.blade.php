<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

<script>
    pdfjsLib.GlobalWorkerOptions.workerSrc =
        "https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js";

    let urlPdfLocal = null;

    async function dessinerCouverture(sourcePdf, canvas) {
        try {
            const loadingTask = pdfjsLib.getDocument(sourcePdf);
            const pdf = await loadingTask.promise;
            const page = await pdf.getPage(1);

            const conteneur = canvas.parentElement;
            const largeur = conteneur.clientWidth || 192;

            const viewportInitial = page.getViewport({ scale: 1 });
            const scale = largeur / viewportInitial.width;
            const viewport = page.getViewport({ scale });

            canvas.width = Math.floor(viewport.width);
            canvas.height = Math.floor(viewport.height);

            const contexte = canvas.getContext("2d");

            await page.render({
                canvasContext: contexte,
                viewport: viewport,
            }).promise;
        } catch (erreur) {
            console.warn("Impossible de charger la couverture PDF :", sourcePdf, erreur);

            const ctx = canvas.getContext("2d");
            canvas.width = 192;
            canvas.height = 256;

            ctx.fillStyle = "#f9fafb";
            ctx.fillRect(0, 0, 192, 256);

            ctx.fillStyle = "#2342ae";
            ctx.fillRect(0, 42, 192, 6);

            ctx.fillStyle = "#242d3a";
            ctx.font = "bold 14px sans-serif";
            ctx.fillText("MÉMOIRE ENEAM", 24, 92);

            ctx.fillStyle = "#64738a";
            ctx.font = "11px sans-serif";
            ctx.fillText("Aperçu PDF", 24, 128);
        }
    }

    document.addEventListener("DOMContentLoaded", () => {
        document.querySelectorAll(".pdf-couverture").forEach((canvas) => {
            if (canvas.dataset.pdf) {
                dessinerCouverture(canvas.dataset.pdf, canvas);
            }
        });

        const inputPdfLocal = document.getElementById("input-pdf-local");
        if (inputPdfLocal) {
            inputPdfLocal.addEventListener("change", function (e) {
                const fichier = e.target.files[0];
                if (!fichier || fichier.type !== "application/pdf") {
                    alert("Veuillez sélectionner un fichier PDF valide.");
                    return;
                }

                if (urlPdfLocal) {
                    URL.revokeObjectURL(urlPdfLocal);
                }

                urlPdfLocal = URL.createObjectURL(fichier);
                const lecteur = new FileReader();

                lecteur.onload = async function () {
                    const donneesPdf = new Uint8Array(this.result);
                    const canvasElements = document.querySelectorAll(".pdf-couverture");

                    for (const canvas of canvasElements) {
                        await dessinerCouverture({ data: donneesPdf.slice() }, canvas);
                        const lien = canvas.closest("a");
                        if (lien) lien.href = urlPdfLocal;
                    }
                };

                lecteur.readAsArrayBuffer(fichier);
            });
        }
    });
</script>
