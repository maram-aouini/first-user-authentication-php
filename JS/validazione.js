function controlloPSW(event) {
    event.preventDefault();
  // recupera i valori dai campi password
  let psw1 = document.getElementById("psw1").value;
  let psw2 = document.getElementById("psw2").value;
  let controllo = document.getElementById("controllo");
  let count = 0;
  controllo.innerHTML = ""; //serve per ripulire il campo dopo aver premuto il testo e premuto
  document.getElementById("container").innerHTML = "";

  // VERIFICA LA LUNGHEZZA DELLA PASSWORD MINIMO 8 CARATTERI
  if (psw1.length < 8) {
    controllo.innerHTML +=
      "<div id='controllo' class='alert alert-danger' role='alert'> La lunghezza minima è di 8 caratteri </div><br>";
    count++;
  }

  if (!/[a-z]/.test(psw1)) {
    controllo.innerHTML +=
      "<div id='controllo' class='alert alert-danger' role='alert'> La password deve contenere un carattere minuscolo </div><br>";
    count++;
  }

  if (!/[A-Z]/.test(psw1)) {
    controllo.innerHTML +=
      "<div id='controllo' class='alert alert-danger' role='alert'> La password deve contenere un carattere maiuscolo </div><br>";
    count++;
  }

  if (!/[0-9]/.test(psw1)) {
    controllo.innerHTML +=
      "<div id='controllo' class='alert alert-danger' role='alert'> La password deve contenere un numero 0-9 </div><br>";
    count++;
  }

  if (!/[@!#,.]/.test(psw1)) {
    controllo.innerHTML +=
      "<div id='controllo' class='alert alert-danger' role='alert'> La password deve contenere un carattere speciale [@!#,.]</div><br>";
    count++;
  }

  if (count === 0) {
    if (psw1 == psw2) {
      // password sono uguali
      controllo.innerHTML =
        "<div id='controllo' class='alert alert-success' role='alert'> le due password sono uguali </div>";
      //outerHTML serve per leggere e modificare tutto l'elemento HTML
    
      document.getElementById("container").outerHTML =
        "<p id='container' class='green'>Le due password coincidono.</p>"; //l'id va reinserito perche' cambiando elemnto html l'id originale si azzera
        document.querySelector("form").submit();
    } else {
      // password diverse
      controllo.innerHTML +=
        "<div id='controllo' class='alert alert-danger' role='alert'>Le due password non sono uguali </div>";
      document.getElementById("container").outerHTML =
        "<div id='container' class='alert alert-danger' role='alert'>Le due password NON sono uguali.</div>";
    }
  }
}
