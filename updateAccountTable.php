<!DOCTYPE html>
<?PHP
session_start();
	
?>
<html>
<head>
<title>HUMAN RESOURCE MANAGEMENT SYSTEM  </title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

<link href="assets/css/icons.css" rel="stylesheet" type="text/css" />

  
</head>
<body>

<style>
#customers {
    font-family: "Time New Roman";
    border-collapse: collapse;
    width: 100%;
}

#customers td, #customers th {
    border: 1px solid #ddd;
    padding: 8px;
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color:#ddd;}

#customers th {
    padding-top: 12px;
    padding-bottom: 12px;
    text-align: left;
    background-color: #576675	;
    color: white;
}
.icon {
    padding: 6px;
    background: dodgerblue;
    color: white;
    min-width: 21px;
    text-align: center;
	height:16px;
	margin-top:0px;
}
.block {
    padding: 6px;
    background: #DC143C;
    color: white;
    min-width: 21px;
    text-align: center;
	height:16px;
	margin-top:0px;
}
.check {
    padding: 6px;
    background: #4CAF50;
    color: white;
    min-width: 21px;
    text-align: center;
	height:16px;
	margin-top:0px;
}
</style>
<div id="register"><p align="center"><font size="5" color="#181e4e"><b> Block/Active User Account</b></font></p>
	<form method="get">
<?php
//connects to database
include "connection.php";
//retrieve data from database
$result = mysql_query("SELECT * from user c,useraccount a where c.userid=a.userid");

Print "<table border id='customers' cellpadding=3 width='100%'>";
print"<tr style='background-color:#22696f;color: #fffbfb'>";
print"<th> User ID</th>";

print"<th> User Name</th>";
print"<th> User Type</th>";
print"<th> Status</th>";
print"<th> Action</th>";
//print"<th> Update</th>";
print"</tr>";
Print "<tr>";
while($row = mysql_fetch_array($result))
{
Print "<td>" . $row['userid'] . "</td>";
Print "<td>" . $row['UserName'] . "</td>";
Print "<td>" . $row['Role'] . "</td>";
$s=$row['Status'];
if($s==1){
print "<td>"."Active";
}
else
{
	print "<td>"."Blocked";
}
if($s==1){
Print "<td>" . "<a href='acc.php?action=edit&userid=" . $row['userid'] . "'><i class='fa fa-trash block'>&nbsp;&nbsp;Block</i></a>" . "</td>";
}

if($s==0){
Print "<td>" . "<a href='acc.php?action=edit&userid=" . $row['userid'] . "'><i class='fa fa-check check'>&nbsp;&nbsp;Activate</i></a>" . "</td>";
}
//Print "<td>" . "<a href='edit1.php?action=edit&userid=" . $row['userid'] . "'><i class='fa fa-edit icon'>&nbsp;&nbsp;Edit</i></a>" . "</td>";
Print "</tr>";
}
echo "</table>";

?>
</div>
</form>
</body>
</html>
