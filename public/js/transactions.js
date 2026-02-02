function generatePDF() {
    // Créer une nouvelle instance de jsPDF
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    
    // Titre du document
    const title = 'Historique des transactions';
    const date = new Date().toLocaleDateString('fr-FR');
    
    // Ajouter le titre et la date
    doc.setFontSize(18);
    doc.text(title, 14, 20);
    doc.setFontSize(11);
    doc.text(`Généré le: ${date}`, 14, 30);
    
    // Récupérer les données du tableau
    const table = document.querySelector('table');
    const rows = table.querySelectorAll('tbody tr');
    
    // Préparer les données pour le PDF
    const data = [];
    const headers = [
        'Date', 'Type', 'Référence', 'Description', 'Montant', 'Statut'
    ];
    
    // Ajouter les données des lignes
    rows.forEach(row => {
        const cols = row.querySelectorAll('td');
        const rowData = [];
        
        // Parcourir les colonnes (sauf la dernière qui contient les boutons d'action)
        for (let i = 0; i < cols.length; i++) {
            // Pour la colonne du montant, on prend le texte brut sans le contenu des balises
            if (i === 4) {
                rowData.push(cols[i].textContent.trim());
            } else {
                rowData.push(cols[i].textContent.trim());
            }
        }
        
        data.push(rowData);
    });
    
    // Ajouter le tableau au PDF
    doc.autoTable({
        head: [headers],
        body: data,
        startY: 40,
        styles: {
            fontSize: 8,
            cellPadding: 2,
            overflow: 'linebreak',
            lineWidth: 0.1
        },
        headStyles: {
            fillColor: [41, 128, 185],
            textColor: 255,
            fontStyle: 'bold'
        },
        alternateRowStyles: {
            fillColor: [245, 245, 245]
        },
        columnStyles: {
            0: { cellWidth: 25 }, // Date
            1: { cellWidth: 25 }, // Type
            2: { cellWidth: 30 }, // Référence
            3: { cellWidth: 60 }, // Description
            4: { cellWidth: 25 }, // Montant
            5: { cellWidth: 25 }  // Statut
        },
        margin: { top: 40 }
    });
    
    // Enregistrer le PDF
    doc.save(`historique-transactions-${date.replace(/\//g, '-')}.pdf`);
}
