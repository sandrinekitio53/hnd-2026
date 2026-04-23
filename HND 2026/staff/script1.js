document.getElementById('myForm').addEventListener('submit', (e)=>{
    //  e.preventDefault();
    const name= document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const num = document.getElementById('num').value.trim();
   
    let formValid = true;
    if(name==='' || email==='' || num===''){
         e.preventDefault();
        alert('All fiel must be filled');
        formValid=false;
    }

    if(!formValid){
        alert('Validation failed, please check infos');
    }else{
        alert('form submitted sucesfully ');
    }

});