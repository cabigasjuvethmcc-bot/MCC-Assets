// Simple client-side filter/sort helpers
function filterTable(inputId, tableId) {
  const q = document.getElementById(inputId).value.toLowerCase();
  const rows = document.querySelectorAll(`#${tableId} tbody tr`);
  rows.forEach(r => {
    const text = r.innerText.toLowerCase();
    r.style.display = text.includes(q) ? '' : 'none';
  });
}

function sortTable(tableId, colIndex) {
  const table = document.getElementById(tableId);
  const tbody = table.tBodies[0];
  const rows = Array.from(tbody.rows);
  const asc = table.getAttribute('data-sort-asc') !== 'true';
  rows.sort((a,b) => a.cells[colIndex].innerText.localeCompare(b.cells[colIndex].innerText));
  if (!asc) rows.reverse();
  rows.forEach(r => tbody.appendChild(r));
  table.setAttribute('data-sort-asc', asc);
}

// Confirm helpers
function confirmAction(msg) { return confirm(msg); }
