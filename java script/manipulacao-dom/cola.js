 // alterar documento 

 document.getElementById("titulo").innerText = "novo titulo";
 document.getElementById("paragrafo").innerHtml= "<b>texto em negrito </b>"; 

 // alterar estilos 

 document.getElementById("caixa").style.backgroundColor = "pink";
 document.getElementById("caixa").style.fontSize = "20px ";

 // Criar elementos 

 let novoParagrafo =document.createElement("p");
 novoParagrafo.innerHTML = "este é o novo paragrafo";
 document.appendChild(novoParagrafo);

 // Remover elementos 

 let elemento = document.getElementById("texto");
 elemento.remove();

 // Modificar atributos 

 document.getElementById("imagem").setAttribute("src","nova-imagem.pnj");

 // modifica link 

 document.getElementById("link").setAttribute("href","https//google.com");