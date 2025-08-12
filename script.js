    
    // Nav Bar Script
    const left_nav = document.getElementById('left_nav');
    const menu = document.getElementById('menu');

    menu.onclick = function(){
        console.log("die");
        left_nav.classList.toggle('activee');
    }

    document.onclick = function (e){
        if(e.target.id !== "left_nav" && e.target.id !== "menu"){
            left_nav.classList.remove('activee');
        }
    }

    // Nav Bar Script