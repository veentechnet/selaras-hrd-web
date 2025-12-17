const labelsPKWT = [
    'January',
    'February',
    'March',
    'April',
    'May',
    'June',
];

const dataPKWT = {
    labels: labelsPKWT,
    datasets: [{
        label: 'My First dataset hn',
        backgroundColor: '#FFF4DE',
        borderColor: '#FFA800',
        data: [40, 20, 15, 2, 20, 30, 45],
        fill: 'start',
    }]
};

let delayedPKWT;

const configPKWT = {
    type: 'line',
    data: dataPKWT,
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
                delayedPKWT = true;
            },
            delay: (context) => {
                let delay = 0;
                if (context.type === 'data' && context.mode === 'default' && !delayedPKWT) {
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

const chartPKWT = new Chart(
    document.getElementById('chartPKWT'),
    configPKWT
);