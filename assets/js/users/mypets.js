// ===============================
// 🐾 Load User Pets
// ===============================
async function loadUserPets() {
  const container = document.getElementById('petsTable');
  container.innerHTML = 'Loading...';

  try {
    const res = await fetch('/iLoveVet/api/pets/getUserPets.php');
    const data = await res.json();

    if (!Array.isArray(data) || data.length === 0) {
      container.innerHTML = '<p>No pets found. Add your first pet!</p>';
      return;
    }

    let html = `
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Pet Name</th>
            <th>Species</th>
            <th>Breed</th>
            <th>Birth Date</th>
            <th>Sex</th>
            <th>Notes</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
    `;

    data.forEach(p => {
      html += `
        <tr>
          <td>${p.id}</td>
          <td>${p.pet_name || '-'}</td>
          <td>${p.species || '-'}</td>
          <td>${p.breed || '-'}</td>
          <td>${p.birth_date || '-'}</td>
          <td>${p.sex || '-'}</td>
          <td>${p.notes || '-'}</td>
          <td>
            <button onclick="editPet(${p.id})">✏️</button>
            <button onclick="deletePet(${p.id})">🗑️</button>
          </td>
        </tr>`;
    });

    html += '</tbody></table>';
    container.innerHTML = html;
  } catch (err) {
    console.error('❌ Error loading pets:', err);
    container.innerHTML = 'Failed to load pet data.';
  }
}

// ===============================
// ➕ Add / Edit Modal
// ===============================
function openPetModal(isEdit = false, pet = null) {
  const modal = document.getElementById('petModal');
  const title = document.getElementById('modalTitle');
  modal.style.display = 'flex';
  document.getElementById('petForm').reset();
  document.getElementById('pet_id').value = '';

  if (isEdit && pet) {
    title.textContent = 'Edit Pet';
    document.getElementById('pet_id').value = pet.id;
    document.getElementById('pet_name').value = pet.pet_name;
    document.getElementById('species').value = pet.species;
    document.getElementById('breed').value = pet.breed;
    document.getElementById('birth_date').value = pet.birth_date || '';
    document.getElementById('sex').value = pet.sex || '';
    document.getElementById('notes').value = pet.notes || '';
  } else {
    title.textContent = 'Add Pet';
  }
}

function closePetModal() {
  document.getElementById('petModal').style.display = 'none';
}

// ===============================
// ✏️ Edit Pet
// ===============================
async function editPet(id) {
  try {
    const res = await fetch(`/iLoveVet/api/pets/getOne.php?id=${id}`);
    const pet = await res.json();
    if (!pet || pet.error) return alert('Pet not found.');
    openPetModal(true, pet);
  } catch (err) {
    console.error('❌ Error fetching pet details:', err);
  }
}

// ===============================
// 🗑️ Delete Pet
// ===============================
async function deletePet(id) {
  if (!confirm('Are you sure you want to delete this pet?')) return;

  try {
    const res = await fetch('/iLoveVet/api/pets/deleteUserPet.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id })
    });

    const result = await res.json();
    if (result.success) {
      alert('Pet deleted successfully.');
      loadUserPets();
    } else {
      alert(result.message || 'Delete failed.');
    }
  } catch (err) {
    console.error('❌ Delete error:', err);
  }
}

// ===============================
// 💾 Save Pet (Add/Edit)
// ===============================
document.getElementById('petForm').addEventListener('submit', async e => {
  e.preventDefault();

  const payload = {
    id: document.getElementById('pet_id').value,
    pet_name: document.getElementById('pet_name').value.trim(),
    species: document.getElementById('species').value.trim(),
    breed: document.getElementById('breed').value.trim(),
    birth_date: document.getElementById('birth_date').value,
    sex: document.getElementById('sex').value,
    notes: document.getElementById('notes').value.trim()
  };

  const endpoint = payload.id
    ? '/iLoveVet/api/pets/updateUserPet.php'
    : '/iLoveVet/api/pets/addUserPet.php';

  try {
    const res = await fetch(endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });

    const result = await res.json();
    if (result.success) {
      alert(payload.id ? 'Pet updated successfully!' : 'Pet added successfully!');
      closePetModal();
      loadUserPets();
    } else {
      alert(result.message || 'Error saving pet.');
    }
  } catch (err) {
    console.error('❌ Save error:', err);
  }
});

// Initialize
document.addEventListener('DOMContentLoaded', loadUserPets);
