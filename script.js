function validateForm(){

    let username = document.getElementById("username").value;

    if(username==""){
        alert("Username required");
        return false;
    }

    return true;
}

function searchProducts(){

    let input = document.getElementById("search").value.toLowerCase();

    let cards = document.getElementsByClassName("card");

    for(let i=0; i<cards.length; i++){

        let text = cards[i].innerText.toLowerCase();

        if(text.includes(input)){

            cards[i].style.display = "inline-block";

        }else{

            cards[i].style.display = "none";

        }
    }
}