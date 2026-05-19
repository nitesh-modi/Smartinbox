

/*--------------------- Copyright (c) 2024 -----------------------
[Master Javascript]
Project: aisales 
Version: 1.0.0
-------------------------------------------------------------------*/

(function($) {
    "use strict";
    // Your jQuery code here
    $(document).ready(function() {

        const ctx1 = document.getElementById('statisticsChart');
        let chart1
        function dateFieldObj( clas ){
            let start = $(clas).data('daterangepicker').startDate._d;
            let end = $(clas).data('daterangepicker').endDate._d;
            return { 'start_date' : convert(start, '') , 'end_date' : convert(end, '') }
        }

        $('.ai_rangepicker').on('apply.daterangepicker', function(ev, picker) {
            drawChart1($('.url_container').data('analytic-url'), ctx1, dateFieldObj( '.ai_rangepicker' ) ) 
        });

        /* Chart.plugins.register({
            afterDraw: chart => {
              if (chart.data.datasets[0].data.length === 0) {
                var ctx = chart.chart.ctx;
                const { chartArea: { left, right, top, bottom }, options } = chart;
                ctx.save();
                console.log(options)
                const blurAmount = options.plugins.noDataMessage.blurAmount;
                const backgroundColor = options.plugins.noDataMessage.backgroundColor;
                
                // console.log(chart)
                // Draw a blurred overlay rectangle on the chart area
                ctx.filter = `blur(${blurAmount}px)`;
                ctx.fillStyle = backgroundColor;
                ctx.fillRect(left, top, right - left, bottom - top);

                // Draw the "No data available" message
                ctx.filter = 'none'; // Remove blur for the message text

                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.font = "22px Arial";
                ctx.fillStyle = "gray";
                ctx.fillText('No data available', chart.chart.width / 2, chart.chart.height / 2);
                ctx.restore();
              }
            }
        }); */


        drawChart1($('.url_container').data('analytic-url'), ctx1, dateFieldObj( '.ai_rangepicker' ) ) 

        function drawChart1(keey, selector, data, destory = false){
            let obj = new FormData()
            obj.append('keey', keey)
            if( data != '' )
                $.each(data, function(k, v){
                    obj.append(k, v)
                })
        
            initiateAjaxRequest(obj, (resp) => {
                resp = JSON.parse(resp)
                let user_visit = [], conversion = [], camp_name = [], bgColor = [], bColor = [];
                if (destory == true){
                    chart1.destroy();
                }
                $.each(resp.data, function (i, v) { 
                     user_visit.push((v.user_visit ? v.user_visit : 0))
                     conversion.push((v.conversion ? v.conversion : 0))
                     camp_name.push(v.camp_name)
                });
                
                chart1 = new Chart(selector, {
                    type: 'line',
                    data: {
                        labels: camp_name,
                        datasets: [{
                            label: 'User Visit',
                            data: user_visit,
                            borderColor: "#36a2eb",
                            pointRadius: 5,
                            pointHoverRadius: 8,
                            pointBorderColor: "#36a2eb",
                            pointBackgroundColor: "#36a2eb",
                            backgroundColor: [
                                'rgba(47, 152, 208, 0.1)',
                            ],
                        }, {
                            label: 'Conversion',
                            data: conversion,
                            borderColor: '#ff6384',
                            pointRadius: 5,
                            pointHoverRadius: 8,
                            pointBorderColor: "#ff6384",
                            pointBackgroundColor: "#ff6384",
                            backgroundColor: [
                                'rgba(255, 99, 132, 0.1)',
                            ],
                        }
                        ]
                    },
                    options: {
                        maintainAspectRatio: false, 
                        responsive: true,
                        legend: { display: false },
                        scales: {
                            yAxes: [{
                                ticks: {
                                    beginAtZero: true,
                                    fontSize: 13,
                                    fontColor: '#172a51',
                                    fontFamily: "Arial"
                                },
                                gridLines: {
                                    zeroLineColor: '#ECE8FB',
                                    // color: '#ECE8FB'
                                }
                            }],
                            xAxes: [{
                                ticks: {
                                    fontColor: '#172a51',
                                    fontSize: 13
                                },
                                gridLines: {
                                    zeroLineColor: '#ECE8FB',
                                    // color: 'red'
                                }
                            }],
                        },
                        plugins: {
                            noDataMessage: {
                                message: 'No data available',
                                fontSize: 16,
                                color: '#666',
                                blurAmount: 5, // Control the background blur strength
                                backgroundColor: 'rgba(255, 255, 255, 0.7)' // Semi-transparent overlay color for blur effect
                            }
                        }
                    },
                    layout: {
                        padding: {
                            // Any unspecified dimensions are assumed to be 0
                            top: 100
                        }
                    },
                    plugins: [{
                        id: 'noDataMessage',
                        afterDraw: (chart) => {
                            const { datasets } = chart.data;
                            const hasData = datasets.some(dataset => dataset.data.length > 0);
                
                            if (!hasData) {
                                var ctx = chart.chart.ctx;

                                const {  chartArea: { left, right, top, bottom }, options } = chart;
                                const message = options.plugins.noDataMessage.message;
                                const fontSize = options.plugins.noDataMessage.fontSize;
                                const color = options.plugins.noDataMessage.color;
                                const blurAmount = options.plugins.noDataMessage.blurAmount;
                                const backgroundColor = options.plugins.noDataMessage.backgroundColor;
                
                                ctx.save();
                
                                // Draw a blurred overlay rectangle on the chart area
                                ctx.filter = `blur(${blurAmount}px)`;
                                ctx.fillStyle = backgroundColor;
                                ctx.fillRect(left, top, right - left, bottom - top);
                
                                // Draw the "No data available" message
                                ctx.filter = 'none'; // Remove blur for the message text
                                ctx.font = `${fontSize}px sans-serif`;
                                ctx.fillStyle = color;
                                ctx.textAlign = 'center';
                                ctx.textBaseline = 'middle';
                                ctx.fillText(message, (left + right) / 2, (top + bottom) / 2);
                
                                ctx.restore();
                            }
                        }
                    }],
                    scales: {
                        yAxes: [{
                            ticks: {
                                stepSize: 1
                            }
                        }],
                    },
                });
          });
        }
        

    });
})(jQuery);