<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<style>

body{
    font-family:Arial;
    background:#FFD1DC;
    text-align:center;
}

.container{
    background:white;
    width:60%;
    margin:auto;
    margin-top:40px;
    padding:20px;
    border-radius:10px;
}

button{
    padding:10px;
    margin:10px;
    background:#FF1493;
    color:white;
    border:none;
    cursor:pointer;
}

.page{
    display:none;
}

</style>
</head>
<body>

<div class="container">

<h2>Welcome <?php echo $_SESSION['username']; ?></h2>

<button onclick="showPage('donate')">Donate Blood</button>
<button onclick="showPage('request')">Request Blood</button>
<button onclick="showPage('inventory')">Inventory</button>
<button onclick="showPage('details')">Donor Details</button>

<a href="logout.php">
<button>Logout</button>
</a>

<!-- DONATE -->

<div id="donate" class="page">

<h3>Donate Blood</h3>

<input type="text" id="donorName" placeholder="Name"><br><br>

<select id="donorBloodGroup">
<option>A+</option>
<option>B+</option>
<option>O+</option>
<option>AB+</option>
</select><br><br>

<input type="number" id="donorQuantity" placeholder="Units"><br><br>

<button onclick="donateBlood()">Donate</button>

</div>

<!-- REQUEST -->

<div id="request" class="page">

<h3>Request Blood</h3>

<input type="text" id="receiverName" placeholder="Name"><br><br>

<select id="receiverBloodGroup">
<option>A+</option>
<option>B+</option>
<option>O+</option>
<option>AB+</option>
</select><br><br>

<input type="number" id="receiverQuantity" placeholder="Units"><br><br>

<button onclick="requestBlood()">Request</button>

</div>

<!-- INVENTORY -->

<div id="inventory" class="page">

<h3>Blood Inventory</h3>

<table border="1" width="100%">
<thead>
<tr>
<th>Blood Group</th>
<th>Units</th>
</tr>
</thead>

<tbody id="inventoryData"></tbody>

</table>

</div>

<!-- DETAILS -->

<div id="details" class="page">

<h3>Donor & Requestor Details</h3>

<table border="1" width="100%">
<thead>
<tr>
<th>Name</th>
<th>Type</th>
<th>Blood Group</th>
<th>Units</th>
</tr>
</thead>

<tbody id="detailsData"></tbody>

</table>

</div>

</div>

<script>

let bloodInventory=JSON.parse(localStorage.getItem("bloodInventory")) || {};

let details=JSON.parse(localStorage.getItem("details")) || [];

function showPage(id){

    document.querySelectorAll(".page").forEach(page=>{
        page.style.display="none";
    });

    document.getElementById(id).style.display="block";

    if(id==="inventory"){
        loadInventory();
    }

    if(id==="details"){
        loadDetails();
    }
}

function donateBlood(){

    let name=document.getElementById("donorName").value;
    let group=document.getElementById("donorBloodGroup").value;
    let qty=parseInt(document.getElementById("donorQuantity").value);

    bloodInventory[group]=(bloodInventory[group] || 0)+qty;

    details.push({
        name:name,
        type:"Donor",
        group:group,
        qty:qty
    });

    localStorage.setItem("bloodInventory",JSON.stringify(bloodInventory));

    localStorage.setItem("details",JSON.stringify(details));

    alert("Donation Successful");
}

function requestBlood(){

    let name=document.getElementById("receiverName").value;
    let group=document.getElementById("receiverBloodGroup").value;
    let qty=parseInt(document.getElementById("receiverQuantity").value);

    if(!bloodInventory[group] || bloodInventory[group]<qty){

        alert("Insufficient Blood Units");
        return;
    }

    bloodInventory[group]-=qty;

    details.push({
        name:name,
        type:"Requestor",
        group:group,
        qty:qty
    });

    localStorage.setItem("bloodInventory",JSON.stringify(bloodInventory));

    localStorage.setItem("details",JSON.stringify(details));

    alert("Request Successful");
}

function loadInventory(){

    let data="";

    for(let group in bloodInventory){

        data += `
        <tr>
            <td>${group}</td>
            <td>${bloodInventory[group]}</td>
        </tr>`;
    }

    document.getElementById("inventoryData").innerHTML=data;
}

function loadDetails(){

    let data="";

    details.forEach(d=>{

        data += `
        <tr>
            <td>${d.name}</td>
            <td>${d.type}</td>
            <td>${d.group}</td>
            <td>${d.qty}</td>
        </tr>`;
    });

    document.getElementById("detailsData").innerHTML=data;
}

</script>

</body>
</html>