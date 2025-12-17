const labelsEmployee = [
    'January',
    'February',
    'March',
    'April',
    'May',
    'June',
];

const dataEmployee = {
    labels: labelsEmployee,
    datasets: [{
        label: 'My First dataset',
        backgroundColor: '#E7EFFF',
        borderColor: '#538BF3',
        data: [10, 20, 55, 23, 20, 30, 45],
        fill: 'start',
    }]
};

let delayedEmployee;

const configEmployee = {
    type: 'line',
    data: dataEmployee,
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
                delayedEmployee = true;
            },
            delay: (context) => {
                let delay = 0;
                if (context.type === 'data' && context.mode === 'default' && !delayedEmployee) {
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

const chartEmployee = new Chart(
    document.getElementById('chartEmployee'),
    configEmployee
);