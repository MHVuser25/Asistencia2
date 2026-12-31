<!doctype html>
<html lang="en">
 <head>

  <meta charset="UTF-8">
  <meta content="IE=edge" http-equiv="X-UA-Compatible">
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <title>Mantenimiento Preventivo</title>
 <link href="https://playground.anychart.com/gallery/src/Linear_Gauges/LED_with_Bar_Gauges/iframe" rel="canonical">

  <meta content="Dashboard,Gauges,Linear Gauge,Table Layout,Tooltip" name="keywords">
  <meta content="AnyChart - JavaScript Charts designed to be embedded and integrated" name="description">
 
 
  <!--[if lt IE 9]>
<script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
<![endif]-->
  <link href="css/anychart-ui.min.css" rel="stylesheet" type="text/css">
  <link href="css/anychart-font.min.css" rel="stylesheet" type="text/css">
  <style>html,
body,
#container {
  width: 80%;
  height: 90%;
  margin: 100;
  padding: 0;
}</style>
 </head>
 <body>
  <div id="container"></div>
  
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>

  <script src="js/anychart-base.min.js"></script>
  <script src="js/anychart-ui.min.js"></script>
  <script src="js/anychart-exports.min.js"></script>
  <script src="js/anychart-linear-gauge.min.js"></script>
  <script src="js/anychart-table.min.js"></script>
  
  
 <!-- <script type="text/javascript">anychart.onDocumentReady(function ()  -->

  <script type="text/javascript"> 
 
  
  $(document).ready(function() 
 {	
     var Nivelx=[];
    
    function update()
    {
        var current = $('#counterhtml').text();
       // var sum = Number(current) + 1;
        var valor;
        var dataString = 'sumx=';  //+sum;
   

    $.ajax({
            type: "POST",
            url: "Nivel.php",
            data: dataString,
            cache: false,
            success: function(html) 
            {
            
            document.getElementById("table_content").innerHTML=html;
            
                valor=html;
                Nivelx[0]=valor;
                //valor= 1;
	            //document.getElementById("Nivelx").innerHTML=Nivelx[0];
                //valor=parseInt(Nivelx[0]) + 1;
                
	     	    if (valor==0)
        		{  
	            //document.getElementById("imagen").src="/images/lluviabajo.png";
	            document.getElementById("Nivel").innerHTML="Nivel Normal";
                document.getElementById("Descripcion").innerHTML="Sensor OK";
                }
	            if (valor==1)
	            {  
        	    //document.getElementById("imagen").src="/images/lluviamoderado.png";
	            document.getElementById("Nivel").innerHTML="Nivel 1";
                document.getElementById("Descripcion").innerHTML="La principal y la mas común es la válvula IAC Eso pasa cuando la válvula iac ya no sirve el carro no puede regular la marcha mínima, por lo que tenemos que estar acelerando a cada rato para que no se apague.Tambien la valvula iac va a dejar pasar mucho aire al multiple de admision y esto va a generar mucha aceleracion en el carro.";
                }
	            if (valor==2)
	            {  
        	    //document.getElementById("imagen").src="/images/lluviaalto.png";
	            document.getElementById("Nivel").innerHTML="Nivel 2";
                document.getElementById("Descripcion").innerHTML="Fugas de vacío Esto pasa porque tenemos mangueras inapropiadas o alguna de ella esta dejando pasar aire de manera descontrolada lo que hace que se acelere o desacelere muchísimo el carro. también puede existir una fuga de vacío en la junta del múltiple de admisión.";
                }
	            if (valor==3)
	            {  
        	    //document.getElementById("imagen").src="/images/lluviamuyalto.png";
	            document.getElementById("Nivel").innerHTML="Nivel 3 ";
                document.getElementById("Descripcion").innerHTML="Problemas en el cuerpo de aceleración Esto es bastante complicado ya que un cuerpo de aceleración electrónico no utiliza válvula iac, y si se daña puede ser muy complicado manejar debido a que la marcha mínima también es controlada por la aceleración del carro, lo mas probable es que este dañada la mariposa que permite abrir y cerrar el sistema.";
                }
	            if (valor==4)
	            {  
        	    //document.getElementById("imagen").src="/images/lluviaextrema.png";
	            document.getElementById("Nivel").innerHTML="Nivel 4";
                document.getElementById("Descripcion").innerHTML="Por último el Sensor TPS El sensor TPS funciona como el cuerpo de aceleración electrónico, el se encarga de enviar la señal a la computadora cuando estamos pisando el acelerador y cuando no lo hacemos para que pueda tener la potencia y las RPM que se necesitan.";
                }
                
                /////////
                
                
                 var revenueGauge = drawGauge( parseInt(Nivelx) , {
    maximum: 5,
    critical: 4,
    count: 5
  }, true );
  
  var expensesGauge = drawGauge( Nivelx[0] ,
    { maximum: 5, critical: 4, count: 5 },
    true
  );
  
  var profitGauge = drawGauge( Nivelx , { maximum: 5, critical: 4, count: 5 }, true);

  // Create stand alone legend
  var legend = anychart.standalones.legend();
 
  legend
    .position('left')
    .fontSize(14)
    .items([
      { text: 'Actual', iconFill: '#545f69' },
      { text: 'Aceptable', iconFill: '#64b5f6' },
      { text: 'Critico', iconFill: '#FF0000' }
    ]);

  // Create table to place gauges
  var layoutTable = anychart.standalones.table();
  
  layoutTable
    .hAlign('right')
    .vAlign('middle')
    .useHtml(true)
    .fontSize(16)
    .cellBorder(null);

  // Put gauges into the layout table
  layoutTable.contents([
    [null, 'Diagnostico Preventivo de Sensores'],
    [null, legend],
    ['Temp de Refrigerante ', revenueGauge],
    ['Sensor MAP', expensesGauge],
    ['Voltaje de Bateria', profitGauge]
  ]);

  // Set height for first row in layout table
  layoutTable
    .getRow(0)
    .height(50)
    .fontSize(22)
    .hAlign('left')
    .fontColor('#212121');
  layoutTable.getRow(1).height(40).fontSize(16);
  layoutTable.getCol(0).width(100);

  // Set container id and initiate drawing
  layoutTable.container('container');
  layoutTable.draw();
  
  
                ////////
            }
         });
         
         //////////
         
 
         ///////
    }

//  setInterval(update, 3000);
//});//////////////////fin reay function
  
 update();
 ///////////
  
  function drawGauge(value, settings, inverse) 
  {
    // Create gauge with settings
    /////////php
 
    var gauge = anychart.gauges.linear();
    gauge.data([value, settings.critical]);
    gauge.layout('horizontal').padding(0).margin([0, 20, 0, 20]);

    // Set scale for gauge
    var scale = anychart.scales.linear();
    scale.minimum(0).maximum(settings.maximum).ticks({ interval: 1 });

    // Set axis for gauge
    var axis = gauge.axis(0);
    axis.width('1%').offset('43%').scale(scale).orientation('bottom');
    axis.labels().format('{%Value} x');

    // Create and set bar point
    var barSeries = gauge.bar(0);
    barSeries
      .offset('3%')
      .scale(scale)
      .width('3%')
      .fill('#545f69')
      .stroke('#545f69');

    // Create and set LED point
    var ledPointer = gauge.led(1);
    ledPointer
      .offset('10%')
      .width('30%')
      .size(null)
      .count(settings.count)
      .scale(scale)
      .gap(1)
      .dimmer(function () {
        return '#64b5f6';
      });
    ledPointer.colorScale().colors(['#006c00', '#006c00']);

    if (inverse) {
      ledPointer.dimmer(function () {
        return '#FF0000';
      });
      ledPointer.colorScale().colors(['#64b5f6', '#64b5f6']);
    }

    // Create and set label with actual data
    var labelBar = barSeries.labels();
    labelBar
      .enabled(true)
      .position('center')
      .offsetY('-20px')
      .fontColor('#455a64')
      .fontSize('21px')
      .format('{%Value} Nivel');

    // Set gauge tooltip
    gauge
      .tooltip()
      .useHtml(true)
      .titleFormat('{%Value} Nivel')
      .format(
        'Aceptable: {%Value}  Nivel<br/>' +
        'Maximum on scale: ' +
        settings.maximum +
        ' Nivel'
      );

    return gauge;
    
  }

  // Create gauges
  
// Nivelx[0]= 1;
 //////////


  /////////////
}
);


 // setInterval(update, 3000);

  
///});//////////////////fin reay function

</script>


  <table border=1 width="700px" height="100px" align=center>
     <tr>
         
     <td>
       Nivel de Prevencion 
      
     </td>
     <td>
         
     </td>
     <td>
       Nivel 
   
     </td>
     <td>
       Descripcion  
     </td>
         
     </tr> 
     <tr>
     <td align=center>
       <div id="table_content"></div>  
     </td>
     <td align=center>
       <a href="" id="link"><img src="" id="imagen"></a>  
     </td>
         <td id="Nivel">
       Nivelxz 
       
           
     </td>
     <td id="Descripcion">
       Descripcion  
     </td>
     <td>

    </td>
     </tr> 
 
  </table>
 
 </body>
</html>