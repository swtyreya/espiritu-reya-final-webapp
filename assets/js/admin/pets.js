async function loadPets() {
  const container = document.getElementById('petsTable');
  container.innerHTML = 'Loading...';
  try {
    const res = await fetch('/iLoveVet/api/pets/getPets.php');
    const data = await res.json();
    if (!data.length) {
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
            <th>Action</th>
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
          <td>
            <button onclick="editPet(${p.id})">✏️</button>
            <button onclick="deletePet(${p.id})">🗑️</button>
          </td>
        </tr>
      `;
    });

    html += '</tbody></table>';
    container.innerHTML = html;
  } catch (err) {
    container.innerHTML = 'Error loading pets.';
    console.error(err);
  }
}

// 🟢 Open modal for edit or add
function openPetModal(isEdit = false, pet = null) {
  const modal = document.getElementById('petModal');
  const title = document.getElementById('modalTitle');
  modal.style.display = 'flex';
  title.textContent = isEdit ? 'Edit Pet Record' : 'Add New Pet';
  document.getElementById('petForm').reset();
  document.getElementById('petId').value = pet ? pet.id : '';

  if (pet) {
    document.getElementById('pet_name').value = pet.pet_name || '';
    document.getElementById('species').value = pet.species || '';
    document.getElementById('breed').value = pet.breed || '';
    document.getElementById('sex').value = pet.sex || 'Male';
  }
}

// 🔴 Close modal
function closePetModal() {
  document.getElementById('petModal').style.display = 'none';
}

// ✏️ Edit Pet
async function editPet(id) {
  try {
    const res = await fetch(`/iLoveVet/api/pets/getOne.php?id=${id}`);
    const pet = await res.json();
    openPetModal(true, pet);
  } catch (err) {
    console.error('Error fetching pet details:', err);
    alert('Error fetching pet details.');
  }
}

// 🗑️ Delete Pet
async function deletePet(id) {
  if (!confirm('Are you sure you want to delete this pet?')) return;
  try {
    const res = await fetch(`/iLoveVet/api/pets/deletePet.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id })
    });
    const result = await res.json();

    if (result.success || result.ok) {
      alert('Pet deleted successfully!');
      loadPets();
    } else {
      alert('Delete failed: ' + (result.message || 'Unknown error.'));
    }
  } catch (err) {
    console.error('Delete error:', err);
    alert('Error deleting pet.');
  }
}

// 💾 Handle Add/Edit Submit
document.getElementById('petForm').addEventListener('submit', async e => {
  e.preventDefault();
  const id = document.getElementById('petId').value;
  const payload = {
    id,
    pet_name: document.getElementById('pet_name').value.trim(),
    species: document.getElementById('species').value.trim(),
    breed: document.getElementById('breed').value.trim(),
    sex: document.getElementById('sex').value
  };

  const endpoint = id
    ? '/iLoveVet/api/pets/updatePet.php'
    : '/iLoveVet/api/pets/addPet.php';

  try {
    const res = await fetch(endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const result = await res.json();

    if (result.success || result.ok) {
      alert(id ? 'Pet updated successfully!' : 'Pet added successfully!');
      closePetModal();
      loadPets();
    } else {
      alert(result.message || 'Error saving pet record.');
    }
  } catch (err) {
    console.error('Form submit error:', err);
    alert('Error submitting form.');
  }
});

document.addEventListener('DOMContentLoaded', loadPets);
