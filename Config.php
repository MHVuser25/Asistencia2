<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<title>Configuracion</title>

<!-- CSS -->
<style>
.myForm {
font-family: "Lucida Sans Unicode", "Lucida Grande", sans-serif;
font-size: 0.8em;
width: 20em;
padding: 1em;
border: 1px solid #ccc;
}

.myForm * {
box-sizing: border-box;
}

.myForm fieldset {
border: none;
padding: 0;
}

.myForm legend,
.myForm label {
padding: 0;
font-weight: bold;
}

.myForm label.choice {
font-size: 0.9em;
font-weight: normal;
}

.myForm input[type="text"],
.myForm input[type="tel"],
.myForm input[type="email"],
.myForm input[type="datetime-local"],
.myForm select,
.myForm textarea {
display: block;
width: 100%;
border: 1px solid #ccc;
font-family: "Lucida Sans Unicode", "Lucida Grande", sans-serif;
font-size: 0.9em;
padding: 0.3em;
}

.myForm textarea {
height: 100px;
}

.myForm button {
padding: 1em;
border-radius: 0.5em;
background: #eee;
border: none;
font-weight: bold;
margin-top: 1em;
}

.myForm button:hover {
background: #ccc;
cursor: pointer;
}
</style>

</head>
<body>

<form class="myForm" align=center method="get" enctype="application/x-www-form-urlencoded" action="/scanner.cfm">

<p>
<label>Denominacion de Automovil
<input type="text" name="customer_name" required>
</label> 
</p>
<p>
<label>Fecha de Escaneo
<input type="datetime-local" name="pickup_time" required>
</label>
</p>

<fieldset>
<legend>Select Scanner </legend>
<p><label class="choice"> <input type="radio" name="taxi" required value="car"> Scanner ELM327 </label></p>
<p><label class="choice"> <input type="radio" name="taxi" required value="car"> Scanner MicroPod I </label></p>
<p><label class="choice"> <input type="radio" name="taxi" required value="car"> Scanner MicroPod II </label></p>

</fieldset>


<p>
<label>MODELO 
<select id="protocolo" name="pickup_place">
<option value="" selected="selected">Select One</option>
<option value="TOYOTA " > Toyota YARIS </option>
<option value="HYUNDAI " > Hyundai ATOS i10 </option>
<option value="MITSUBISHI " > Mitsubishi Pajero </option>
</select>
</label> 
</p>

<p>
<label>AÑO DE VEHICULO 
<select id="Year" name="pickup_place">
<option value="" selected="selected">Select One</option>
<option value="TOYOTA " > 2005 </option>
<option value="HYUNDAI " > 2006   </option>
<option value="MITSUBISHI " > 2007  </option>
</select>
</label> 
</p>



<p>
<label>PROTOCOLO 
<select id="protocolo" name="pickup_place">
<option value="" selected="selected">Select One</option>
<option value="ISO" >SAE J1850 PWM</option>
<option value="JAE" >ISO 9141-2 </option>
<option value="CAN" >ISO 14230-4 KWP</option>
<option value="CAN" >ISO 15765-4 CAN</option>
</select>
</label> 
</p>

<p><button> CONECTAR </button></p>

</form>

</body>
</html>