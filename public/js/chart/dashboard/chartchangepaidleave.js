const labelsChangePaidLeave = [
    'January',
    'February',
    'March',
    'April',
    'May',
    'June',
];

const dataChangePaidLeave = {
    labels: labelsChangePaidLeave,
    datasets: [{
        label: 'My First dataset hn',
        backgroundColor: '#D7F9EF',
        borderColor: '#0BB783',
        data: [100, 20, 150, 2, 200, 30, 450],
        fill: 'start',
    }]
};

let delayedChangePaidLeave;

const configChangePaidLeave = {
    type: 'line',
    data: dataChangePaidLeave,
    options: {
        plugins: {
            legend: {
                display: false,
            },
        },
        scales: {
            xAxis: {
                display: false,
            },
            yAxis: {
                display: false,
            },
        },
        animation: {
            onComplete: () => {
                delayedChangePaidLeave = true;
            },
            delay: (context) => {
                let delay = 0;
                if (context.type === 'data' && context.mode === 'default' && !delayedChangePaidLeave) {
                    delay = context.dataIndex * 100 + context.datasetIndex * 100;
                }
                return delay;
            },
        },
        elements: {
            line: {
                tension: 0.4
            }
        }
    }
};

const chartChangePaidLeave = new Chart(
    document.getElementById('chartChangePaidLeave'),
    configChangePaidLeave
);