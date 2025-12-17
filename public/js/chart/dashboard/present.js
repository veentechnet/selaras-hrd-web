const labelsPresent = [
    'January',
    'February',
    'March',
    'April',
    'May',
    'June',
];

const dataPresent = {
    labels: labelsPresent,
    datasets: [{
        label: 'My First dataset hn',
        backgroundColor: ['#406026', '#82C03B', '#A9D968', '#C7EC89', '#F2FBD8'],
        data: [100, 40, 150, 70, 200],
    }]
};

let delayedPresent;

const configPresent = {
    type: 'pie',
    data: dataPresent,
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
                delayedPresent = true;
            },
            delay: (context) => {
                let delay = 0;
                if (context.type === 'data' && context.mode === 'default' && !delayedPresent) {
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

const chartPresent = new Chart(
    document.getElementById('chartPresent'),
    configPresent
);