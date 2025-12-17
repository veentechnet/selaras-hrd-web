const labelsRecruitment = [
    'January',
    'February',
    'March',
    'April',
    'May',
    'June',
];

const dataRecruitment = {
    labels: labelsRecruitment,
    datasets: [{
        label: 'My First dataset hn',
        backgroundColor: '#82C03B',
        borderColor: '#0BB783',
        data: [100, 20, 150, 2, 200, 30, 450],
        borderRadius: Number.MAX_VALUE,
    }]
};

let delayedRecruitment;

const configRecruitment = {
    type: 'bar',
    data: dataRecruitment,
    options: {
        plugins: {
            legend: {
                display: false,
            },
        },
        animation: {
            onComplete: () => {
                delayedRecruitment = true;
            },
            delay: (context) => {
                let delay = 0;
                if (context.type === 'data' && context.mode === 'default' && !delayedRecruitment) {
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

const chartRecruitment = new Chart(
    document.getElementById('chartRecruitment'),
    configRecruitment
);