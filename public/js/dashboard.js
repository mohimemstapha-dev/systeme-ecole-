    document.addEventListener("DOMContentLoaded", function () {

    const ctx = document.getElementById('enrollmentChart').getContext('2d');

    const gradient = ctx.createLinearGradient(0,0,0,400);

    gradient.addColorStop(0,'rgba(99,102,241,0.35)');
    gradient.addColorStop(1,'rgba(99,102,241,0)');

    new Chart(ctx, {

    type: 'line',

    data: {

    labels: chartLabels,

    datasets: [{

    data: chartData,

    borderColor: '#6366f1',

    backgroundColor: gradient,

    borderWidth: 4,

    pointRadius: 4,

    pointBackgroundColor: '#6366f1',

    fill: true,

    tension: 0.45

    }]

    },

    options: {

    responsive:true,

    plugins:{
    legend:{
    display:false
    }
    },

    scales:{

    x:{
    grid:{
    display:false
    }
    },

    y:{
    beginAtZero:true,
    grid:{
    color:'#f1f5f9'
    }
    }

    }

    }

    });

    });
