<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard - Santera Fragrance</title>
<style>
body{font-family:Arial;background:#fff8f2;padding:30px;}
h2{color:#ff7a00;}
.topbar{display:flex;justify-content:space-between;align-items:center;}
.logout{
background:red;
color:white;
padding:6px 10px;
text-decoration:none;
border-radius:4px;
}
.toast{
    position:fixed;
    top:20px;
    right:20px;
    background:#ff7a00;
    color:white;
    padding:10px 20px;
    border-radius:6px;
    opacity:0;
    transition:0.5s;
}
.toast.show{
    opacity:1;
}
input{padding:6px;margin:10px 0;width:200px;}
table{width:100%;border-collapse:collapse;background:white;}
th{background:#ff7a00;color:white;padding:10px;}
td{padding:8px;border:1px solid #ddd;text-align:center;}
button{
background:#ff7a00;
color:white;
border:none;
padding:5px 8px;
margin:2px;
cursor:pointer;
}
select{padding:4px;}
canvas{background:white;border:1px solid #ddd;}

.badge{
padding:4px 8px;
border-radius:6px;
color:white;
font-size:12px;
}
.menunggu{background:gray;}
.diproses{background:orange;}
.selesai{background:green;}
.dibatalkan{background:red;}
</style>
</head>
<body>

<div class="topbar">
<h2>Dashboard Admin</h2>
<a href="logout.php" class="logout">Logout</a>
</div>

<input type="text" id="search" placeholder="Search nama..." onkeyup="loadData(1)">

<br><br>

<div id="stats"></div>
<br>
<canvas id="chart" width="600" height="200"></canvas>
<br><br>

<div id="toast" class="toast">Berhasil!</div>
<div id="data">Loading...</div>
<div id="pagination"></div>

<script>

let currentPage = 1;

function showToast(message){
    const toast = document.getElementById("toast");
    toast.innerText = message;
    toast.classList.add("show");
    setTimeout(()=>toast.classList.remove("show"),2000);
}

function loadData(page = 1){
    currentPage = page;
    let search = document.getElementById("search").value;

    fetch(`../api/get_orders.php?page=${page}&limit=5&search=${search}`)
    .then(res=>res.json())
    .then(result=>{

        let html="<table>";
        html+="<tr><th>Kode</th><th>Nama</th><th>Status</th><th>Aksi</th></tr>";

        let stats = {
            Menunggu:0,
            Diproses:0,
            Selesai:0,
            Dibatalkan:0
        };

        result.data.forEach(order=>{

            if(order.status=="Menunggu Pembayaran") stats.Menunggu++;
            if(order.status=="Diproses") stats.Diproses++;
            if(order.status=="Selesai") stats.Selesai++;
            if(order.status=="Dibatalkan") stats.Dibatalkan++;

            html+=`<tr>
                <td>${order.kode_pesanan}</td>
                <td>${order.nama}</td>
                <td>
    <span class="badge ${
        order.status=='Menunggu Pembayaran'?'menunggu':
        order.status=='Diproses'?'diproses':
        order.status=='Selesai'?'selesai':'dibatalkan'
    }">
        ${order.status}
    </span>
    <br>
    <select onchange="updateStatus(${order.id},this.value)">
        <option ${order.status=='Menunggu Pembayaran'?'selected':''}>Menunggu Pembayaran</option>
        <option ${order.status=='Diproses'?'selected':''}>Diproses</option>
        <option ${order.status=='Selesai'?'selected':''}>Selesai</option>
        <option ${order.status=='Dibatalkan'?'selected':''}>Dibatalkan</option>
    </select>
</td>
                <td>
                    <button onclick="deleteOrder(${order.id})">Hapus</button>
                </td>
            </tr>`;
        });

        html+="</table>";
        document.getElementById("data").innerHTML=html;

        document.getElementById("stats").innerHTML=
        `<b>Total Data:</b> ${result.total}`;

        let totalPages = Math.ceil(result.total / result.limit);
        let pagHTML = "";

        for(let i=1;i<=totalPages;i++){
            pagHTML += `<button onclick="loadData(${i})">${i}</button> `;
        }

        document.getElementById("pagination").innerHTML = pagHTML;

        drawChart(stats);
    });
}

function updateStatus(id,status){
    fetch('../api/update_status.php',{
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:`id=${id}&status=${status}`
    })
    .then(res=>res.json())
    .then(result=>{
        if(result.success){
            showToast("Status berhasil diubah"); // 🔥 TAMBAH INI
            loadData(currentPage);
        }
    });
}
function deleteOrder(id){
    if(!confirm("Yakin hapus?")) return;

    fetch('../api/delete_order.php',{
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:`id=${id}`
    })
    .then(res=>res.json())
    .then(result=>{
        if(result.success){
            showToast("Data berhasil dihapus");
            loadData(currentPage);
        }
    });
}

function drawChart(stats){
    let canvas = document.getElementById("chart");
    let ctx = canvas.getContext("2d");

    ctx.clearRect(0,0,600,200);

    let values = Object.values(stats);
    let labels = Object.keys(stats);
    let colors = ["gray","orange","green","red"];

    let max = Math.max(...values,1);

    values.forEach((val,i)=>{
        let height = (val/max)*150;
        ctx.fillStyle = colors[i];
        ctx.fillRect(100*i+50,180-height,50,height);
        ctx.fillStyle = "black";
        ctx.fillText(labels[i],100*i+50,195);
        ctx.fillText(val,100*i+60,170-height);
    });
}

loadData();
setInterval(()=>loadData(currentPage),5000);

</script>

</body>
</html>