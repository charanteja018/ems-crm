<?php

function getProjects($conn){

$query="
SELECT projects.*, clients.client_name
FROM projects
LEFT JOIN clients ON projects.client_id = clients.id
";

$result=mysqli_query($conn,$query);

$projects=[];

while($row=mysqli_fetch_assoc($result)){
$projects[]=$row;
}

return $projects;

}