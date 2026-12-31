<html>
    <head>
 	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script type="text/javascript">
            window.onload = function () {
                var dataLength = 0;
                var dataLength2 = 0;
                var dataLength3 = 0;
                var dataLength4 = 0;
                var dataLength5 = 0;
                var dataLength6 = 0;
                var dataLength7 = 0;
                var data = [];
                var data2 = [];
                var data3 = [];
                var data4 = [];
                var data5 = [];
                var data6 = [];
                var data7 = [];
                var updateInterval = 2000; ///1000

               // updateChart();
                function updateChart() {
                    $.getJSON("data.php", function (result) {
                        if (dataLength !== result.length) {
                            for (var i = dataLength; i < result.length; i++) 
                            {
                                data.push({
                                    x: parseInt(result[i].valorx),
                                    y: parseInt(result[i].valory)
                                });
                            }
                            dataLength = result.length;
                            chart.render();
                           // chart2.render();
                        }
                    });
                    
                    
                    $.getJSON("speed.php", function (result2) {
                        if (dataLength2 !== result2.length) {
                            for (var i = dataLength2; i < result2.length; i++) 
                            {
                                data2.push({
                                    x: parseInt(result2[i].valorx),
                                    y: parseInt(result2[i].valory)
                                });
                            }
                            dataLength2 = result2.length;
                            //chart.render();
                            Speed.render();
                        }
                    });
 
                     $.getJSON("rpm.php", function (result3) {
                        if (dataLength3 !== result3.length) {
                            for (var i = dataLength3; i < result3.length; i++) 
                            {
                                data3.push({
                                    x: parseInt(result3[i].valorx),
                                    y: parseInt(result3[i].valory)
                                });
                            }
                            dataLength3 = result3.length;
                            //chart.render();
                            RPM.render();
                        }
                    });
                    
                     $.getJSON("cool_t.php", function (result4) {
                        if (dataLength4 !== result4.length) {
                            for (var i = dataLength4; i < result4.length; i++) 
                            {
                                data4.push({
                                    x: parseInt(result4[i].valorx),
                                    y: parseInt(result4[i].valory)
                                });
                            }
                            dataLength4 = result4.length;
                            //chart.render();
                            Cool_T.render();
                        }
                    });
 
                      $.getJSON("bar_p.php", function (result5) {
                        if (dataLength5 !== result5.length) {
                            for (var i = dataLength5; i < result5.length; i++) 
                            {
                                data5.push({
                                    x: parseInt(result5[i].valorx),
                                    y: parseInt(result5[i].valory)
                                });
                            }
                            dataLength5 = result5.length;
                            //chart.render();
                            Bar_P.render();
                        }
                    });
 
                       $.getJSON("volt.php", function (result6) {
                        if (dataLength6 !== result6.length) {
                            for (var i = dataLength6; i < result6.length; i++) 
                            {
                                data6.push({
                                    x: parseInt(result6[i].valorx),
                                    y: parseInt(result6[i].valory)
                                });
                            }
                            dataLength6 = result6.length;
                            //chart.render();
                            Volt.render();
                        }
                    });
 
                }
                
/////////////
                var chart = new CanvasJS.Chart("chart1", {
                    title: {
                        text: "Parametros Medidos"
                    },
                    axisX: {
                        title: "Time",
                    },
                    axisY: {
                        title: "Mediciones",
                    },
//                    data: [{type: "line", dataPoints: data}],
                    data: [{type: "bar", dataPoints: data}],
//                    data: [{type: "column", dataPoints: data}],
                  });
//////

                 var Speed = new CanvasJS.Chart("Speed", {
                    title: {
                        text: "Aceleracion"
                    },
                    axisX: {
                        title: "Time",
                    },
                    axisY: {
                        title: "KM/h",
                    },
                    data: [{type: "line", dataPoints: data2}],
//                    data: [{type: "bar", dataPoints: data2}],
//                    data: [{type: "column", dataPoints: data2}],
                  });
//////
                 var RPM = new CanvasJS.Chart("RPM", {
                    title: {
                        text: "Revoluciones"
                    },
                    axisX: {
                        title: "Time",
                    },
                    axisY: {
                        title: "RPM",
                    },
                    data: [{type: "line", dataPoints: data3}],
//                    data: [{type: "bar", dataPoints: data3}],
//                    data: [{type: "column", dataPoints: data3}],
                  });


                 var Cool_T = new CanvasJS.Chart("Cool_T", {
                    title: {
                        text: "Temperatura"
                    },
                    axisX: {
                        title: "Time",
                    },
                    axisY: {
                        title: "Grados C",
                    },
//                    data: [{type: "line", dataPoints: data4}],
//                    data: [{type: "bar", dataPoints: data4}],
                    data: [{type: "column", dataPoints: data4}],
                  });

////
                 var Bar_P = new CanvasJS.Chart("Bar_P", {
                    title: {
                        text: "Presion"
                    },
                    axisX: {
                        title: "Time",
                    },
                    axisY: {
                        title: "BAR",
                    },
//                    data: [{type: "line", dataPoints: data5}],
//                    data: [{type: "bar", dataPoints: data5}],
                    data: [{type: "column", dataPoints: data5}],
                  });

                 var Volt = new CanvasJS.Chart("Volt", {
                    title: {
                        text: "Voltaje"
                    },
                    axisX: {
                        title: "Time",
                    },
                    axisY: {
                        title: "Voltios",
                    },
                    data: [{type: "line", dataPoints: data6}],
//                    data: [{type: "bar", dataPoints: data6}],
//                    data: [{type: "column", dataPoints: data6}],
                  });

                setInterval(function () {
                    updateChart()
                }, updateInterval);
                
                chart.render();
                Speed.render();
                RPM.render();
                Cool_T.render();
                Bar_P.render();
                Volt.render();
                 //   updateChart();
            }
        </script>
        <script type="text/javascript" src="canvasjs.min.js"></script>
        <script type="text/javascript" src="jquery-2.2.3.min.js"></script>

        <script src="https://cdn.canvasjs.com/canvasjs.min.js"> </script>
    </head>
    <body>

       <Table width=1320 heigth= 780 border = 2>
       <tr >
        
        <td>
        <a  href="/index.html">MENU</a>
        </td>
        <th>
        <div id="chart1" style="width: 350px; height: 300px">     </div> 
        <div id="Speed" style="width: 350px; height: 300px">      </div> 
        </th>

        <th>
        <div id="RPM" style="width: 350px; height: 300px">        </div> 
        <div id="Cool_T" style="width: 350px; height: 300px">     </div> 
        </th>
        
        <th>
        <div id="Bar_P" style="width: 350px; height: 300px">      </div> 
        <div id="Volt" style="width: 350px; height: 300px">       </div> 
        </th>

       </tr> 
       </Table>


        
    </body>
</html>