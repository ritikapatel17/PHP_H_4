<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        Name:
        <input type="text" name="name">
        <br>
        Department:
        <input type="text" name="depart">
        <br>
        Designation:
        <input type="text" name="designation">
        <br>
        Salary:
        <input type="text" name="sal">
        <br>
        Join Date:
        <input type="date" name="join">
        <br>
        Email:
        <input type="text" name="email">
        <br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>

<?php 
include 'db.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=$_POST['name'];
    $depart=$_POST['depart'];
    $designation=$_POST['designation'];
    $sal=$_POST['sal'];
    $join=$_POST['join'];
    $email=$_POST['email'];

    $sql=$conn->prepare('insert into emp1(ename,department,designation,salary,joindate,email) values(?,?,?,?,?,?)');

    $sql->bind_param('sssdss',$name,$depart,$designation,$sal,$join,$email);

    if($sql->execute()){
        echo 'Data inserted';
    }
    else{
        echo 'Data not inserted';
    }
}




?>