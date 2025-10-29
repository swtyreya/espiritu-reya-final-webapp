// =====================
// 📅 Upcoming Appointments
// =====================
async function fetchAppointmentsNext7() {
  const container = document.getElementById('appointmentsList');
  container.innerHTML = 'Loading...';

  try {
    const res = await fetch('/iLoveVet/api/appointments/getAppointmentsNext7.php');
    const data = await res.json();

    if (!Array.isArray(data) || data.length === 0) {
      container.innerHTML = '<p>No upcoming appointments in the next 7 days.</p>';
      return;
    }

    let html = '<ul class="appt-list">';
    data.forEach(a => {
      html += `
        <li>
          <strong>${a.pet_name || 'Unnamed Pet'}</strong> 
          with <em>${a.vet_name || 'Unassigned Vet'}</em><br>
          <small>${a.appointment_date} at ${a.appointment_time || 'N/A'}</small><br>
          <span>Status: ${a.status}</span>
        </li>`;
    });
    html += '</ul>';
    container.innerHTML = html;

  } catch (err) {
    console.error('❌ Error fetching appointments:', err);
    container.innerHTML = '<p>Failed to load upcoming appointments.</p>';
  }
}

// =====================
// 📈 Appointment Trends
// =====================
async function drawAppointmentTrends(ctx) {
  try {
    const res = await fetch('/iLoveVet/api/appointments/getTrends.php');
    const data = await res.json();

    if (!data.labels || !data.counts) {
      console.warn('No trend data found');
      return;
    }

    data.counts = data.counts.map(Number);

    new Chart(ctx, {
      type: 'line',
      data: {
        labels: data.labels,
        datasets: [{
          label: 'Appointments per Month',
          data: data.counts,
          borderColor: '#28a745',
          backgroundColor: 'rgba(40, 167, 69, 0.2)',
          borderWidth: 2,
          pointBackgroundColor: '#28a745',
          pointRadius: 6,
          pointHoverRadius: 8,
          tension: 0.3,
          fill: true
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            display: true,
            position: 'bottom'
          },
          tooltip: {
            enabled: true,
            callbacks: {
              label: function(context) {
                const value = context.parsed.y;
                return `${value} appointment${value !== 1 ? 's' : ''}`;
              }
            }
          },
          // ✅ Optional: shows number labels above points
          datalabels: {
            color: '#000',
            anchor: 'end',
            align: 'top',
            formatter: (value) => value
          }
        },
        scales: {
        x: {
          title: { display: true, text: 'Month' }
        },
        y: {
          beginAtZero: true,
          min: 0,
          grace: '5%',
          ticks: {
            stepSize: 1,
            precision: 0,
            callback: function (value) {
              return Number.isInteger(value) ? value : '';
            }
          },
          title: { display: true, text: 'Appointments Count' }
        }
      }

     },
      plugins: [ChartDataLabels] // ✅ enables the data labels plugin
    });

  } catch (err) {
    console.error('❌ Error drawing appointment trends:', err);
  }
}
