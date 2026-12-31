<!doctype html>
<?php

/*----------------------------------------------------------------------------------------
 * Copyright (c) Microsoft Corporation. All rights reserved.
 * Licensed under the MIT License. See LICENSE in the project root for license information.
 *---------------------------------------------------------------------------------------*/

function sayHello($name) {
	echo "Hello $name!";
}

?>
<html>


<head>
    <body style="background-color:#28435B;" style="color:white;" >
        
   
 <title>ELM327</title>

   <h1 align = center  style="color:white;">
    SCANNER OBD2 ELM327 
    </h1>
   <h1 align = center  style="color:yellow;">
    TESTER ONLINE
    </h1>
    


 <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
<script src="//cdn.rawgit.com/Mikhus/canvas-gauges/gh-pages/download/2.1.7/all/gauge.min.js"></script>


   <script src="../raphael-2.1.4.min.js"></script>  
 <script src="../justgage.js"></script>  
  
        <script type="text/javascript" src="graph/canvasjs.min.js"></script>
        <script type="text/javascript" src="graph/jquery-2.2.3.min.js"></script>


<table border=1 ALIGN=CENTER cellspacing=5  margin-top= 25px style="color:white;">
  <tr>
    <th> MODELO </th>
    <th> CLUSTER </th>
    <th> SCANNER </th>
  </tr>
  <tr>
    <td>    </td>
    <td>  </td>
    <td> ELM327 </td>
  </tr>

</table>   
    
<table border=1 ALIGN=CENTER margin-top= 75px style="color:yellow;" >
  <tr>
    <th>  <canvas id="linear1"></canvas></th>
    <th>  <canvas id="gauge-ps"></canvas> </th>
    <th>  <canvas id="gauge-ps1"></canvas> </th>
    <th id="g1"> Cool Temp C </th>
  </tr>
  <tr>
    <th>Presion Barometrica</th>
    <th>Aceleracion</th>
    <th>Revoluciones por minuto</th>
    <th>Temperatura de Anticongelante</th>
    
	</tr>


</table>
<table border=1 ALIGN=CENTER>
    <tr> REPORTES </tr>
    <td>
   	<div id="frame">
<!--	<iframe src="Reportes.php" width="720px" height="250px">
	</iframe>
	<iframe src="/graph/index.html" width="500px" height="750px">
	</iframe>
	<iframe src="/graph/volt.html" width="500px" height="350px">	</iframe>
	<iframe src="/graph/speed.html" width="500px" height="350px">	</iframe>
	<iframe src="/graph/rpm.html" width="500px" height="350px">	</iframe>
	<iframe src="/graph/cool_t.html" width="500px" height="350px">	</iframe>
	<iframe src="/graph/bar_p.html" width="500px" height="350px">	</iframe>
-->
	</div>
	</td>
    <th>  
   <a href="/graph/Diagnostico.php">Graficas CLUSTER</a>
    </th>
</table>
<script>



var gaugePS = new RadialGauge({
    renderTo: 'gauge-ps',
    width: 250,
    height: 250,
    units: 'Km/h',
    minValue: 0,
    maxValue: 200,
    majorTicks: [
        '0',
        '20',
        '40',
        '60',
        '80',
        '100',
        '120',
        '140',
        '160',
        '180',
        '200'
    ],
    minorTicks: 4,
    strokeTicks: true,
    highlights  : [
            { "from": 0, "to": 50, "color": "rgba(0,255,0,.15)" },
            { "from": 50, "to": 100, "color": "rgba(255,255,0,.15)" },
            { "from": 100, "to": 150, "color": "rgba(255,30,0,.25)" },
            { "from": 150, "to": 200, "color": "rgba(255,0,225,.25)" },
            { "from": 200, "to": 220, "color": "rgba(225,7,25,.75)" }
     ],
    valueInt: 1,
    valueDec: 0,
    colorPlate: "#000",
    colorMajorTicks: "#f5f5f5",
    colorMinorTicks: "#ddd",
    colorTitle: "#fff",
    colorUnits: "#ccc",
    colorNumbers: "#eee",
    valueBox: true,
    colorValueText: "#000",
    colorValueBoxRect: "#fff",
    colorValueBoxRectEnd: "#fff",
    colorValueBoxBackground: "#AAA",
    colorValueBoxShadow: false,
    colorValueTextShadow: false,
    colorNeedleShadowUp: true,
    colorNeedleShadowDown: false,
    colorNeedle: "rgba(200, 50, 50, .75)",
    colorNeedleEnd: "rgba(200, 50, 50, .75)",
    colorNeedleCircleOuter: "rgba(200, 200, 200, 1)",
    colorNeedleCircleOuterEnd: "rgba(200, 200, 200, 1)",
    borderShadowWidth: 0,
    borders: true,
    borderInnerWidth: 0,
    borderMiddleWidth: 0,
    borderOuterWidth: 5,
    colorBorderOuter: "#fafafa",
    colorBorderOuterEnd: "#cdcdcd",
    needleType: "arrow",
    needleWidth: 2,
    needleCircleSize: 7,
    needleCircleOuter: true,
    needleCircleInner: false,
    animationDuration: 1000,
    animationRule: "dequint",
    fontNumbers: "Verdana",
    fontTitle: "Verdana",
    fontUnits: "Verdana",
    fontValue: "Led",
    fontNumbersSize: 18,
    fontNumbersStyle: 'italic',
    fontNumbersWeight: 'bold',
    fontTitleSize: 24,
    fontUnitsSize: 22,
    fontValueSize: 25,
    animatedValue: true
});

//////////

var gaugePS1 = new RadialGauge({
    renderTo: 'gauge-ps1',
    width: 250,
    height: 250,
    units: 'RPM',
    minValue: 0,
    maxValue: 6000,
    majorTicks: [
        '0',
        '600',
        '1200',
        '1800',
        '2400',
        '3000',
        '3600',
        '4200',
        '4800',
        '5400',
        '6000'
    ],
    minorTicks: 10,
    ticksAngle: 270,
    startAngle: 45,
    strokeTicks: false,
    highlights  : [
            { "from": 0, "to": 50, "color": "rgba(0,255,0,.15)" },
            { "from": 50, "to": 100, "color": "rgba(255,255,0,.15)" },
            { "from": 100, "to": 150, "color": "rgba(255,30,0,.25)" },
            { "from": 150, "to": 200, "color": "rgba(255,0,225,.25)" },
            { "from": 200, "to": 220, "color": "rgba(225,7,25,.75)" }
     ],
    valueInt: 1,
    valueDec: 0,
    colorPlate: "555",
    colorMajorTicks: "#f5f5f5",
    colorMinorTicks: "#ddd",
    colorTitle: "#fff",
    colorUnits: "#ccc",
    colorNumbers: "#eee",
    valueBox: true,
    colorValueText: "#000",
    colorValueBoxRect: "#fff",
    colorValueBoxRectEnd: "#fff",
    colorValueBoxBackground: "#fff",
    colorValueBoxShadow: false,
    colorValueTextShadow: false,
    colorNeedleShadowUp: true,
    colorNeedleShadowDown: false,
    colorNeedle: "rgba(200, 50, 50, .75)",
    colorNeedleEnd: "rgba(200, 50, 50, .75)",
    colorNeedleCircleOuter: "rgba(200, 200, 200, 1)",
    colorNeedleCircleOuterEnd: "rgba(200, 200, 200, 1)",
    borderShadowWidth: 0,
    borders: true,
    borderInnerWidth: 0,
    borderMiddleWidth: 0,
    borderOuterWidth: 5,
    colorBorderOuter: "#fafafa",
    colorBorderOuterEnd: "#cdcdcd",
    needleType: "arrow",
    needleWidth: 2,
    needleCircleSize: 7,
    needleCircleOuter: true,
    needleCircleInner: false,
    animationDuration: 2000,
    animationRule: "dequint",
    fontNumbers: "Verdana",
    fontTitle: "Verdana",
    fontUnits: "Verdana",
    fontValue: "Led",
    fontNumbersSize: 15,
    fontNumbersStyle: 'italic',
    fontNumbersWeight: 'bold',
    fontTitleSize: 24,
    fontUnitsSize: 22,
    fontValueSize: 25,
    animatedValue: true
});


var gaugePS2 = new LinearGauge({
    renderTo: 'linear1',
    width: 100,
    height: 200,
    minValue: 0,
    maxValue: 250,
    //value: 0,
    units: false,
    majorTicks: [0, 50, 100, 150, 200, 250],
    minorTicks: 10,
    strokeTicks: true,
    animatedValue: false,
    animateOnInit: false,
    title: false,
    borders: true,
    // number formats
    valueInt: 3,
    valueDec: 2,
    majorTicksInt: 1,
    majorTicksDec: 0,
    // animations
    animation: true,
    animationDuration: 500,
    animationRule: 'cycle',
    // colors
    colorPlate: '#0F0',
    colorPlateEnd: '',
    colorMajorTicks: '#444',
    colorMinorTicks: '#666',
    colorTitle: '#888',
    colorUnits: '#888',
    colorNumbers: '#444',
    colorNeedle: 'rgba(240,128,128,1)',
    colorNeedleEnd: 'rgba(255,160,122,.9)',
    colorValueText: '#444',
    colorValueTextShadow: 'rgba(0,0,0,0.3)',
    colorBorderShadow: 'rgba(0,0,0,0.5)',
    colorBorderOuter: '#ddd',
    colorBorderOuterEnd: '#aaa',
    colorBorderMiddle: '#eee',
    colorBorderMiddleEnd: '#f0f0f0',
    colorBorderInner: '#fafafa',
    colorBorderInnerEnd: '#ccc',
    colorValueBoxRect: '#888',
    colorValueBoxRectEnd: '#666',
    colorValueBoxBackground: '#babab2',
    colorValueBoxShadow: 'rgba(0,0,0,1)',
    colorNeedleShadowUp: 'rgba(2,255,255,0.2)',
    colorNeedleShadowDown: 'rgba(188,143,143,0.45)',
    fontNumbers: 'Arial',
    fontTitle: 'Arial',
    fontUnits: 'Arial',
    fontValue: 'Arial',
    fontNumbersSize: 20,
    fontTitleSize: 24,
    fontUnitsSize: 22,
    fontValueSize: 40,
    fontNumbersStyle: 'normal',
    fontTitleStyle: 'normal',
    fontUnitsStyle: 'normal',
    fontValueStyle: 'normal',
    fontNumbersWeight: 'normal',
    fontTitleWeight: 'normal',
    fontUnitsWeight: 'normal',
    fontValueWeight: 'normal',
    // needle
    needle: true,
    needleShadow: true,
    needleType: 'arrow',
    needleStart: 5,
    needleEnd: 85,
    needleWidth: 4,
    // borders
    borderOuterWidth: 3,
    borderMiddleWidth: 3,
    borderInnerWidth: 3,
    borderShadowWidth: 3,
    // value and highlights
    valueBox: true,
    valueBoxStroke: 5,
    valueText: '',
    valueTextShadow: true,
    valueBoxBorderRadius: 2.5,
    highlights: [
      { from: 20, to: 60, color: '#eee' },
      { from: 60, to: 80, color: '#ccc' },
      { from: 80, to: 100, color: '#777' }
    ]

});

//gaugePS.value =50;
gaugePS.draw();
//gaugePS1.value =500;
gaugePS1.draw();
//gaugePS2.value =50;
gaugePS2.draw();

</script>    
    
    
   
   
    

<script type="text/javascript">
    var g1;
    var valor;
    var Speed,RPM,Cool_T;
    var i,j,k;
//////////////////    

/////////////////
    document.addEventListener("DOMContentLoaded", function(event) {
        g1 = new JustGage({
            id: "g1",
            value:25,
            min: 0,
            max: 300,
            title: "Temperatura",
            label: "Grados Centigrados"
        });    

//        setInterval(function() {
//            g1.refresh(Cool_T);
//        }, 1000);
    });
 
$(document).ready(function() 
  {	
    function update()
    {
        var current = $('#counterhtml').text();
        var sum = Number(current) + 1;
        
        var dataString = 'sum='+sum;
   

    $.ajax({
            type: "POST",
            url: "scanner.php",
            data: dataString,
            cache: false,
            success: function(html) 
            {
            
            document.getElementById("scan").innerHTML=html;
            
                  //valor=html;//[0] + html[1];
                k=0;
                j=0;
                i=1;
                if (html[0]=="S")
                {
                     while (i==1)
                        {
                        k=k+1;  
                            if (html[k]=="R")
                            {
                            i=0;
                           
                            }
                        }
                    if (k==(j+2))
                    {
                        Speed=html[k-1];
                    }
                    if (k==(j+3))
                    {
                        Speed=html[k-2] + html[k-1] ;
                    }
                    if (k==(j+4))
                    {
                        Speed=html[k-3]+ html[k-2] + html[k-1] ;
                    }
                    if (k==(j+5))
                    {
                        Speed=html[k-4]+ html[k-3]+ html[k-2] + html[k-1] ;
                    }
                }
//////RPM
                i=1;
                j=k;
                if (html[k]=="R")
                {
                     while (i==1)
                        {
                        k=k+1;  
                            if (html[k]=="T")
                            {
                            i=0;
                            }
                        }
                    if (k==(j+2))
                    {
                        RPM=html[k-1];
                    }
                    if (k==(j+3))
                    {
                        RPM=html[k-2] + html[k-1] ;
                    }
                    if (k==(j+4))
                    {
                        RPM=html[k-3]+ html[k-2] + html[k-1] ;
                    }
                    if (k==(j+5))
                    {
                        RPM=html[k-4] + html[k-3]+ html[k-2] + html[k-1] ;
                    }
                    if (k==(j+6))
                    {
                        RPM=html[k-5] + html[k-4] + html[k-3]+ html[k-2] + html[k-1] ;
                    }
                    
                }

//////Cool_T
                i=1;
                j=k;
                if (html[k]=="T")
                {
                     while (i==1)
                        {
                        k=k+1;  
                            if (html[k]=="P")
                            {
                            i=0;
                            }
                        }
                    if (k==(j+2))
                    {
                        Cool_T=html[k-1];
                    }
                    if (k==(j+3))
                    {
                        Cool_T=html[k-2] + html[k-1] ;
                    }
                    if (k==(j+4))
                    {
                        Cool_T=html[k-3]+ html[k-2] + html[k-1] ;
                    }
                    if (k==(j+5))
                    {
                        Cool_T=html[k-4] + html[k-3]+ html[k-2] + html[k-1] ;
                    }
                   // Cool_T=Cool_T-40;
 
                }

//////Bar_P
                i=1;
                j=k;
                if (html[k]=="P")
                {
                     while (i==1)
                        {
                        k=k+1;  
                            if (html[k]=="V")
                            {
                            i=0;
                            }
                        }
                    if (k==(j+2))
                    {
                        Bar_P=html[k-1];
                    }
                    if (k==(j+3))
                    {
                        Bar_P=html[k-2] + html[k-1] ;
                    }
                    if (k==(j+4))
                    {
                        Bar_P=html[k-3]+ html[k-2] + html[k-1] ;
                    }
                    if (k==(j+5))
                    {
                        Bar_P=html[k-4] + html[k-3]+ html[k-2] + html[k-1] ;
                    }
                    //Cool_T=Cool_T-40;
 
                }

                //Speed=html[1]+html[1];
                //RPM=html[2]+html[3]+html[4]+html[5];
               // Cool_T=html[6]+html[7]; //+html[8]+html[10];
                
                //gauge.value =valor;
	  	   
            }
         });
    }

    setInterval(update, 1000);
});//////////////////fin reay function


var timers = [];
function animateGauges() {
    document.gauges.forEach(function(gauge) {
        timers.push(setInterval(function() {
            //gauge.value = valor;
            gaugePS.value = Speed;
            gaugePS1.value = RPM;   ///div 4
            g1.refresh(Cool_T);
            gaugePS2.value = Bar_P;
            gaugePS.draw();
            gaugePS1.draw();
            gaugePS2.draw();
            
        }, gauge.animation.duration + 50));
    });
}


 
window.onload=animateGauges;




</script>




    <title>MHV SCANNER OBD2 ELM327</title>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <style>
    body {
        text-align: center;
    }

    #g1,
    #g2,
    #g3 {
        width: 200px;
        height: 160px;
        display: inline-block;
        margin: 1em;
    }

    p {
        display: block;
        width: 450px;
        margin: 2em auto;
        text-align: left;
    }
    </style>
</head>


<!-- <body>  --> 

    <div id="g1"></div>
    <div id="scan"></div>
  


</body>

</html>
