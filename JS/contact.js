
function Enregistreo()
{
	let vnom=document.getElementById("idnom").value;
	let vprenom=document.getElementById("idprenom").value;
	let vemail=document.getElementById("idmail").value;
	let vphone=document.getElementById("idphone").value;
	let vmsg=document.getElementById("idmsg").value;
	
	let $vrecu=
	{
		"nom":vnom ,
		"prenom" :vprenom , 
		"email" :vemail,
		"phone" :vphone,
		"msg" :vmsg
		};
	console.log($vrecu);
	//anapotrana anireo amboi ireo anaty console
	
	let vparametre = {
						method :'POST',
						body : JSON.stringify($vrecu)
						
					 };
	
	
	
	fetch ('API/recherchecontact.php' ,vparametre)
.then (reponse => reponse.text())
.then (text =>{
				console.log("j'ai recu:"); 
				//console.log(text);
				
              }).catch ((error)=>{
									console.log("error" +error.message);
			  });
	 
			  
}			  
