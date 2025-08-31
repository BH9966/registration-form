<?php
//Include the file
 include ('Connection.php');
 //declare the valiaables(get the value from input )
  if(isset($_GET['buttn']))  {
    $Full_name = $_GET['Full_name'];
    $Number_of_NIDA = $_GET['NIDA'];
    $Phone_number = $_GET['PHONE'];
    $Date_of_birth =$_GET['DATE'];
    $Gender = $_GET['CHOOSEN_GENDER'];
    $Work = $_GET['WORK'];
    $Ward = $_GET['WARD'];
    $Street = $_GET['STREET'];
    $Nationality = $_GET['NATION'];
    $Date = $_GET['DATES'];

     //validation
    if(empty($Full_name) ||empty($Number_of_NIDA) || empty($Phone_number ) || empty($Date_of_birth) ||
    empty($Gender)||empty($Work )|| empty($Ward )|| empty($Street )|| empty($Nationality )||  empty($Date))
    {$Error ="INPUT THE INFORMATION FIRST!";}else {
        $query= "INSERT INTO details (Full_name, Number_of_NIDA, Phone_number, Date_of_birth, Gender, Work , Ward , Street, 
        Choose_Nationality, Date) VALUES 
        ( '$Full_name', '$Number_of_NIDA', '$Phone_number', '$Date_of_birth','$Gender', '$Work','$Ward','$Street ','$Nationality', '$Date');"; 
 //to run in mysqli      
 if(mysqli_query($conn , $query)) 
        {$MESSAGE = "INFORMATION SENT!!"; 
            }
        else{
            $Error = "ERROR!!";
      }
    }
  }
?>
<html>
    <head><title>FOMU YA WAFANYAKAZI</title>
<style>
    button{
        border-radius:30px;
        background:darkblue;
        Font-size: 1.1em;
        color:white;
        font-weight:500;
        cursor: pointer;
        height:43px;
        width:445px
        
        
    } 
    button:hover{
        opacity:0.8;
      }
    body {
           margin-left:410px;
           color:darkblue;
           background:linear-gradient(#ECEFFE ,#CED6FB);
           background-repeat:no-repeat;
           background-attachment:fixed;
           background-size:100% 100%;
    }
    .pfund{
        background:transparent;
        border-radius:50px;
        
    }
    .form input[type="text"], .form input[type="date"], .form input[type="number"]{
        width:340px;
        height:35px;
        background:transparent;
        font-size:17px;
        font-weight:10px;
        color:black;
        cursor: pointer;
         border-radius:10px;
    }
    .form select{
        width:340px;
        height:35px;
        background:transparent;
        font-size:17px;
        font-weight:10px;
        color:darkblue;
        cursor: pointer;
         border-radius:10px;
    }
    .form fieldset{
        width:550px;
        border-radius:20px;
        border: 2px solid rgba(255,255,255, .5);
        backdrop-filter:blur(20px);
        margin-left:-70px;
        
    }
    .error {
        background:dark;
        color:white;
        width:200px ;
    }
    .message {
        background:darkblue;
        color:white;
        width:350px;
    }
    .fname {
        position:center;
       
    }
    .pfund label, pfund select  {
        font-size:20px;
        font-weight:50px;
    }
</style>
</head>
  <body><form method="get" class="form">
    <h1><u>REGISTRATION FORM</u></h1><br><fieldset class="pfund"><div class="fname">
   <label for="fname">Full name<br><input type="text" id="fname" placeholder="Majina yote" name="Full_name" required></label><br><br>
   <label for="gname">Number of NIDA<br><input type="text" id="gname" placeholder="Nida" name="NIDA" required></label><br><br>
   <label for="hname">Phone number<br><input type="number" id="hname" placeholder="Namba ya simu" name="PHONE" required></label><br><br>
    <label for="pname">Date of birth<br><input type="date" name ="DATE" required></label><br><br>
   <label for="qname">Gender<br>
   MALE<input type="radio" placeholder="jinsia" name="CHOOSEN_GENDER" value="M" checked>
   FEMALE<input type="radio" placeholder="jinsia" name="CHOOSEN_GENDER" value="F" ></label><br><br>
   <label for="kname">Work <br><input type="text" placeholder="kazi" id="kname" name ="WORK" required></label><br><br>
   <label for="lname">Ward<br><input type="text" placeholder="kata"id="lname"  name="WARD" required></label><br><br>
   <label for="mname">Street<br><input type="text" placeholder="mtaa" id="mname"  name="STREET" required></label><br><br>
  <label for="nname"> Choose Nationality
<select name="NATION">  
    <option>None</option>
    <option>KENYA</option>
    <option>UGANDA</option>
    <option>RWANDA</option>
    <option>TANZANIA</option>
    <option>MALAWI</option></label>
</select><br><br>
<label for="oname">Date <input type="date"  name="DATES" requred></label><br><br>
</div>
</fieldset><br>
<button name="buttn">REGISTER</button>
<?php
 if (!empty($Error)) {
    echo ' <div class="error"><h1>'.$Error.'</h1> </div>';
   
 } if (!empty($MESSAGE)) {
    echo'<div class="message"><h1>'.$MESSAGE.'</h1></div>';
 }
?>
  </body>
</form>

  
</html>