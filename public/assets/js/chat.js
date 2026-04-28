let displayMsg = $("#sezione3");
let arr = [];
let ciclo = setInterval(conteggio, 5000);
let num = document.getElementById('num');
let activeMittente = null;
let activeDestinatario = null;
const chatRoot = document.getElementById('contenitore');
const idProfilo = Number(chatRoot.dataset.userId);
const baseUrl = chatRoot.dataset.baseUrl;

let refreshConversazione = setInterval(function() {
	let messaggioInput = document.getElementById('messaggio');
	let utenteStaScrivendo = messaggioInput === document.activeElement && messaggioInput.value.trim() !== '';

	if (utenteStaScrivendo) {
		return;
	}

	if (activeMittente !== null && activeDestinatario !== null) {
		visualizzaMsg(activeMittente, activeDestinatario, true);
	}
}, 5000);

//(es..Marco->Matteo)idDestinatario = 1 / idMittente = 4.
async function contatti(){
 let sezione = document.getElementById('sezione');
 //let idProfilo = '<?php echo $_SESSION['id_contatto']; ?>';
 let idNumProfilo = +idProfilo;
 let url = baseUrl + '/api/contacts-list.php';
 let response = await fetch(url, {
	 method:'POST',
	 headers: new Headers({
            'Content-type': 'application/json; charset=UTF-8'
        }),
	 body: JSON.stringify({"idDestinatario":idNumProfilo})
 });
 let richiestoObj = await response.json();
 //console.log(richiestoObj);
 let arrDiv = [];
 let arrNode = [];
 $.each(richiestoObj, function(key,value){
	 //console.log(richiestoObj);
	let datiRichiesti = richiestoObj[key];
	//console.log(datiRichiesti);
	let name = datiRichiesti.nominativo;
	let onlyName = datiRichiesti.nome;
	//console.log(typeof(onlyName));
	let idMit = datiRichiesti.idMittente;
	let idDes = datiRichiesti.idDestinatario;
	//let idProfilo = '<?php echo $_SESSION['id_contatto']; ?>';
	//console.log(idProfilo); // string
	let idNumProfilo = +idProfilo; // number
	//console.log(idMit);
	let nomeDest = datiRichiesti.nomeDestinatario;
	//console.log(nomeDest);
	//console.log(idMit);
	let singoloConteggio = datiRichiesti.singolo_conteggio;
	console.log(singoloConteggio);
	let msg = datiRichiesti.testo;
	let orario = datiRichiesti.data;
	arr.push(singoloConteggio);
	let newDiv = $("<div></div>");
	$(newDiv).attr('class', 'contact-card');
	$(newDiv).attr('id',idMit);
	$(newDiv).html('<a href="#" class="contact-link" data-mittente="'+idDes+'" data-destinatario="'+idMit+'"><span class="contact-avatar">'+name.charAt(0).toUpperCase()+'</span><span class="contact-name">'+name+'</span><span class="contact-badge" id="badgeSingolo"></span></a>');
	$(newDiv).appendTo(sezione); 
	arrDiv.push(newDiv);
		});
		 let badgeSingolo =document.querySelectorAll('#badgeSingolo');
		 $.each(richiestoObj, function(key,value){
			 //console.log(richiestoObj[key]);
			 $.each(badgeSingolo, function(chiave,valore){
				 if(key==chiave){
					 //$(badgeSingolo[chiave]).html(''+arr[key]+''+badgeSingolo[chiave]); // DA RISOLVERE CON JQUERY
					 badgeSingolo[chiave].innerHTML = ''+arr[key]+''+badgeSingolo[chiave].innerHTML;
				 }
			 });
		 });
}

contatti();

let formContatti = document.getElementById('formContatti');
formContatti.addEventListener('submit', function(evento){
	evento.preventDefault();
	$('#sezione').html('');
	let formattedFormData = new FormData(formContatti);
	selezionaContatti(formattedFormData);
});

document.getElementById('sezione').addEventListener('click', function(evento) {
	let contactLink = evento.target.closest('.contact-link');

	if (!contactLink) {
		return;
	}

	evento.preventDefault();
	visualizzaMsg(Number(contactLink.dataset.mittente), Number(contactLink.dataset.destinatario));
});

async function selezionaContatti(formattedFormData){
 let sezione = document.getElementById('sezione');	
 let formObj = Object.fromEntries(formattedFormData); 
 //console.log(formObj);
 let formObj2 = JSON.stringify(formObj);
 //console.log(formObj2);
 let inpContatto = $('#idInfo');
 let filter=inpContatto.val().toUpperCase();
 let contatto = formObj.idInfo;
 //let idProfilo = '<?php echo $_SESSION['id_contatto']; ?>';
 let idNumProfilo = +idProfilo;
 let datiJsn = JSON.stringify({"nome":contatto, "idDestinatario":idNumProfilo});
 let url = baseUrl + '/api/contacts-search.php';
 let response = await fetch(url, {
   method : 'POST' , 
   headers: new Headers({
            'Content-type': 'application/json; charset=UTF-8'
        }),
   body : datiJsn   
 });
 let richiestoObj = await response.json();
 //console.log(richiestoObj);
 let arrDiv = [];
 let arrNode = [];
 $.each(richiestoObj, function(key,value){
	let datiRichiesti = richiestoObj[key];
	let name = datiRichiesti.nome;
	let idMit = datiRichiesti.idMittente;
	let contatto = datiRichiesti.nominativo;
	//console.log(contatto);	
	let idDest = datiRichiesti.idDestinatario;
	//console.log(idDest);
	//console.log(idMit);
	let singoloConteggio = datiRichiesti.singolo_conteggio;
	let msg = datiRichiesti.testo;
	let orario = datiRichiesti.data;
	arr.push(singoloConteggio);
	//$(sezione).html('');
	let newDiv = $("<div></div>");
	$(newDiv).attr('class', 'contact-card');
	$(newDiv).attr('id',idMit);
	$(newDiv).html('<a href="#" class="contact-link" data-mittente="'+idDest+'" data-destinatario="'+idMit+'"><span class="contact-avatar">'+contatto.charAt(0).toUpperCase()+'</span><span class="contact-name">'+contatto+'</span><span class="contact-badge" id="badgeSingolo"></span></a>');
	$(newDiv).appendTo(sezione); 
	arrDiv.push(newDiv);
		});
	let badgeSingolo =document.querySelectorAll('#badgeSingolo');
		 $.each(richiestoObj, function(key,value){
			 //console.log(richiestoObj[key]);
			 $.each(badgeSingolo, function(chiave,valore){
				 if(key==chiave){					 
					 badgeSingolo[chiave].innerHTML = ''+arr[key]+''+badgeSingolo[chiave].innerHTML;
				 }
			 });
		 });	
}
		
async function conteggio(contatto){
 contatto = idProfilo;
 //console.log(contatto);
 let url = baseUrl + '/api/messages-count.php';
 let response = await fetch(url, {
	 method:'POST',
	 body: JSON.stringify({"idDestinatario":contatto})
 });
 let countObj = await response.json();
 //console.log(countObj);
 $.each(countObj, function(key,value){
   let numCount = countObj[key];
   //console.log(numCount);
   let numBadge = numCount.Conteggio;	
   //console.log(numBadge);
	let control = numBadge;
	$(num).html(control);
	  });
}

//conteggio();

function visualizzaMsg(idMitte,idDesti, refreshAutomatico = false){ 
  activeMittente = idMitte;
  activeDestinatario = idDesti;
  //displayMsg.scroll(0, 800);
  console.log(idDesti); // number
  console.log(idMitte); // number  
  let jqxhr = $.ajax({
	  type : "POST",
	  url : baseUrl + "/api/messages-list.php",
	  data : "idMittente="+idMitte+"&idDestinatario="+idDesti
  });
  jqxhr.done(function(risposta){
	  //console.log('ciSono');
	  let visualizzaObj2 = Object.values(risposta);
	  //console.log(risposta);
	  let testoArrIn = [];
	  let testoArrOut = [];
	  let testoArr = [];
	  let dataArr = [];
	  $.each(visualizzaObj2, function(key,value){
		 let datiRichiesti = visualizzaObj2[key];
		 let message = datiRichiesti.testo;
		 let idDest = datiRichiesti.idDestinatario;
		 let nomin = datiRichiesti.nominativo;
		 console.log(nomin);
		 let letto = datiRichiesti.letto;
		 ////////// Qui si gestisce il div display che informa quale contatto si è cliccato per visualizzare i messaggi in ed out.
		if(idDest==idDesti){
		 //console.log(nomin);
		   $('#demo2').html('');
		   let contattoSelected = $("<div></div>");	
		   $(contattoSelected).attr('class', 'selected-contact-card'); 
		   $(contattoSelected).html('<span class="selected-avatar">'+nomin.charAt(0).toUpperCase()+'</span><span><strong>'+nomin+'</strong><small>Conversazione attiva</small></span>');  					         
		   $(contattoSelected).appendTo('#demo2'); 
		}
		////////////		 		 	 		 		 		 		 
		 let orario = datiRichiesti.data;
		 let nuovoOrario = new String(orario);
		 //console.log(nuovoOrario);
		 dataArr.push(nuovoOrario); 
		 //console.log(dataArr);
		 let formScrivi = document.getElementById('formScrivi');
		 document.getElementById('idDestin').value = idDesti;
		 document.getElementById('idContatto').value = idMitte;
		 formScrivi.style.display = "flex";
		 if (!refreshAutomatico) {
		   formScrivi.scrollIntoView(false); // è come un'ancora al form
		 }
		 $(displayMsg).html(''); // svuoto il div per ripopolarlo					
			 let msg = '';		 		 
			  if(idDest==idDesti){	 		
				let spunta = letto==1 ? '<span class="bi bi-check green-color"></span>' : '<span class="bi bi-check grey-color"></span>';
				let msgOut = '<div class="message-row outgoing"><div class="message-bubble"><p>'+message+'</p><span class="message-meta">'+nuovoOrario+' '+spunta+'</span></div></div>';
				//console.log(msgOut);
				msg+=msgOut;
			    testoArr.push(msg);   
				//console.log(testoArr);
				$.each(testoArr, function(i,ele){
					//$(testoArr[i]).appendTo(displayMsg);	
					$(displayMsg).append(testoArr[i]);	
				  }); 
			 }			 	
			  if(idDest==idMitte){	
				if(message!= null){ // i msg NULL che servono a visualizzare tutti i contatti non vengono visualizzati
				let msgIn = '<div class="message-row incoming"><div class="message-bubble"><p>'+message+'</p><span class="message-meta">'+nuovoOrario+'</span></div></div>';			
				msg+=msgIn;
			    testoArr.push(msg);			      
				//console.log(testoArr);
				$.each(testoArr, function(i,ele){					
					//$(testoArr[i]).appendTo(displayMsg);	
				    $(displayMsg).append(testoArr[i]);			
				 });
				}				 
			 }	
	 $(formScrivi).appendTo(displayMsg);
	 //console.log(arr);	 	 
	  }); 	  
  }).fail(function(){ 
     alert("Chiamata fallita!!!");
   }); 
}

let formScrivi = document.getElementById('formScrivi');
formScrivi.addEventListener('submit', function(evento){
	evento.preventDefault();
	let formattedFormData2 = new FormData(formScrivi);
	scrivi(formattedFormData2);
});

async function scrivi(formattedFormData2){
 //console.log(formattedFormData2);
 let formObj = Object.fromEntries(formattedFormData2); 
 //console.log(formObj);
 let dati = new URLSearchParams(formattedFormData2);
 //console.log(dati);
 let formObj2 = JSON.stringify(formObj);
 //console.log(formObj2);
 let destinatario = Number(formObj.idDestin);
 let mittente = Number(formObj.idContatto);
 let msg = formObj.messaggio;
 let datiJsn = JSON.stringify({"idContatto":mittente,"idDestin":destinatario,"messaggio":msg});
 //console.log(datiJsn);
 let url = baseUrl + '/api/messages-send.php';
 let response = await fetch(url, {
   method : 'POST',
   body : datiJsn  
 });
let datiRichiesti = await response.json();
//console.log(datiRichiesti);
//console.log('ciao');
let messaggio = datiRichiesti.messaggio;
//console.log(messaggio);
document.getElementById('messaggio').value = '';
let newDiv = $("<div></div>");
$(newDiv).attr('class', 'message-row outgoing');
let now = 'adesso';
$(newDiv).html('<div class="message-bubble"><p>'+messaggio+'</p><span class="message-meta">'+now+' <span class="bi bi-check grey-color"></span></span></div>');
$(newDiv).appendTo(displayMsg);
if (activeMittente !== null && activeDestinatario !== null) {
	setTimeout(function() {
		visualizzaMsg(activeMittente, activeDestinatario, true);
	}, 800);
}
}
