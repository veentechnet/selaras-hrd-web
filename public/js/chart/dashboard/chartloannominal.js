const labelsLoanNominal = [
    'January',
    'February',
    'March',
    'April',
    'May',
    'June',
];

const dataLoanNominal = {
    labels: labelsLoanNominal,
    datasets: [{
        label: 'My First dataset hn',
        backgroundColor: '#E2F8B3',
        borderColor: '#82C03B',
        data: [100, 20, 150, 2, 200, 30, 450],
        fill: 'start',
    }]
};

let delayedLoanNominal;

const configLoanNominal = {
    type: 'line',
    data: dataLoanNominal,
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
                delayedLoanNominal = true;
            },
            delay: (context) => {
                let delay = 0;
                if (context.type === 'data' && context.mode === 'default' && !delayedLoanNominal) {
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

const chartLoanNominal = new Chart(
    document.getElementById('chartLoanNominal'),
    configLoanNominal
);