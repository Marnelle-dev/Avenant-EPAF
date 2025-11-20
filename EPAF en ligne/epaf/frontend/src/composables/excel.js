const exportExcel = () => {
  const XLSX = xlsx;
  const workbook = XLSX.utils.book_new();
  const worksheet = XLSX.utils.json_to_sheet(framework.value);
  XLSX.utils.book_append_sheet(workbook, worksheet, "framework");
  XLSX.writeFile(workbook, "framework.xlsx");
};