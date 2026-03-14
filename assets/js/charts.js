new Chart(document.getElementById("chart"),{

type:"bar",

data:{
labels:["Employees","Clients","Projects"],
datasets:[{
label:"CRM Stats",
data:[20,10,5]
}]
}

});