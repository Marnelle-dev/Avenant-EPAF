// exportHelpers.js
import XLSX from 'xlsx';
import jsPDF from 'jspdf';

// Fonction pour exporter en Excel
export function exportToExcel(data, filename) {
  const ws = XLSX.utils.json_to_sheet(data);
  const wb = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(wb, ws, 'Assurances');
  XLSX.writeFile(wb, `${filename}.xlsx`);
}

// Fonction pour exporter en PDF
export function exportToPDF(data, filename) {
  const doc = new jsPDF();
  const columns = ['NoPolice', 'NumeroCert','Nom', 'NomAssure','NIUAssure','updated_at'];

  const rows = data.map((assurance) => [assurance.NoPolice, assurance.NumeroCert, assurance.statut]);

  doc.autoTable({
    head: [columns],
    body: rows,
  });

  doc.save(`${filename}.pdf`);
}


