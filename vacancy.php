<!DOCTYPE html>
<?php   
 session_start();
 error_reporting(0);
 include("connection.php");
?>
<html>
<head>
<title>HUMAN RESOURCE MANAGEMNT SYSTEM  </title>
<meta charset="utf-8">
<link rel="icon" type="image/png" href="images/adi.png"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

<link rel="icon" type="image/png" href="images/adi.png"/>
<!--<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">-->
<link href="layout/styles/layout.css" rel="stylesheet" type="text/css" media="all">

 <!--Add icon library -->
<!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">-->
<link href="styles.php" rel="stylesheet" type="text/css"/>


</head>
<body>
<div id="register">

<style>
#myInput {
  background-image: url('/css/searchicon.png');
  background-position: 10px 10px;
  background-repeat: no-repeat;
  width: 100%;
  font-size: 16px;
  padding: 12px 20px 12px 40px;
  border: 1px solid #ddd;
  margin-bottom: 12px;
}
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
</style>
<style>

* {box-sizing: border-box;}

.input-container {
    display: -ms-flexbox; /* IE10 */
    display: flex;
    width: 100%;
    margin-bottom: 15px;
}

.icon {
    padding: 10px;
    background: dodgerblue;
    color: white;
    min-width: 41px;
    text-align: center;
	height:29px;
	margin-top:0px;
}

.input-field {
    width: 100%;
    padding: 10px;
    outline: none;
}

.input-field:focus {
 
}

/* Set a style for the submit button */
.btn {
    background-color: dodgerblue;
    color: white;
    padding: 15px 20px;
    border: none;
    cursor: pointer;
    width: 100%;
    opacity: 0.9;
}

.btn:hover {
    opacity: 1;
}
</style>
<style>
	h5
	{
	background-color: 	#555;
	height:25px;
	color:#ffdfdf;	
	}
	.form-signin {
            max-width: 250px;
            padding: 6px;
            margin: 0 auto;
            color: #002625;
         }
         
	#right button
	{
		background-color: #047b99;
		color: #fffbfb;
		width: 170px;
		height: 40px;
	
	}
	#right select
	{
		width: 170px;
		height: 30px;
	}
	#right input
	{
		  margin-bottom: 10px;
            border-top-left-radius: 0;
            border-top-right-radius: 0;
          
		width: 170px;
		height: 30px;
	}
	#right h5{
		width: 170px;
	}
#leftt hr{
		color: white;
	}
	#td{
		
		
		font-family:"Time New Roman";
		font-siz:20px;
		color:black;
	}
	
</style>

</head>
<body>
<table id="customers">

  <tr class="header">
    
	    <th>Company name</th>
    <th>Position name</th>
	 <th>Department</th>
	 <th>Gender	</th>
	 <th>Status	</th>
    <th>Salary</th>
	   <th>Amount</th>
    <th>Skill</th>
	 <th>Evidence</th>
	 	 <th>Position Behavior</th>
		  <th>Benefit</th>
	<th>Registration place</th>
	<th>Registration Deadline</th>
  </tr>
<?php
include ("connection.php");
$result = mysql_query("SELECT * FROM vacancy where Status='open' and  Vacancy_position='new assigned'");
$num=mysql_num_rows($result);
if($num==0){
	echo "<font color=red size=4>There is no new vacancy</font>";
}
while($row = mysql_fetch_array($result))
  {
	  


$c=$row['Campany_name'];
$Position_name=$row['Position_name'];
$department=$row['Department'];
$gender=$row['Gender'];
$l=$row['Level'];
$Salary=$row['Salary'];
$Amount=$row['Amount'];
$Skill=$row['Skill'];
$e=$row['Evidence'];
$p=$row['Position_behavior'];
$b=$row['Benefit'];
$Registration_place=$row['Registration_place'];
$Registration_date=$row['Registration_date'];
$date=date_create(date('Y-m-d'));
$ex=date_create($row['Registration_date']);

if($date>=$ex){
mysql_query("update vacancy set Status='closed' where ID='$Number'");
 //echo'<meta content="1";vacancy.php" http-equiv="refresh" />';
}
 if($ex>$date){
mysql_query("update vacancy set Status='open' where ID='$Number'");
 //echo'<meta content="1;vacancy.php" http-equiv="refresh" />';
}
?>
<tr>


<td id="td"><?php echo $c;?></td>
<td id="td"><?php echo $Position_name;?></td>
<td id="td"><?php echo $department;?></td>
<td id="td"><?php echo $gender;?></td>
<td id="td"><?php echo $l;?></td>
<td id="td"><?php echo $Salary;?></td>
<td id="td"><?php echo $Amount;?></td>
<td id="td"><?php echo $Skill;?></td>	
<td id="td"><?php echo $e;?></td>
<td id="td"><?php echo $p;?></td>
<td id="td"><?php echo $b;?></td>
<td id="td"><?php echo $Registration_place;?></td>	
<td id="td"><?php echo $Registration_date;?></td>						
						

		</tr>
<?php
  }
  
print( "</table>");
mysql_close();
?>

<?php
include ("connection.php");
$result = mysql_query("SELECT * FROM vacancy where Status='open' and  Vacancy_position='new assigned'");
$num=mysql_num_rows($result);
if($num>=1){
//echo "<li class='active'><a  href='apply.applicant.php'  target='content'><font size=4> <i class='fa fa-pencil-square-o icon'>&nbsp;&nbsp;&nbsp;Sign up</i></font></a></li>";	
//echo"<br>";

echo "<li class='active'><a  href='verify/index.php'  target='content'><font size=4> <i class='fa fa-pencil-square-o icon'>&nbsp;&nbsp;&nbsp;Sign up</i></font></a></li>";	

}
?>

</div>
<br>
<!--&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="index.php"> <i class="fa fa-mail-reply icon">&nbsp;&nbsp;&nbsp;&nbsp;Back</i></a>
-->
</body>
</html>
