<?php
/*
  Cookies
  --------setcookies(Name[Required] , value , Expire , Path , Domain , Secure , Http_only)
 ------------- (Name[Required] 
---------------  value 
  ---------------Expire  // the session end when closed the browser
 --------------- Path 
 --------------- Domain 
 ---------------- Secure 
---------------  Http_only
*/
setcookie("style[color]" , "dark");
setcookie("style[font]" , "Tahoma");
setcookie("style[layer]" , "boxed");
echo '<pre>';
print_r($_COOKIE);
echo '</pre>';
echo '<br>';
if (isset($_COOKIE["style"])) {
    echo $_COOKIE["style"]["color"];
} else {
    echo "thank you";
}

/*
Cookies
----Modify
----Delete
----Add Array
*/
/* 
  Cookies
  ------practice
*/
if (isset($_COOKIE["background"])) {
    echo "<style>body { background-color: " . $_COOKIE["background"] . " }</style>";
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    setcookie("background" , $_POST["bg-color"] , strtotime("+1 year")); // TO change background the browser
    
    header("location: " . $_SERVER["REQUEST_URL"]); // to change background auto without refresh
}
?>

<form action="" method = "POST">
    <input type="color" name = "bg-color">
    <input type="submit" value="Choose Color">
</form>