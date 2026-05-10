<?php
// Regole :password più lunga di 8caratteri, deve contenere almeno un carattere speciale, un numero e una lettera maiuscola

// $password=readline("inserisci la password:");

function checkLength($psw){
 if (strlen($psw)>=8) {
    return true;
 }else{
    return false;
 }; 
};

function checkUpper($psw){
    for ($i=0; $i < strlen($psw); $i++) { 
    if (ctype_upper($psw[$i])) {
        return true;
        break;
    }
        
    }   
    return false ;
}


function checkNumber($psw){
    for ($i=0; $i < strlen($psw); $i++) { 
    if (is_numeric($psw[$i])) {
        return true;
    }
        
    }   
    return false; 
}

function checkSpecial($psw){
    $specialsC=["!","#","@","_","?"];
    for ($i=0; $i < strlen($psw); $i++) { 
    if (in_array($psw[$i],$specialsC)) {
        return true;
        break;
    }
        
    }   
    return false ;
}

function checkResult($psw){
   
       if (checkLength($psw) && checkNumber($psw) && checkSpecial($psw) && checkUpper($psw)) {
          echo "password accettata. \n";
                     return true;
                     
       }elseif (checkNumber($psw) && checkSpecial($psw) && checkUpper($psw) ) {
          echo "La password deve contenere almeno 8 caratteri. \n";
                     return false;
                    
       }elseif (checkLength($psw) && checkSpecial($psw) && checkUpper($psw)) {
          echo "La password deve contenere almeno un numero. \n";
                     return false;
       }elseif (checkLength($psw) && checkNumber($psw) &&  checkUpper($psw)) {
          echo "La password deve contere almeno un carattere speciale. \n";
                     return false;
       }elseif (checkLength($psw) && checkNumber($psw) && checkSpecial($psw)) {
          echo "La password deve contere almeno una carattere maiuscolo. \n";
                     return false;
       }else {
           echo "la password deve contenere almeno 8 caratteri, di cui uno maiuscolo, un carattere speciale e un numero. \n";
                     return false;
       }
       
    
  
                
 }
//      while (checkResult($password)) {
//  $password=readline("inserisci la password:");
// }
     
do {
    $password=readline(" inserisci la password:");
} while (!checkResult($password));