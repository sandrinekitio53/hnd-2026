document.getElementById('myForm').addEventListener('submit', (e)=>{
    //  e.preventDefault();
    const name= document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const num = document.getElementById('num').value.trim();
    const role = document.getElementById('role').value;
   

    let formValid = true;
    if(name==='' || role==='' || email==='' || num===''){
         e.preventDefault();
        alert('All fiel must be filled');
        formValid=false;
    }

    if(!formValid){
        alert('Validation failed, please check nfos');
    }else{
        alert('form submitted sucesfully ');
    }

});