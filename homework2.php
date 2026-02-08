<?php
echo "<!doctype html>";
echo "<html lang=\"en-US\">";
echo "<head>";
echo "<meta charset=\"utf-8\">";
echo "<title>Welcome to my Personal Home Page</title>";
echo "</head>";
echo "<body>";
echo "<header><h1>Welcome to my Personal Home Page</h1></header>";
echo "<p>I am using Hyper Text Markup Language.<br />";
echo "I am not using Netscape Navigator to make my website.<br />";
echo "Netscape Navigator is no longer available for the Macintosh operating system.<br />";
echo "Netscape Navigator for the Macintosh was discontinued " 
$sunset = date_create('2008-03-01');
$today = new DateTime("now");
$interval = date_diff($sunset, $today);
echo $interval->format('%R%a days ago.');
echo " Sad!<br /></par>";
echo "<a href=\"https://www.versionmuseum.com/history-of/netscape-browser\">Click here to look at the Netscape Navigator interface.</a>";
echo "</body>";
echo "</html>";
?>
