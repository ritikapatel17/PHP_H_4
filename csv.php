<?php 
include 'db.php';

header('Content-type:text/csv');
header('Content-disposition:attachment; filename=emp1.csv');

$output=fopen('php://output', 'w');
fputcsv($output,array('EID','EName','Department','Designation','Salary','JoinDate','Email'));

$result=$conn->query('select * from emp1');
while($row=$result->fetch_assoc()){
    fputcsv($output,$row);
}




?>