<?php
var_dump(json_validate('{ "test": { "foo": "bar" } }'));
var_dump(json_validate('{ "": "": "" } }'));
require("bbcode.php");
require("img.php");
require("action_page.php");
require("bdlink.css");
ini_set("auto_detect_line_endings", true);
$_files["filesname"]["<img>"]="img";
$_files["filesname"]["bbcode"]="bbcode";
$_files["filesname"]["url"]="url";
var html_link="["img"]link["img"];
var bbcodelink="["url"]link["url"];
var thumballlink="["thumball"]link["thumball"];
// Now I can invoke fgets() on files that contain silly \r line endings. 
$target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

// Check if image file is a actual image or fake image
if(isset($_POST["submit"])) {
  $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
  if($check !== false) {
    echo "File is an image - " . $check["mime"] . ".";
    $uploadOk = 1;
  } else {
    echo "File is not an image.";
    $uploadOk = 0;
  }
}

// Check if file already exists
if (file_exists($target_file)) {
  echo "Sorry, file already exists.";
  $uploadOk = 0;
}

// Check file size
if ($_FILES["fileToUpload"]["size"] > 500000) {
  echo "Sorry, your file is too large.";
  $uploadOk = 0;
}

// Allow certain file formats
if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
&& $imageFileType != "gif" ) {
  echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
  $uploadOk = 0;
}

// Check if $uploadOk is set to 0 by an error
if ($uploadOk == 0) {
  echo "Sorry, your file was not uploaded.";
// if everything is ok, try to upload file
} else {
  if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
    echo "The file ". htmlspecialchars( basename( $_FILES["fileToUpload"]["name"])). " has been uploaded.";
  } else {
    echo "Sorry, there was an error uploading your file.";
  }
}
function chen_link_anh_vo_3_border($htmllink,$urllink,$bbcodelink)
if($htmllink>$urllink&& $urllink>$bbcodelink);
else($bbcodelink>$urllink&&$urllink>$htmllink);
if($htmllink>$urllink&&$urllink>$bbcodelink);
return $htmllink;

$xml_src = 'test.xml'; 
 
// XPath-Querys 
$parent_path = "//parent"; 
$next_path = "//parent/child[@nr='2']"; 
 
// Create a new DOM document 
$dom = new DomDocument(); 
$dom->load($xml_src); 
 
// Find the parent node 
$xpath = new DomXPath($dom); 
 
// Find parent node 
$parent = $xpath->query($parent_path); 
 
// new node will be inserted before this node 
$next = $xpath->query($next_path); 
 
// Create the new element 
$element = $dom->createElement('newnode'); 
 
// Insert the new element 
$parent->item(0)->insertBefore($element, $next->item(0)); 
 
echo $dom->saveXML(); 
$file = "test.txt";
if(is_file($file)) {
  echo ("$file is a regular file");
} else {
  echo ("$file is not a regular file");
}
if($hinhthu1=="linka"&& $hinhthu2=="linkb"){
echo " hình thứ 1 là link a";
}
   $dir = "/images/";

$strings = ["htmllink", "bbcodelink", "urllink"];
$lengths = array_map( function($item) { return strlen($item); } , $strings);
print_r($lengths);
/* a unix-style command line filter to convert uppercase
 * letters at the beginning of paragraphs to lowercase */
$fp = fopen("php://stdin", "r") or die("can't read stdin");
while (!feof($fp)) {
    $line = fgets($fp);
    $line = preg_replace_callback(
        '|<p>\s*\w|',
        function ($matches) {
            return strtolower($matches[0]);
        },
        $line
    );
    echo $line;
}
fclose($fp);
{
$target = "downloads.php";
$link = "downloads";
symlink($target, $link);
echo readlink($link);
}
function lay_id_hinh_anh($htmllink,$bbcodelink) {
  $txt = "";
  $len = count($bbcodelink);
  for($i = 0; $i < $len; $i++) {
    $txt = $txt."Hi, htmllink[$i] $bbcodelink.<br>";
  }
  return $txt;
}
$firstSibling = $newnode->parentNode->firstChild;
// Better:
if( $newnode !== $firstSibling ) {
    $newnode->parentNode->insertBefore( $newnode, $firstSibling );
}
$a = lay_id_hinh_anh("htmllink", "bbcodelink");
echo $a;
{
fscanf(jpeg,%X+);
}
$conn = PDO::connect("mysql:host=localhost;dbname=test;charset=utf8mb4", 'jonhny', 'poiuytr1');

$conn->query('SELECT 42/0');
if ($conn->getWarningCount() > 0) {
    $result = $conn->query("SHOW WARNINGS");
    $row = $result->fetch();
    printf("%s (%d): %s\n", $row[0], $row[1], $row[2]);
}
?>
<script>
var htmlLink = createInputField("HTML Code", '<img src="' + link + '" alt="Uploaded Image">');
var bbcode = createInputField("HTML Code", '<img src="' + link + '" alt="Uploaded Image">'[url]link[/url]);
var thumball = createInputField("HTML Code", '<img src="' + link + '" alt="Uploaded Image">');
wrapper.appenchild(htmllink);
wrapper.appenchild(bbcodelink);
wrapper.appenchild(thumballlink);
return wrapper ;
function createinputfield(labeltext,value){
var createinputfield("htmllink").document.getElementById("htmllink")="htmllink";;
var createinputfield("bbcodelink").document.getElementById("bbcodelink")="bbcodelink";
var createinputfield("urllink").document.getElementById("urllink")="urllink";
document.getElementById("hinhthu1").innerHTML ="hinhthu1";
"Number of images: " + document.images.length;
input.style.height="10px";
input.style.padding="20px";
const element = document.getElementById("customfile");
element.scrollIntoView(myfile);
}
</script>

