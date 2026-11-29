<!DOCTYPE html>
<html>
<head>
<title>HUMAN RESOURCE MANAGEMENT SYSTEM </title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">


    <link href="assets/css/icons.css" rel="stylesheet" type="text/css" />

    <script src="assets/js/modernizr.min.js"></script>


</head>
<body>
<div id="register"><?php
// define variables and set to empty values
$sErr=$mErr=$eErr=$fErr=$lErr =$cvErr="";
$a=$b=$c=$d=$e="";
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
   if (empty($_POST["email"]))
     {$eErr = "<b><font color='red'>email is required</font></b>";}
   else
     {
     $c = test_input($_POST["email"]);
     // check if e-mail address syntax is valid
     if (!preg_match('/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/',$c))
       {
       $eErr = "<font color='red'>Invalid email address </font>"; 
       }
     } 
     if (empty($_POST["firstname"]))
     {$fErr = "<b><font color='red'>Please enter you name</font></b>";}
   if (empty($_POST["mname"]))
     {$mErr = "<b><font color='red'>Please enter you middle name</font></b>";}
   if (empty($_POST["lname"]))
     {$lErr = "<b><font color='red'>Please enter you last name</font></b>";}
  if (empty($_FILES["file"]))
     {$cvErr = "<b><font color='red'>No file uploade, please browse your CV</font></b>";}
}
function test_input($data)
{
     $data = trim($data);
     $data = stripslashes($data);
     $data = htmlspecialchars($data);
     return $data;
}
?>
  
<style>
body {font-family: Arial, Helvetica, sans-serif;}

input[type=text], select, input[type=file]{
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
    margin-top: 6px;
    margin-bottom: 16px;
    resize: vertical;
	color:black;
	font-family:"Time New Roman";
	font-size:16px;
}


input[type=submit] {
     background-color: #4CAF50;
    color: white;
    padding: 14px 20px;
    margin: 8px 0;
    border: none;
    cursor: pointer;
    width: 100%;
    opacity: 0.9;
}
input[type=reset] {
     background-color: #4CAF50;
    color: white;
    padding: 14px 20px;
    margin: 8px 0;
    border: none;
    cursor: pointer;
    width: 100%;
    opacity: 0.9;
}

input[type=reset] {
	background-color:red;
	color: white;
    padding: 14px 20px;
    margin: 8px 0;
    border: none;
    cursor: pointer;
    width: 100%;
    opacity: 0.9;
}
input[type=submit]:hover {
    background-color: #45a049;
}
input[type=reset]:hover {
    background-color:#DC143C;
}

label{
	font-family:"Time New Roman";
}
input[type=submit]:hover {
    background-color: #45a049;
}

.container {
    border-radius: 5px;
    background-color: #f2f2f2;
    padding: 20px;
	margin-left:90px;
}
h3
{
	font-family:"Time New Roman";
}
</style>
</head>
<body>

<h3>Apply for computition</h3>

<div class="container">
<form enctype="multipart/form-data" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>"> 
<!--<label for="date"><b><i class='fa fa-calendar icon'></i>&nbsp;&nbsp;Date</b></label>
<input type="text" name="date" size="30"  readonly value="<?php echo date('Y-m-d')?>">
    <label for="fname"><i class='fa fa-user icon'></i>&nbsp;&nbsp;First Name</label>
    <input type="text" id="firstname" name="firstname" placeholder="Your name.."> <span class="error"> <?php echo $fErr;?></span>
<label for="email"><i class='fa fa-user icon'></i>&nbsp;&nbsp;Middle Name</label>
    <input type="text" id="mname" name="mname" placeholder="Your name..." <span class="error"> <?php echo $mErr;?></span>
	
	<label for="email"><i class='fa fa-user icon'></i>&nbsp;&nbsp;Last Name</label>
    <input type="text" id="lname" name="lname" placeholder="Your name..." <span class="error"> <?php echo $lErr;?></span>
	
    <label for="email"><i class='fa fa-envelope icon'></i>&nbsp;&nbsp;Email</label>
    <input type="text" id="email" name="email" placeholder="Your email..."> <span class="error"> <?php echo $eErr;?></span>

   
    <label for="subject"><i class='fa fa-upload icon'></i>&nbsp;&nbsp;Upload CV</label>
    <input id="file" type="file" required size="80" name="file"><span class="error"><?php echo $cvErr;?> </span>

    <input type="submit" name="submit"value="Submit">
	 <input type="reset" name="submit"value="Reset">
  </form>
</div>-->
<form enctype="multipart/form-data" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>"> 
<p>
Send to
<input type="text" name="receiver">
</p>
<p>
subject
<input type="text" name="subject">
</p>
<p>
Message
<textarea type="text" name="message"></textarea>
</p>
<p>
File
<input type="file" name="file">
</p>
<input type="submit" name="submit">
<?php
require('php-mailer-master/PHPMailerAutoload.php');
$sender="zewdush@gmail.com";
$mail = new PHPMailer;

//$mail->SMTPDebug = 3;                               // Enable verbose debug output

$mail->isSMTP();                                      // Set mailer to use SMTP
$mail->Host = 'smtp1.gmail.com';  // Specify main and backup SMTP servers
$mail->SMTPAuth = true;                               // Enable SMTP authentication
$mail->Username = $sender;                // SMTP username
$mail->Password = 'zewdus@!???';                           // SMTP password
$mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
$mail->Port = 587;                                    // TCP port to connect to

$mail->setFrom($sender,'Mailer');    // Add a recipient
$mail->addAddress($_POST["receiver"]);               // Name is optional
$file_name=$_FILES["file"]["name"];
move_uploaded_file($_FILES["file"]["tmp_name"],$file_name);

$mail->addAttachment($file_name);         // Add attachments
$mail->isHTML(true);                                  // Set email format to HTML

$mail->Subject = $_POST["subject"];
$mail->Body    = $_POST["message"];


if(!$mail->send()) {
    echo 'Message could not be sent.';
    echo 'Mailer Error: ' . $mail->ErrorInfo;
} else {
    echo 'Message has been sent';
}



?>
    <?php
	
if($lErr==TRUE)
echo " error please enter valid data";
elseif($mErr==TRUE)
echo "error please enter valid data ";
elseif($fErr==TRUE)
echo "error please enter valid data ";
elseif($eErr==TRUE)
echo "error please enter valid data ";
elseif($sErr==TRUE)
echo "error please enter valid data ";
elseif($cvErr==TRUE)
echo "error please enter valid data ";

else 

	if (isset($_POST['submit']))
		{
		       $file="";
				if($_FILES["file"]["error"]>0){
					
					$file.="No file uploaded";
					
					$file."Eroor Code:".$_FILES["file"]["error"]."<br>";
					echo $file;
					
				}
				
				
				else{
					$file.=
					"Upload:".$_FILES["file"]["name"]."<br>".
					"Type:".$_FILES["file"]["type"]."<br>".
						"Size:".($_FILES["file"]["size"]/1024)."Kb<br>".
					"Temp File:".$_FILES["file"]["tmp_name"]."<br>";
					move_uploaded_file($_FILES["file"]["tmp_name"],
					"uploadCV/".$_FILES["file"]["name"]);
					$file.="file uploaded sucessfully";
				
				}

					$c=$_POST['email'] ;
				$name=$_POST['firstname'];
					$mname=$_POST['mname'];
					
						$lname=$_POST['lname'];
					$files=$_FILES["file"]["name"];
				
				
				
include("connection.php");								
			$insert=mysql_query("insert into  applicant(Fname,Mname,Lname,Email,CV,Status) values('$name','$mname','$lname','$c','$files','uploaded')"); 
			
		if($insert==true)
		{
			echo '<Script>alert("sucessfully uploaded")</script>';
			echo"Thank you&nbsp;&nbsp;".$name." &nbsp;&nbsp;for upload your CV";
			}
		else
		{
			echo '<Script>alert("unsucessful")</script>';
     }
		}
		
		
?>
</body>
</body>
</html>
