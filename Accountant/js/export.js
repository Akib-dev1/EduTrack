// Only the rows visible after filtering belong in the export.
function csvField(value) {
  let text = value.replace(/\s+/g, " ").trim();
  // Keep spreadsheet software from evaluating text as a formula.
  if (/^[=+@-]/.test(text)) text = "'" + text;
  return '"' + text.replaceAll('"', '""') + '"';
}

document.getElementById("export").onclick = function () {
  const month = document.getElementById("due-month");
  const lines = [];
  for (const row of document.querySelectorAll("table tr")) {
    if (row.hidden) continue;
    const fields = [];
    for (let i = 0; i < row.cells.length - 1; i++) {
      fields.push(row.cells[i].innerText);
    }
    if (month) {
      fields.unshift(lines.length ? month.defaultValue : "Billing month");
    } else if (!lines.length) {
      fields.push("Method", "Reference", "Collected by");
    } else {
      fields.push(row.dataset.method, row.dataset.reference, row.dataset.collector);
    }
    lines.push(fields.map(csvField).join(","));
  }
  const csv = new Blob(["\uFEFF" + lines.join("\r\n")], {type: "text/csv;charset=utf-8"});
  const link = document.createElement("a");
  link.href = URL.createObjectURL(csv);
  link.download = month ? "due-fees-" + month.defaultValue + ".csv" : "payment-history.csv";
  link.click();
  URL.revokeObjectURL(link.href);
};

document.getElementById("print").onclick = function () {
  window.print();
};
