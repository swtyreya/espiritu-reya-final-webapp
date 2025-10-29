// ===============================
// 👤 Update User Profile
// ===============================
document.getElementById('profileForm').addEventListener('submit', async e => {
  e.preventDefault();

  const payload = {
    first_name: document.getElementById('first_name').value.trim(),
    mid_initial: document.getElementById('mid_initial').value.trim(),
    last_name: document.getElementById('last_name').value.trim(),
    email: document.getElementById('email').value.trim(),
    contact_number: document.getElementById('contact_number').value.trim(),
    house_no: document.getElementById('house_no').value.trim(),
    street: document.getElementById('street').value.trim(),
    barangay: document.getElementById('barangay').value.trim(),
    city: document.getElementById('city').value.trim(),
    province: document.getElementById('province').value.trim(),
    password: document.getElementById('password').value.trim()
  };

  try {
    const res = await fetch('/iLoveVet/api/users/updateProfile.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });

    const result = await res.json();
    if (result.success) {
      alert('✅ Profile updated successfully!');
      location.reload();
    } else {
      alert(result.message || 'Failed to update profile.');
    }
  } catch (err) {
    console.error('❌ Update profile error:', err);
    alert('Error updating profile.');
  }
});

function resetForm() {
  document.getElementById('profileForm').reset();
}
