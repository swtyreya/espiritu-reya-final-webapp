async function loadPets() {
  const container = document.getElementById('petsTable');
  if (!container) {
    console.error("⚠️ 'petsTable' element not found.");
    return;
  }

  container.innerHTML = 'Loading...';

  try {
    const res = await fetch('/iLoveVet/api/pets/getPets.php');
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const data = await res.json();

    if (!Array.isArray(data) || data.length === 0) {
      container.innerHTML = '<p>No pets found.</p>';
      return;
    }

    let html = `
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Species</th>
            <th>Breed</th>
            <th>Sex</th>
            <th>Owner</th>
          </tr>
        </thead>
        <tbody>
    `;

    data.forEach(p => {
      html += `
        <tr>
          <td>${p.id}</td>
          <td>${p.pet_name || '(No Name)'}</td>
          <td>${p.species || '-'}</td>
          <td>${p.breed || '-'}</td>
          <td>${p.sex || '-'}</td>
          <td>${p.owner_name || '(No Owner)'}</td>
        </tr>
      `;
    });

    html += '</tbody></table>';
    container.innerHTML = html;

  } catch (err) {
    console.error('❌ Error loading pets:', err);
    container.innerHTML = '<p>Error loading pet records.</p>';
  }
}

document.addEventListener('DOMContentLoaded', loadPets);
