// let button = document.getElementById("mybutton");
// button.addEventListener('click' , () =>{
//     alert("Hello Again");
// })

let lo = document.getElementsByClassName("logo");
lo.style.fontsize = "200px";
lo.style.fontweight = 700;


//       menu تظهر عند تصغير الصفحه
const menuToggle = document.getElementById('menu-toggle');
const navList = document.getElementById('nav-list');

    menuToggle.addEventListener('click', () => {
      navList.classList.toggle('active');
    });


// login

    const form = document.getElementById('registerForm');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirmPassword');
    const errorMsg = document.getElementById('errorMsg');

    form.addEventListener('submit', function(e) {
      if (password.value !== confirmPassword.value) {
        e.preventDefault();
        errorMsg.textContent = 'Passwords do not match.';
      } else {
        errorMsg.textContent = '';
      }
    });
    
  
    function toggledrop(){
    const drop = document.getElementById("dropdown");
    drop.style.display = drop.style.display === 'block' ? 'none' : 'block';
    }
    function droptoggle(){
    const drop = document.getElementById("dropdo");
    drop.style.display = drop.style.display === 'block' ? 'none' : 'block';
    }



