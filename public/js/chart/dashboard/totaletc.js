const labelsTotalEtc = [
    'January',
    'February',
    'March',
    'April',
    'May',
    'June',
];

const dataTotalEtc = {
    labels: labelsTotalEtc,
    datasets: [{
        label: 'My First dataset hn',
        backgroundColor: '#A9C5F9',
        borderColor: '#0BB783',
        data: [100, 50, 150, 70, 200, 80, 450],
        borderRadius: Number.MAX_VALUE,
    },
    {
        label: 'My First dataset hn',
        backgroundColor: '#FFFFFF',
        borderColor: '#FFFFFF',
        data: [100, 60, 150, 70, 200, 90, 450],
        borderRadius: Number.MAX_VALUE,
    }]
};

let delayedTotalEtc;

const configTotalEtc = {
    type: 'bar',
    data: dataTotalEtc,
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
                delayedTotalEtc = true;
            },
            delay: (context) => {
                let delay = 0;
                if (context.type === 'data' && context.mode === 'default' && !delayedTotalEtc) {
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

const chartTotalEtc = new Chart(
    document.getElementById('chartTotalEtc'),
    configTotalEtc
);