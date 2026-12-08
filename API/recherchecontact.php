 <?php

$varrRep = array ();
$vrecu = file_get_contents('php://input');
$varrRecu =json_decode($vrecu   ,true);


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "contact";


// Create connection
$conn = new mysqli($servername, $username, "", $dbname);
  

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
/*  */
//INSERT TO mampiditra azy ao anatinle tableau bdb 
$stmt = $conn->prepare("INSERT INTO tablecont(     
	CT_nom,
	CT_prenom,
	CT_email,
	CT_phone,
	CT_message
	)
  VALUES   (?,?,?,?,?)");
  //bind_param identifiena anle zavatra ilaina anaty db
$stmt->bind_param("sssss",
  $CT_nom ,
  $CT_prenom,
  $CT_email,
  $CT_phone,
  $CT_message
  );

//avadika aray
  $CT_nom = $varrRecu["nom"];
  $CT_prenom= $varrRecu["prenom"] ;
  $CT_email= $varrRecu["email"] ;
  $CT_phone= $varrRecu["phone"];
  $CT_message= $varrRecu["msg"];

  $stmt->execute();
			
			 echo "New records created successfully"; 

			$stmt->close();
			$conn->close();



?>