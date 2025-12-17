const labelsLoan = [
    'January',
    'February',
    'March',
    'April',
    'May',
    'June',
];

const dataLoan = {
    labels: labelsLoan,
    datasets: [{
        label: 'My First dataset hn',
        backgroundColor: '#FEE7DD',
        borderColor: '#FFA800',
        data: [100, 20, 150, 2, 200, 30, 450],
        fill: 'start',
    }]
};

let delayedLoan;

const configLoan = {
    type: 'line',
    data: dataLoan,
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
                delayedLoan = true;
            },
            delay: (context) => {
                let delay = 0;
                if (context.type === 'data' && context.mode === 'default' && !delayedLoan) {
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

const chartLoan = new Chart(
    document.getElementById('chartLoan'),
    configLoan
);