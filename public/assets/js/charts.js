/*
 Template Name: Stexo - Responsive Bootstrap 4 Admin Dashboard
 Author: Themesdesign
 Website: www.themesdesign.in
 File: C3 Chart init js
 */

let chartsDataDocument = document.getElementById('income-statement-charts');
let chartsData = JSON.parse(chartsDataDocument.value)
console.log(chartsData);
!function ($) {
    "use strict";

    var ChartC3 = function () { };

    ChartC3.prototype.init = function () {


        //Pie Chart
        c3.generate({
            bindto: '#pie-chart',
            data: {
                columns: [...chartsData],
                type: 'pie'
            },
            color: {
                pattern: ["#031b90", "#f0f4f7", "#fcbe2d", "#02c58d"]
            },
            pie: {
                label: {
                    show: false
                }
            }
        });

    },
        $.ChartC3 = new ChartC3, $.ChartC3.Constructor = ChartC3

}(window.jQuery),

    //initializing 
    function ($) {
        "use strict";
        $.ChartC3.init()
    }(window.jQuery);



