const labelsPaidLeave = [
    'January',
    'February',
    'March',
    'April',
    'May',
    'June',
];

const dataPaidLeave = {
    labels: labelsPaidLeave,
    datasets: [{
        label: 'My First dataset hn',
        backgroundColor: '#FEE7DD',
        borderColor: '#EF6327',
        data: [11, 12, 15, 13, 20, 40, 45],
        fill: 'start',
    }]
};

let delayedPaidLeave;

const configPaidLeave = {
    type: 'line',
    data: dataPaidLeave,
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
                delayedPaidLeave = true;
            },
            delay: (context) => {
                let delay = 0;
                if (context.type === 'data' && context.mode === 'default' && !delayedPaidLeave) {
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

const chartPaidLeave = new Chart(
    document.getElementById('chartPaidLeave'),
    configPaidLeave
);