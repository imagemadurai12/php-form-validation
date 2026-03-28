<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>

    <?php

    if(isset($_GET['submit']))
    {
        $uname=$_GET['uname'];
        $fname=$_GET['fname'];
        $lname=$_GET['lname'];
        $uemail=$_GET['uemail'];
        $pwd=$_GET['upwd'];
        $cpwd=$_GET['ucpwd'];
        $unumber=$_GET['unumber'];
        $ustate=$_GET['ustate'];
        if(isset($_GET['ugender']))
        {
            $ugender=$_GET['ugender'];
        }
        else{
            $ugender="";
        }

        $errno=0;
        $errMsg="<ul>";
        
        // username
        if(empty($uname))
        {
            $errno++;
            $errMsg = $errMsg."<li>Enter the username</li>";
        }
        else if(strlen($uname)>30){
            $errno++;
            $errMsg = $errMsg."<li>Username is allowed below 30 charcters only</li>";
        }
        else{
            $namePatt='/^[a-zA-Z ]{3,30}$/';
            if(!preg_match($namePatt,$uname))
            {
                $errno++;
                $errMsg = $errMsg."<li>Enter the Username properly</li>";
            }
        }

        // firstname
        if(empty($fname))
        {
            $errno++;
            $errMsg = $errMsg."<li>Enter the firstname</li>";
        }
        else if(strlen($fname)>30){
            $errno++;
            $errMsg = $errMsg."<li>firstname is allowed below 30 charcters only</li>";
        }
        else{
            $namePatt='/^[a-zA-Z ]{3,30}$/';
            if(!preg_match($namePatt, $fname))
            {
                $errno++;
                $errMsg = $errMsg."<li>Enter the firstname properly</li>";
            }
        }

        // lastname
        if(empty( $lname))
        {
            $errno++;
            $errMsg = $errMsg."<li>Enter the lastname</li>";
        }
        else if(strlen($lname)>30){
            $errno++;
            $errMsg = $errMsg."<li>lastname is allowed below 30 charcters only</li>";
        }
        else{
            $namePatt='/^[a-zA-Z ]{1,30}$/';
            if(!preg_match($namePatt, $lname))
            {
                $errno++;
                $errMsg = $errMsg."<li>Enter the lastname properly</li>";
            }
        }
        
        
        // Email
        if(empty($uemail))
        {
            $errno++;
            $errMsg = $errMsg."<li>Enter the Email</li>";
        }
        else{
            $emailpattern = '/^([a-z]+)(\.[a-z0-9]+)*@[a-z0-9]+((\.)[a-z]{2,6}){0,2}$/i';
            if(!preg_match($emailpattern,$uemail))
            {
                $errno++;
                $errMsg = $errMsg."<li>Enter the Email properly</li>";
            }
        }


        // Password
        if(empty($pwd))
        {
            $errno++;
            $errMsg = $errMsg."<li>Enter the Password</li>";
        }
        else{
            if(strlen($pwd)<8)
            {
                $errno++;
                $errMsg = $errMsg."<li>Password must need 8 Chacaters</li>";
            }
        }


        // Confirm Password
        if(empty($cpwd))
        {
            $errno++;
            $errMsg = $errMsg."<li>Enter the Confirm password</li>";
        }
        else{
            if(strcmp($pwd,$cpwd) !== 0)
            {
                $errno++;
                $errMsg = $errMsg."<li>Password not match</li>";
            }
        }


        // Mobilenumber
        if(empty($unumber))
        {
            $errno++;
            $errMsg = $errMsg."<li>Enter the Mobilenumber</li>";
        }
        else{
            $mob_pattern ='/^((\+)?[9][1](\s)?(\-)?(\s)?)?[6789]\d{9}$/';
            if(!preg_match($mob_pattern,$unumber))
            {
                $errno++;
                $errMsg = $errMsg."<li>Enter the Mobilenumber properly</li>";
            }
        }

        // State
        if($ustate == 0)
        {
            $errno++;
            $errMsg = $errMsg."<li>Select the State</li>";
        }

        // Gender
        if(empty($ugender))
        {
            $errno++;
            $errMsg = $errMsg."<li>Select the Gender</li>";
        }


        // Error message
        $errMsg=$errMsg."</ul>";

        if($errno>=1)
        {
            echo "<div class='danger'> You have $errno error. <br> $errMsg </div>";
        }
        else{
            echo "<div class='success'> Your Form Submitted Successfully !!! </div>";
        }

    }

    
    ?>


    <div id="formContainer">
        <h1> Register your bookmytrip account! </h1>
        <form method="GET" action="">
            <!-- username -->
            <label> Username </label>
            <input type="text" placeholder="Type your username (Eg., johnsmith123)"  
            value="<?php if(isset($uname)){ echo $uname; } ?>"
            name="uname" />
            
            
            <!-- firstname -->
            <label> First Name </label>
            <input type="text" placeholder="Type your First Name (Eg., John)" 
            value="<?php if(isset($fname)){ echo $fname; } ?>"
            name="fname" />
            
            
            <!-- lastname -->
            <label> Last Name </label>
            <input type="text" placeholder="Type your Last Name (Eg., Smith)" 
            value="<?php if(isset($lname)){ echo $lname; } ?>"
            name="lname" />
            
            
            <!-- email -->
            <label> Email </label>
            <input type="text" placeholder="Type your email (Eg., johnsmith@gmail.com)" 
            value="<?php if(isset($uemail)){ echo $uemail; } ?>"
            name="uemail" />
            
            
            <!-- password-->
            <label> Password </label>
            <input type="password" placeholder="Type a strong password" name="upwd" 
            value="<?php if(isset($pwd)){ echo $pwd; } ?>"
            />
            
            
            <!-- confirm password-->
            <label> Confirm Password </label>
            <input type="password" placeholder="Retype your password" name="ucpwd"
            value="<?php if(isset($cpwd)){ echo $cpwd; } ?>"
            />
            
            
            <!-- phone number-->
            <label> Phone Number </label>
            <div class="phone-prefix"> +91 </div><input id="phone" type="text" placeholder="Enter your phone number (Eg. 9655XXXXXX)" name="unumber" 
            value="<?php if(isset($unumber)){ echo $unumber; } ?>"
            />  
            
            
            <!-- state-->
            <label> State </label>
            <select name="ustate">
                <option value="0"> -- Choose a state -- </option>
                <option value="Tamilnadu" 
                <?php echo ((isset($ustate)) && $ustate == "Tamilnadu") ? "selected" : "0";  ?> > Tamil Nadu </option>
                <option value="Karnataka" 
                <?php echo ((isset($ustate)) && $ustate == "Karnataka") ? "selected" : "0";  ?> > Karnataka </option>
                <option value="Kerala" 
                <?php echo ((isset($ustate)) && $ustate == "Kerala") ? "selected" : "0";  ?> > Kerala </option>
                <option value="Andhra" 
                <?php echo ((isset($ustate)) && $ustate == "Andhra") ? "selected" : "0";  ?> > Andhra </option>
                <option value="Maharashtra" 
                <?php echo ((isset($ustate)) && $ustate == "Maharashtra") ? "selected" : "0";  ?> > Maharashtra </option>
            </select>
            
            
            <!-- gender-->
            <label> Gender </label>
            <input type="radio" name="ugender" value="Male" 
            <?php echo (isset($ugender) && $ugender=="Male") ? "checked" : ""; ?>
            /> Male
            <input type="radio" name="ugender" value="Female" 
            <?php echo (isset($ugender) && $ugender=="Female") ? "checked" : ""; ?>
            /> Female
            <br />


            <input type="submit" name="submit" value="Register" />
        </form>
    </div>


</body>

</html>