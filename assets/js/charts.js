// charts.js — uses crmStats injected by dashboard.php
(function () {
    var canvas = document.getElementById("chart");
    if (!canvas) return; // only run on dashboard

    var stats = (typeof crmStats !== "undefined")
        ? crmStats
        : { employees: 0, clients: 0, projects: 0 };

    new Chart(canvas, {
        type: "bar",
        data: {
            labels: ["Employees", "Clients", "Projects"],
            datasets: [{
                label: "CRM Stats",
                data: [stats.employees, stats.clients, stats.projects],
                backgroundColor: ["#2563eb", "#16a34a", "#ea580c"],
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });
})();