async function loadUsers() {
  const container = document.getElementById('usersTable');
  container.innerHTML = 'Loading...';
  try {
    const res = await fetch('/iLoveVet/api/users/getUsers.php');
    const data = await res.json();
    if (!Array.isArray(data) || data.length === 0) {
      container.innerHTML = '<p>No users found.</p>';
      return;
    }

    let html = `
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Contact</th>
            <th>Address</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
    `;

    data.forEach(u => {
      html += `
        <tr>
          <td>${u.id}</td>
          <td>${u.fullName}</td>
          <td>${u.email}</td>
          <td>${u.role}</td>
          <td>${u.contact_number || '-'}</td>
          <td>${u.address || '-'}</td>
          <td>
            <button onclick="editUser(${u.id})">✏️</button>
            <button onclick="deleteUser(${u.id})">🗑️</button>
          </td>
        </tr>`;
    });

    html += '</tbody></table>';
    container.innerHTML = html;
  } catch (err) {
    console.error('Error loading users:', err);
    container.innerHTML = '<p>Error loading users.</p>';
  }
}

// ✅ Edit user
async function editUser(id) {
  try {
    const res = await fetch(`/iLoveVet/api/users/getUserById.php?id=${id}`);
    const user = await res.json();

    if (!user || user.error) {
      alert('User not found.');
      return;
    }

    openUserModal(true, user);
  } catch (err) {
    console.error('❌ Error loading user data:', err);
    alert('Failed to fetch user details.');
  }
}


async function deleteUser(id) {
  if (!confirm('Are you sure you want to delete this user?')) return;
  const res = await fetch(`/iLoveVet/api/users/deleteUser.php?id=${id}`, { method: 'DELETE' });
  const data = await res.json();
  if (data.success) {
    alert('User deleted successfully.');
    loadUsers();
  } else {
    alert(data.message || 'Error deleting user.');
  }
}

// ✅ Open modal for add/edit (with autofill)
function openUserModal(isEdit = false, user = null) {
  const modal = document.getElementById('userModal');
  const title = document.getElementById('modalTitle');
  const form = document.getElementById('userForm');

  form.reset(); // clear old data
  modal.style.display = 'flex';
  title.textContent = isEdit ? 'Edit User' : 'Add User';

  document.getElementById('userId').value = user ? user.id : '';

  if (isEdit && user) {
    // 🧩 Autofill all existing fields if data is available
    const map = {
      firstName: user.firstName || '',
      lastName: user.lastName || '',
      midInitial: user.midInitial || '',
      email: user.email || '',
      role: user.role || '',
      contact_number: user.contact_number || '',
      house_no: user.house_no || '',
      street: user.street || '',
      barangay: user.barangay || '',
      city: user.city || '',
      province: user.province || ''
    };

    Object.entries(map).forEach(([key, val]) => {
      const input = document.getElementById(key);
      if (input) input.value = val;
    });

    // Password field left blank intentionally (security)
    document.getElementById('password').value = '';
  }
}


function closeUserModal() {
  document.getElementById('userModal').style.display = 'none';
}

document.getElementById('userForm').addEventListener('submit', async e => {
  e.preventDefault();
  const id = document.getElementById('userId').value;

  const payload = {
    id,
    firstName: document.getElementById('firstName').value,
    lastName: document.getElementById('lastName').value,
    midInitial: document.getElementById('midInitial').value,
    email: document.getElementById('email').value,
    password: document.getElementById('password').value,
    role: document.getElementById('role').value,
    contact_number: document.getElementById('contact_number').value,
    house_no: document.getElementById('house_no').value,
    street: document.getElementById('street').value,
    barangay: document.getElementById('barangay').value,
    city: document.getElementById('city').value,
    province: document.getElementById('province').value
  };

  const endpoint = id ? '/iLoveVet/api/users/updateUser.php' : '/iLoveVet/api/users/addUser.php';
  const res = await fetch(endpoint, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  });

  const data = await res.json();
  if (data.success) {
    alert(id ? 'User updated successfully!' : 'User added successfully!');
    closeUserModal();
    loadUsers();
  } else {
    alert(data.message || 'Error saving user.');
  }
});

document.addEventListener('DOMContentLoaded', loadUsers);
