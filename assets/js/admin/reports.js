document.addEventListener('DOMContentLoaded', () => {
  const logsContainer = document.getElementById('logsTable');
  logsContainer.innerHTML = 'Loading activity logs...';

  fetch('/iLoveVet/api/reports/getLogs.php')
    .then(res => res.json())
    .then(data => {
      if (!Array.isArray(data) || data.length === 0) {
        logsContainer.innerHTML = '<p>No logs found.</p>';
        return;
      }

      let html = `
        <table class="table">
          <thead>
            <tr>
              <th>ID</th>
              <th>User</th>
              <th>Role</th>
              <th>Action</th>
              <th>Timestamp</th>
            </tr>
          </thead>
          <tbody>
      `;

      data.forEach(log => {
        html += `
          <tr>
            <td>${log.log_id}</td>
            <td>${log.user_name}</td>
            <td>${log.role}</td>
            <td>${log.action}</td>
            <td>${log.timestamp}</td>
          </tr>
        `;
      });

      html += '</tbody></table>';
      logsContainer.innerHTML = html;
    })
    .catch(err => {
      console.error('Error loading logs:', err);
      logsContainer.innerHTML = '<p>❌ Failed to load logs.</p>';
    });
});
