/*--------------------- Copyright (c) 2024 -----------------------
[Master Javascript]
Project: AiSales
Version: 1.0.0
-------------------------------------------------------------------*/
(function ($) {
    "use strict";
    /*-----------------------------------------------------
        Function  Start
    -----------------------------------------------------*/
    var aisales = {
        initialised: false,
        version: 1.0,
        mobile: false,
        init: function () {
            if (!this.initialised) {
                this.initialised = true;
            } else {
                return;
            }
            /*-----------------------------------------------------
                Function Calling
            -----------------------------------------------------*/
            this.loginSlider();
            this.graph();
            this.rangePicker();
            this.datePicker();
            this.Datatable();
            this.toolTip();
            this.stepProcess();
            this.magnific_popup();
            this.colorPicker();
            this.Select2();
            this.menu_toggle();
            this.loader();
            this.copyData();
        },
        /*-----------------------------------------------------
            Login Slider
        -----------------------------------------------------*/
        loginSlider: function () {
            if ($('.ai_auth_sliderWrap').length) {
                var swiper = new Swiper(".ai_auth_sliderWrap .mySwiper", {
                    pagination: {
                        el: ".ai_auth_sliderWrap .swiper-pagination",
                    },
                    clickable: true,
                    loop: true,
                    autoplay: {
                        delay: 3000,
                        disableOnInteraction: false,
                    },
                });
            }
        },
        /*-----------------------------------------------------
                Graph
        -----------------------------------------------------*/
        graph: function () {
            if ($('.ai_Statistics_graph_removed').length > 0) {
                new Chart("statisticsChart", {
                    type: "line",
                    data: {
                        labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September'],
                        datasets: [{
                            data: [0, 0, 3.3, 0.3, 1],
                            borderColor: "#36a2eb",
                            pointRadius: 5,
                            pointHoverRadius: 8,
                            pointBorderColor: "#36a2eb",
                            pointBackgroundColor: "#36a2eb",
                            backgroundColor: [
                                'rgba(47, 152, 208, 0.1)',
                            ],

                        }, {
                            data: [0, 0, 1, 3, 3, 1],
                            borderColor: '#ff6384',
                            pointRadius: 5,
                            pointHoverRadius: 8,
                            pointBorderColor: "#ff6384",
                            pointBackgroundColor: "#ff6384",
                            backgroundColor: [
                                'rgba(255, 99, 132, 0.1)',
                            ],
                        }]
                    },
                    options: {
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
                        }
                    },
                    layout: {
                        padding: {
                            // Any unspecified dimensions are assumed to be 0
                            top: 100
                        }
                    }
                });
            }

        },
        /*-----------------------------------------------------
                Range picker
        -----------------------------------------------------*/
        rangePicker: function () {
            if ($('.ai_rangepicker').length > 0) {
                var start = moment().subtract(58, 'days');
                var end = moment();

                function cb(start, end) {
                    $('.ai_rangepicker span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
                }

                $('.ai_rangepicker').daterangepicker({
                    startDate: start,
                    endDate: end,
                    ranges: {
                        'Today': [moment(), moment()],
                        'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                        'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                        'This Month': [moment().startOf('month'), moment().endOf('month')],
                        'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                    }
                }, cb);

                cb(start, end);
            }
        },
        /*-----------------------------------------------------
             date picker
         -----------------------------------------------------*/
        datePicker: function () {
            if ($('.date_Picker').length > 0) {
                $('.date_Picker').each((index, item) => {
                    $('.date_Picker').eq(index).daterangepicker({
                        singleDatePicker: true,
                        // drops: "auto",
                        "parentEl": $('.ai_datePicker').eq(index),
                        startDate: moment().startOf('hour'),
                        locale: {
                            format: 'DD/MM/YYYY'
                        }
                    });
                })
            }
        },
        /*-----------------------------------------------------
            data table
        -----------------------------------------------------*/
        Datatable: function () {
            if ($('.ai_datatable').length > 0) {
                $('.ai_datatable').DataTable({
                    responsive: true,
                    // fixedHeader: true,
                    "aoColumnDefs": [
                        { "aTargets": [0, 1, 2, 3] },
                    ]
                });
                function updateNavigation() {
                    var oTable = $('.ai_datatable').DataTable();
                    const totalRows = oTable.rows().count(); // Total number of rows

                    if (totalRows >= 10) {
                        $('.dataTables_paginate').removeClass('d-none');
                    } else {
                        $('.dataTables_paginate').addClass('d-none');
                    }
                }
                updateNavigation();

            }
            // Recalculate the widths used by responsive after a change in the display.
            $('a[data-bs-toggle="pill"]').on('click', function (e) {
                $('.tab-pane').addClass('show');
                if (typeof $.fn.dataTable != 'undefined')
                    $($.fn.dataTable.tables(true)).DataTable()
                        .columns.adjust()
                        .responsive.recalc();
            });
        },
        /*-----------------------------------------------------
            Step Process
        -----------------------------------------------------*/
        stepProcess: function () {
            // if ($('[data-bs-toggle="pill"]').length > 0) {
            $('.ai_step_list  a[data-bs-toggle="pill"]').on('shown.bs.tab', function (e) {
                var href = $(e.target).attr('href');
                var $curr = $(".ai_step_list  a[href='" + href + "']").parent();
                $('.ai_step_list li').removeClass();
                $curr.addClass("active");
                $curr.prevAll().addClass("visited");
            });
            //

        },
        /*-----------------------------------------------------
            Tooltip
        -----------------------------------------------------*/
        toolTip: function () {
            if ($('[data-bs-toggle="tooltip"]').length > 0) {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl)
                })
            }
        },
        /*-----------------------------------------------------
            Tooltip
        -----------------------------------------------------*/
        magnific_popup: function () {
            if ($('.view_widget_theme').length > 0) {
                $('.view_widget_theme').magnificPopup({
                    type: 'image',

                    gallery: {
                        enabled: true
                    },
                    zoom: {
                        enabled: true,
                        duration: 200, // don't foget to change the duration also in CSS
                        opener: function (element) {
                            return element.find('img');
                        }
                    }

                });
            }
            if ($('.view_widget_theme_page').length > 0) {
                $('.view_widget_theme_page').magnificPopup({
                    type: 'image',

                    gallery: {
                        enabled: true
                    },
                    zoom: {
                        enabled: true,
                        duration: 200, // don't foget to change the duration also in CSS
                        opener: function (element) {
                            return element.find('img');
                        }
                    }

                });
            }
            if ($('.view_avatar').length > 0) {
                $('.view_avatar').magnificPopup({
                    type: 'image',

                    gallery: {
                        enabled: true
                    },
                    zoom: {
                        enabled: true,
                        duration: 200, // don't foget to change the duration also in CSS
                        opener: function (element) {
                            return element.find('img');
                        }
                    }

                });
            }
        },
        /*-----------------------------------------------------
            colorPicker
        -----------------------------------------------------*/
        colorPicker: function () {
            if ($(".ai_colorPicker").length > 0) {
                $(".ai_colorPicker").spectrum({
                    preferredFormat: "hex"
                });
            }
        },
        /*-----------------------------------------------------
            Select2
        -----------------------------------------------------*/
        Select2: function () {
            if ($('.ai_SelectBox').length > 0) {
                $('.ai_SelectBox').each(function () {
                    $(this).select2({
                        placeholder: $(this).attr("data-placeholder"),
                        width: '100%',
                        minimumResultsForSearch: -1,
                        dropdownParent: $(this).parent(),
                        //closeOnSelect: false,
                    });
                });
            }
            if ($('.ai_SelectBox_Search').length > 0) {
                $('.ai_SelectBox_Search').each(function () {
                    $(this).select2({
                        placeholder: $(this).attr("data-placeholder"),
                        width: '100%',
                        dropdownParent: $(this).parent(),
                    });
                });
            }
        },
        /*-----------------------------------------------------
            menu Toggle
        -----------------------------------------------------*/
        menu_toggle: function () {
            $('.ai_mobile_toggle').on('click', function () {
                $('body').toggleClass('menu_toggle');
            });
            if ($(window).width() < 1799 && $(window).width() > 1200) {
                $('body').addClass('menu_toggle');
            }
        },
        /*-----------------------------------------------------
            Loader
        -----------------------------------------------------*/
        loader: function () {
            $(window).on('load', function () {
                $(".ai_loader").delay(100).fadeOut("slow");
                $(".ai_loaderInner").delay(200).fadeOut("slow");
            });
        },

        copyData : () => {
            $(document).on('click' , '.copyMe' , function(){
                var textToCopy = $(this).attr("data-target");
        
                var tempInput = $("<input>");
                $("body").append(tempInput);
                tempInput.val(textToCopy).select();
                document.execCommand("copy");
                tempInput.remove();

                
                showNotifications("success","Copied successfully.");
            
            });
        }

    };

    aisales.init();


})(jQuery);